<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Customer-facing booking flow.
 */
class BookingController extends Controller
{
    // Customer's own booking history
    public function index()
    {
        $bookings = Booking::with('veterinarian.owner')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    // Booking wizard: pick a clinic -> service -> date/time -> details
    public function create(Request $request)
    {
        $shops = User::where('role', 'shop')
            ->orderBy('shop_name')
            ->get();

        $selectedShop = $request->query('shop')
            ? $shops->firstWhere('id', (int) $request->query('shop'))
            : null;

        $veterinarians = $selectedShop
            ? Veterinarian::where('is_active', true)->where('user_id', $selectedShop->id)->get()
            : collect();

        return view('bookings.create', compact('shops', 'selectedShop', 'veterinarians'));
    }

    // AJAX: time slots for a vet on a given date, flagged booked/available
    public function availability(Request $request, Veterinarian $veterinarian)
    {
        $request->validate(['date' => 'required|date']);

        return response()->json([
            'slots' => $veterinarian->slotsFor($request->query('date')),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'veterinarian_id' => 'required|exists:veterinarians,id',
            'owner_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'pet_name' => 'required|string|max:255',
            'pet_type' => ['required', 'string', 'max:50'],
            'service' => ['required', 'string', 'max:255', Rule::in(array_column(config('vet.services'), 'value'))],
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
        ]);

        $veterinarian = Veterinarian::findOrFail($validated['veterinarian_id']);

        if (! $veterinarian->isAvailableAt($validated['booking_date'], $validated['booking_time'])) {
            return back()->withInput()->withErrors([
                'booking_time' => 'This veterinarian is not available at that date/time. Please pick another slot.',
            ]);
        }

        $booking = Booking::create([
            ...$validated,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'arrived' => false,
        ]);

        return redirect()->route('bookings.show', $booking);
    }

    // Confirmation screen after a booking request is sent
    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        $booking->load('veterinarian.owner');

        return view('bookings.show', compact('booking'));
    }

    // Customer cancel button
    public function cancel(Booking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        if (in_array($booking->status, ['completed', 'cancelled', 'no_show'])) {
            return back()->withErrors(['status' => 'This booking can no longer be cancelled.']);
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Booking cancelled.');
    }
}