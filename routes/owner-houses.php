<?php

use App\Http\Controllers\OwnerHouseController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('owner')->name('owner.')->group(function () {
    Route::middleware(['role:owner', 'owner.approved'])->group(function () {
        Route::get('dashboard', [OwnerHouseController::class, 'index'])->name('dashboard');
        Route::resource('houses', OwnerHouseController::class)->only(['create', 'store']);
    });

    Route::middleware('role:admin,owner')->group(function () {
        Route::resource('houses', OwnerHouseController::class)->except(['create', 'store']);
    });
});
