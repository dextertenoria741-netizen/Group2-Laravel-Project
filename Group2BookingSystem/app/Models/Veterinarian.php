<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Veterinarian extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'specialty',
        'available_days',
        'available_from',
        'available_to',
        'is_active',
        'checked_in_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    // The shop account that owns this vet.
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function blocks()
    {
        return $this->hasMany(VetBlock::class);
    }

    // True if the shop owner checked this vet in today (resets automatically each day).
    public function isInShop(): bool
    {
        return $this->is_active && $this->checked_in_at && $this->checked_in_at->isToday();
    }

    /**
     * Is this vet tied up (e.g. emergency surgery) during the 1-hour slot starting at $time?
     */
    public function isBlockedAt(string $date, string $time): bool
    {
        $slotStart = Carbon::parse($time)->format('H:i:s');
        $slotEnd = Carbon::parse($time)->addHour()->format('H:i:s');

        return $this->blocks()
            ->whereDate('block_date', $date)
            ->where('start_time', '<', $slotEnd)
            ->where('end_time', '>', $slotStart)
            ->exists();
    }

    // Every shop observes the same daily lunch break — no bookings in this window.
    private const BREAK_START = '12:00:00';
    private const BREAK_END = '13:00:00';

    /**
     * Check this vet's weekly availability + that no other booking already
     * occupies this exact date/time slot.
     */
    public function isAvailableAt(string $date, string $time): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $dayAbbrev = Carbon::parse($date)->format('D'); // Mon, Tue, Wed...
        $days = array_map('trim', explode(',', $this->available_days ?? ''));

        if (! in_array($dayAbbrev, $days)) {
            return false;
        }

        $requestedTime = Carbon::parse($time)->format('H:i:s');
        $opensAt = Carbon::parse($this->available_from)->format('H:i:s');
        $closesAt = Carbon::parse($this->available_to)->format('H:i:s');

        if ($requestedTime < $opensAt || $requestedTime >= $closesAt) {
            return false;
        }

        if ($requestedTime >= self::BREAK_START && $requestedTime < self::BREAK_END) {
            return false;
        }

        if ($this->isBlockedAt($date, $time)) {
            return false;
        }

        $alreadyBooked = $this->bookings()
            ->where('booking_date', $date)
            ->where('booking_time', $time)
            ->whereIn('status', ['pending', 'confirmed', 'arrived'])
            ->exists();

        return ! $alreadyBooked;
    }

    /**
     * Break this vet's working hours into slots (default 1 hour, since each
     * booking occupies a full hour) for a given date, flagging which ones
     * are already booked or fall in the lunch break, so a customer can see
     * at a glance what's actually free.
     */
    public function slotsFor(string $date, int $intervalMinutes = 60): array
    {
        $dayAbbrev = Carbon::parse($date)->format('D');
        $days = array_map('trim', explode(',', $this->available_days ?? ''));

        if (! $this->is_active || ! in_array($dayAbbrev, $days)) {
            return [];
        }

        $bookedTimes = $this->bookings()
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'arrived'])
            ->pluck('booking_time')
            ->map(fn ($t) => Carbon::parse($t)->format('H:i'))
            ->all();

        $blocks = $this->blocks()->whereDate('block_date', $date)->get();

        $slots = [];
        $cursor = Carbon::parse($this->available_from);
        $closesAt = Carbon::parse($this->available_to);
        $breakStart = Carbon::parse(self::BREAK_START);
        $breakEnd = Carbon::parse(self::BREAK_END);

        while ($cursor->lt($closesAt)) {
            $onBreak = $cursor->gte($breakStart) && $cursor->lt($breakEnd);

            $slotStart = $cursor->format('H:i:s');
            $slotEnd = $cursor->copy()->addMinutes($intervalMinutes)->format('H:i:s');
            $blocked = $blocks->contains(
                fn ($b) => Carbon::parse($b->start_time)->format('H:i:s') < $slotEnd
                    && Carbon::parse($b->end_time)->format('H:i:s') > $slotStart
            );

            $slots[] = [
                'time' => $cursor->format('H:i'),
                'label' => $cursor->format('g:i A'),
                'available' => ! $onBreak && ! $blocked && ! in_array($cursor->format('H:i'), $bookedTimes),
                'break' => $onBreak,
            ];
            $cursor->addMinutes($intervalMinutes);
        }

        return $slots;
    }
}