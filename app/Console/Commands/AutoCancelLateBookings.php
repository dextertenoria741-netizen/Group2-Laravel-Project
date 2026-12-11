<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutoCancelLateBookings extends Command
{
    protected $signature = 'bookings:auto-cancel-late';

    protected $description = 'Auto-cancel (no_show) bookings where the customer never arrived 30+ minutes after the booked time';

    public function handle(): int
    {
        $cutoff = Carbon::now()->subMinutes(30);

        $overdue = Booking::whereIn('status', ['pending', 'confirmed'])
            ->where('arrived', false)
            ->where(function ($query) use ($cutoff) {
                $query->where('booking_date', '<', $cutoff->toDateString())
                    ->orWhere(function ($q) use ($cutoff) {
                        $q->where('booking_date', '=', $cutoff->toDateString())
                          ->where('booking_time', '<=', $cutoff->toTimeString());
                    });
            })
            ->get();

        foreach ($overdue as $booking) {
            $booking->update(['status' => 'no_show']);
        }

        $this->info("Auto-cancelled {$overdue->count()} overdue booking(s).");

        return self::SUCCESS;
    }
}
