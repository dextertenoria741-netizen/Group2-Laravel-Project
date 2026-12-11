<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\VeterinarianController;
use App\Http\Controllers\Shop\BookingManageController;
use App\Http\Controllers\Shop\EmergencyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilePhotoController; // at the top

Route::post('/profile/photo', [ProfilePhotoController::class, 'update'])->name('profile.photo.update');
Route::delete('/profile/photo', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------- Customer: booking a vet ----------
    Route::middleware('role:customer')->group(function () {
        Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
        Route::get('/shops/{shop}', [ShopController::class, 'show'])->whereNumber('shop')->name('shops.show');
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->whereNumber('booking')->name('bookings.show');
        Route::get('/veterinarians/{veterinarian}/availability', [BookingController::class, 'availability'])->name('veterinarians.availability');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    });

    // ---------- Shop: manage own veterinarians ----------
    Route::middleware('role:shop')->group(function () {
        Route::resource('veterinarians', VeterinarianController::class)->except(['show']);

        Route::prefix('shop')->name('shop.')->group(function () {
            Route::get('/bookings', [BookingManageController::class, 'index'])->name('bookings.index');
            Route::post('/bookings/{booking}/accept', [BookingManageController::class, 'accept'])->name('bookings.accept');
            Route::post('/bookings/{booking}/reject', [BookingManageController::class, 'reject'])->name('bookings.reject');
            Route::post('/bookings/{booking}/arrived', [BookingManageController::class, 'markArrived'])->name('bookings.arrived');
            Route::post('/bookings/{booking}/complete', [BookingManageController::class, 'complete'])->name('bookings.complete');

            // In-shop attendance + emergency surgery reassignment
            Route::post('/veterinarians/{veterinarian}/check-in', [EmergencyController::class, 'checkIn'])->name('veterinarians.checkin');
            Route::post('/veterinarians/{veterinarian}/check-out', [EmergencyController::class, 'checkOut'])->name('veterinarians.checkout');
            Route::get('/veterinarians/{veterinarian}/emergency', [EmergencyController::class, 'create'])->name('emergency.create');
            Route::post('/veterinarians/{veterinarian}/emergency', [EmergencyController::class, 'store'])->name('emergency.store');
        });
    });
});

require __DIR__.'/auth.php';
