<?php

namespace App\Http\Controllers;

use App\Models\Veterinarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Shop-only: manage your own veterinarians (workers).
 * Every method is scoped to Auth::id() so one shop can never see/edit another shop's vets.
 */
class VeterinarianController extends Controller
{
    public function index()
    {
        $veterinarians = Veterinarian::where('user_id', Auth::id())->latest()->get();
        return view('veterinarians.index', compact('veterinarians'));
    }

    public function create()
    {
        return view('veterinarians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'days' => 'required|array|min:1',
            'available_from' => 'required',
            'available_to' => 'required',
        ]);

        Veterinarian::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'specialty' => $request->specialty,
            'available_days' => implode(',', $request->days),
            'available_from' => $request->available_from,
            'available_to' => $request->available_to,
        ]);

        return redirect()->route('veterinarians.index')->with('success', 'Veterinarian added successfully!');
    }

    public function edit(Veterinarian $veterinarian)
    {
        $this->authorizeOwnsVet($veterinarian);
        return view('veterinarians.edit', compact('veterinarian'));
    }

    public function update(Request $request, Veterinarian $veterinarian)
    {
        $this->authorizeOwnsVet($veterinarian);

        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'days' => 'required|array|min:1',
            'available_from' => 'required',
            'available_to' => 'required',
            'is_active' => 'nullable|boolean',
        ]);

        $veterinarian->update([
            'name' => $request->name,
            'specialty' => $request->specialty,
            'available_days' => implode(',', $request->days),
            'available_from' => $request->available_from,
            'available_to' => $request->available_to,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('veterinarians.index')->with('success', 'Veterinarian updated successfully!');
    }

    public function destroy(Veterinarian $veterinarian)
    {
        $this->authorizeOwnsVet($veterinarian);
        $veterinarian->delete();
        return redirect()->route('veterinarians.index')->with('success', 'Veterinarian removed!');
    }

    private function authorizeOwnsVet(Veterinarian $veterinarian): void
    {
        abort_unless($veterinarian->user_id === Auth::id(), 403);
    }
}
