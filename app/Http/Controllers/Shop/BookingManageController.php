<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingManageController extends Controller
{
    // All bookings made against this shop's veterinarians
    public function index()
    {
        $bookings = Booking::with(['veterinarian', 'originalVeterinarian', 'user'])
            ->whereHas('veterinarian', fn ($q) => $q->where('user_id', Auth::id()))
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        return view('shop.bookings.index', compact('bookings'));
    }

    public function accept(Booking $booking)
    {
        $this->authorizeOwnsBooking($booking);
        abort_unless($booking->status === 'pending', 422, 'Only pending bookings can be accepted.');

        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Booking accepted.');
    }

    public function reject(Booking $booking)
    {
        $this->authorizeOwnsBooking($booking);
        abort_unless($booking->status === 'pending', 422, 'Only pending bookings can be rejected.');

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking rejected.');
    }

    // Shop checks the customer in when they physically arrive.
    // This is what stops the 30-minute auto-cancel job from cancelling it.
    public function markArrived(Booking $booking)
    {
        $this->authorizeOwnsBooking($booking);
        abort_unless($booking->status === 'confirmed', 422, 'Only confirmed bookings can be marked arrived.');

        $booking->update([
            'status' => 'arrived',
            'arrived' => true,
        ]);

        return back()->with('success', 'Customer marked as arrived.');
    }

    public function complete(Booking $booking)
    {
        $this->authorizeOwnsBooking($booking);

        $booking->update(['status' => 'completed']);

        return back()->with('success', 'Booking marked complete.');
    }

    private function authorizeOwnsBooking(Booking $booking): void
    {
        abort_unless($booking->veterinarian && $booking->veterinarian->user_id === Auth::id(), 403);
    }
}
