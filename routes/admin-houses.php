<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminHouseController;

Route::patch('/admin/houses/{house}/moderate', [AdminHouseController::class, 'moderate'])
    ->whereNumber('house')->middleware(['auth','verified','role:admin'])
    ->name('admin.houses.moderate');
