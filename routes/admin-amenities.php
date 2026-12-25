<?php

use App\Http\Controllers\AdminAmenityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth','verified','role:admin'])
    ->prefix('admin/amenities')->name('admin.amenities.')->group(function () {
        Route::post('/', [AdminAmenityController::class,'store'])->name('store');
        Route::patch('{amenity}', [AdminAmenityController::class,'update'])
            ->whereNumber('amenity')->name('update');
        Route::delete('{amenity}', [AdminAmenityController::class,'destroy'])
            ->whereNumber('amenity')->name('destroy');
    });
