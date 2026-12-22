<?php

use App\Http\Controllers\PublicStayController;
use Illuminate\Support\Facades\Route;

Route::prefix('houses/{house}')->where(['house' => '[0-9]+'])->group(function () {
    Route::get('/', [PublicStayController::class, 'show'])->name('houses.show');
    Route::get('/quote', [PublicStayController::class, 'quote'])->middleware('throttle:90,1')->name('houses.quote');
    Route::middleware(['auth','role:client'])->group(function () {
        Route::post('/bookings', [PublicStayController::class, 'book'])->middleware('throttle:12,1')->name('houses.book');
        Route::put('/favorite', [PublicStayController::class, 'favorite'])->name('houses.favorite');
    });
});

// Laravel remembers this GET URL when auth redirects the visitor to login.
Route::get('/houses/{house}/resume', [PublicStayController::class,'show'])
    ->whereNumber('house')->middleware('auth')->name('houses.resume');
