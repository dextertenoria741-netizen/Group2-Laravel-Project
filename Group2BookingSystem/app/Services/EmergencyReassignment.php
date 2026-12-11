<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\VetBlock;
use App\Models\Veterinarian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Emergency: a vet is suddenly pulled into surgery.
 *
 * 1. Block the vet's time so nobody can book them during the surgery.
 * 2. Move their affected bookings to another vet of the SAME shop who is
 *    checked in (in the shop today) and free at that time.
 * 3. Anything that can't be moved is flagged "needs rescheduling".
 */
class EmergencyReassignment
{
    // Every booking occupies one hour (same assumption as Veterinarian::slotsFor).
    private const SLOT_MINUTES = 60;

    /**
     * @param  array{pet_name:string,pet_type:string,owner_name?:?string,contact_number?:?string}  $patient
     * @return array{moved:array,unassigned:array,block:VetBlock}
     */
    public function handle(
        Veterinarian $vet,
        string $startTime,
        int $durationMinutes,
        array $patient,
        string $reason = 'Emergency surgery'
    ): array {
        $date = today()->toDateString();
        $start = Carbon::parse($date.' '.$startTime);
        $end = $start->copy()->addMinutes($durationMinutes);

        return DB::transaction(function () use ($vet, $date, $start, $end, $patient, $reason) {
            $block = VetBlock::create([
                'veterinarian_id' => $vet->id,
                'block_date' => $date,
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'reason' => $reason,
            ]);

            // Bookings of this vet that overlap the surgery window.
            $affected = Booking::where('veterinarian_id', $vet->id)
                ->whereDate('booking_date', $date)
                ->whereIn('status', ['pending', 'confirmed', 'arrived'])
                ->orderBy('booking_time')
                ->get()
                ->filter(function (Booking $b) use ($date, $start, $end) {
                    $bStart = Carbon::parse($date.' '.$b->booking_time);
                    $bEnd = $bStart->copy()->addMinutes(self::SLOT_MINUTES);

                    return $bStart->lt($end) && $bEnd->gt($start);
                });

            // Other vets of the same shop who are in the shop right now.
            $candidates = Veterinarian::where('user_id', $vet->user_id)
                ->where('id', '!=', $vet->id)
                ->where('is_active', true)
                ->get()
                ->filter(fn (Veterinarian $v) => $v->isInShop());

            $moved = [];
            $unassigned = [];

            foreach ($affected as $booking) {
                $target = $this->pickVet($candidates, $date, $booking->booking_time);

                if ($target) {
                    $booking->update([
                        'original_veterinarian_id' => $booking->original_veterinarian_id ?? $vet->id,
                        'veterinarian_id' => $target->id,
                        'reassigned_at' => now(),
                        'reassign_reason' => $reason,
                    ]);
                    $moved[] = ['booking' => $booking, 'to' => $target];
                } else {
                    $booking->update([
                        'reassigned_at' => null,
                        'reassign_reason' => $reason.' – no vet available, needs rescheduling',
                    ]);
                    $unassigned[] = $booking;
                }
            }

            // Log the emergency patient itself (walk-in, already at the clinic).
            // Created AFTER the moves so it isn't picked up as an "affected" booking.
            Booking::create([
                'user_id' => null,
                'veterinarian_id' => $vet->id,
                'owner_name' => $patient['owner_name'] ?: 'Walk-in',
                'contact_number' => $patient['contact_number'] ?: 'N/A',
                'pet_name' => $patient['pet_name'],
                'pet_type' => $patient['pet_type'],
                'service' => 'Surgery',
                'booking_date' => $date,
                'booking_time' => $start->format('H:i:s'),
                'status' => 'arrived',
                'arrived' => true,
                'reassign_reason' => $reason,
            ]);

            return compact('moved', 'unassigned', 'block');
        });
    }

    /**
     * Free vets only; among them prefer the one with the lightest day.
     */
    private function pickVet($candidates, string $date, string $time): ?Veterinarian
    {
        return $candidates
            ->filter(fn (Veterinarian $v) => $v->isAvailableAt($date, $time))
            ->sortBy(fn (Veterinarian $v) => $v->bookings()
                ->whereDate('booking_date', $date)
                ->whereIn('status', ['pending', 'confirmed', 'arrived'])
                ->count())
            ->first();
    }
}
