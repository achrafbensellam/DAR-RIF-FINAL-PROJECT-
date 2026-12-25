<?php

use App\Http\Controllers\AdminNeighborhoodController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth','verified','role:admin'])
    ->prefix('admin/neighborhoods')->name('admin.neighborhoods.')->group(function () {
        Route::post('/', [AdminNeighborhoodController::class,'store'])->name('store');
        Route::patch('{neighborhood}', [AdminNeighborhoodController::class,'update'])
            ->whereNumber('neighborhood')->name('update');
        Route::delete('{neighborhood}', [AdminNeighborhoodController::class,'destroy'])
            ->whereNumber('neighborhood')->name('destroy');
    });
