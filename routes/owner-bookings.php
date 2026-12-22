<?php

use App\Http\Controllers\OwnerBookingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:owner', 'owner.approved'])
    ->prefix('owner/bookings')->name('owner.bookings.')->group(function () {
        Route::get('/', [OwnerBookingController::class, 'index'])->name('index');
        Route::patch('{booking}/confirm', [OwnerBookingController::class, 'confirm'])->whereNumber('booking')->name('confirm');
        Route::patch('{booking}/refuse', [OwnerBookingController::class, 'refuse'])->whereNumber('booking')->name('refuse');
        Route::patch('{booking}/deposit', [OwnerBookingController::class, 'deposit'])->whereNumber('booking')->name('deposit');
    });
