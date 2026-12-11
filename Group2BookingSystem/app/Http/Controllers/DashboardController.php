<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Support\Facades\Auth;

/**
 * Home dashboard — different content for pet owners and vet shops.
 */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        if ($user->isShop()) {
            $shopBookings = Booking::with(['veterinarian', 'user'])
                ->whereHas('veterinarian', fn ($q) => $q->where('user_id', $user->id));

            return view('dashboard', [
                'pendingCount' => (clone $shopBookings)->where('status', 'pending')->count(),
                'todayCount' => (clone $shopBookings)->whereDate('booking_date', today())
                    ->whereIn('status', ['pending', 'confirmed', 'arrived'])->count(),
                'vetCount' => Veterinarian::where('user_id', $user->id)->where('is_active', true)->count(),
                'recent' => (clone $shopBookings)->where('status', 'pending')
                    ->orderBy('booking_date')->orderBy('booking_time')->take(5)->get(),
            ]);
        }

        $upcoming = Booking::with('veterinarian.owner')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'arrived'])
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->first();

        $shops = User::where('role', 'shop')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'shop_name', 'name', 'location', 'latitude', 'longitude']);

        return view('dashboard', compact('upcoming', 'shops'));
    }
}
