<?php

use App\Http\Controllers\OwnerReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:owner', 'owner.approved'])
    ->prefix('owner/reviews')->name('owner.reviews.')->group(function () {
        Route::get('/', [OwnerReviewController::class, 'index'])->name('index');
        Route::patch('{review}/reply', [OwnerReviewController::class, 'update'])
            ->whereNumber('review')->name('update');
        Route::delete('{review}/reply', [OwnerReviewController::class, 'destroy'])
            ->whereNumber('review')->name('destroy');
    });
