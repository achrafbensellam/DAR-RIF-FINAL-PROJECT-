<?php

use App\Http\Controllers\OwnerBlockedDateController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:owner', 'owner.approved'])
    ->prefix('owner/blocked-dates')->name('owner.blocked.')->group(function () {
        Route::get('/', [OwnerBlockedDateController::class, 'index'])->name('index');
        Route::post('{house}', [OwnerBlockedDateController::class, 'store'])
            ->whereNumber('house')->name('store');
        Route::delete('{house}/{block}', [OwnerBlockedDateController::class, 'destroy'])
            ->whereNumber('house')->whereNumber('block')->name('destroy');
    });
