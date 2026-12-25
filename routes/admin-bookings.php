<?php

use App\Http\Controllers\AdminBookingController;
use Illuminate\Support\Facades\Route;

Route::patch('/admin/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->whereNumber('booking')->name('admin.bookings.cancel');
