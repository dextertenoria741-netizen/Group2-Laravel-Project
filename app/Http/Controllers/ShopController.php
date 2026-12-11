<?php

namespace App\Http\Controllers;

use App\Models\User;

/**
 * Customer-facing: browse vet clinics, see where they are, view details.
 */
class ShopController extends Controller
{
    public function index()
    {
        $shops = User::where('role', 'shop')
            ->withCount(['veterinarians' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('shop_name')
            ->get();

        return view('shops.index', compact('shops'));
    }

    public function show(User $shop)
    {
        abort_unless($shop->role === 'shop', 404);

        $veterinarians = $shop->veterinarians()->where('is_active', true)->get();

        return view('shops.show', compact('shop', 'veterinarians'));
    }
}
