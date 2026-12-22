<?php

use App\Http\Controllers\ClientFavoriteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/favorites', [ClientFavoriteController::class, 'index'])->name('favorites.index');
    Route::put('/favorites/{house}', [ClientFavoriteController::class, 'update'])
        ->whereNumber('house')->name('favorites.update');
});
