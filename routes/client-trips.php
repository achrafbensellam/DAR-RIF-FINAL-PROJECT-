<?php

use App\Http\Controllers\ClientTripController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:client'])->prefix('trips')->name('trips.')->group(function () {
    Route::get('/', [ClientTripController::class, 'index'])->name('index');
    Route::patch('{trip}/cancel', [ClientTripController::class, 'cancel'])
        ->whereNumber('trip')->name('cancel');
    Route::post('{trip}/review', [ClientTripController::class, 'review'])
        ->whereNumber('trip')->name('review');
});
