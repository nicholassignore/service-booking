<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

    Route::middleware('can:access-admin')->group(function () {
        Route::get('admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
        Route::patch('admin/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.status.update');
        Route::patch('admin/bookings/{booking}/staff', [AdminBookingController::class, 'updateStaff'])->name('admin.bookings.staff.update');
    });
});

require __DIR__.'/settings.php';
