<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Veterinarian;
use App\Services\EmergencyReassignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EmergencyController extends Controller
{
    // Shop owner marks a vet as physically in the shop today.
    public function checkIn(Veterinarian $veterinarian)
    {
        $this->authorizeOwnsVet($veterinarian);
        $veterinarian->update(['checked_in_at' => now()]);

        return back()->with('success', $veterinarian->name.' is now marked as in the shop.');
    }

    public function checkOut(Veterinarian $veterinarian)
    {
        $this->authorizeOwnsVet($veterinarian);
        $veterinarian->update(['checked_in_at' => null]);

        return back()->with('success', $veterinarian->name.' is now marked as out of the shop.');
    }

    public function create(Veterinarian $veterinarian)
    {
        $this->authorizeOwnsVet($veterinarian);

        $backups = Veterinarian::where('user_id', Auth::id())
            ->where('id', '!=', $veterinarian->id)
            ->where('is_active', true)
            ->get()
            ->filter(fn ($v) => $v->isInShop());

        $affectedCount = $veterinarian->bookings()
            ->whereDate('booking_date', today())
            ->whereIn('status', ['pending', 'confirmed', 'arrived'])
            ->count();

        return view('veterinarians.emergency', compact('veterinarian', 'backups', 'affectedCount'));
    }

    public function store(Request $request, Veterinarian $veterinarian, EmergencyReassignment $service)
    {
        $this->authorizeOwnsVet($veterinarian);

        $data = $request->validate([
            'start_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:30|max:480',
            'pet_name' => 'required|string|max:255',
            'pet_type' => ['required', 'string', 'max:255', Rule::in(config('vet.pet_types'))],
            'owner_name' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $result = $service->handle(
            $veterinarian,
            $data['start_time'],
            (int) $data['duration_minutes'],
            $data
        );

        $message = $veterinarian->name.' is now blocked for emergency surgery. '
            .count($result['moved']).' appointment(s) moved to another vet';

        if (count($result['unassigned'])) {
            $message .= ', '.count($result['unassigned']).' could NOT be moved (no vet in the shop is free) and need rescheduling';
        }

        return redirect()->route('shop.bookings.index')->with('success', $message.'.');
    }

    private function authorizeOwnsVet(Veterinarian $veterinarian): void
    {
        abort_unless($veterinarian->user_id === Auth::id(), 403);
    }
}
