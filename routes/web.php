<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
require __DIR__.'/dashboards.php';
require __DIR__.'/owner-houses.php';
require __DIR__.'/public-stays.php';
require __DIR__.'/owner-bookings.php';
require __DIR__.'/client-trips.php';
require __DIR__.'/client-favorites.php';
require __DIR__.'/owner-blocked-dates.php';
require __DIR__.'/owner-reviews.php';
require __DIR__.'/admin-users.php';
require __DIR__.'/admin-owners.php';
require __DIR__.'/admin-houses.php';
require __DIR__.'/admin-bookings.php';
require __DIR__.'/admin-reviews.php';
require __DIR__.'/admin-neighborhoods.php';
require __DIR__.'/admin-amenities.php';
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
Route::get('/', [HomeController::class, 'index'])
    ->name('home');
Route::get('/rentals', [HouseController::class, 'index'])
    ->name('houses.index');

Route::get('/storage/{uploadPath}', \App\Http\Controllers\PublicUploadController::class)
    ->where('uploadPath', '(avatars/[0-9]+|darrif/houses/[0-9]+|darrif/neighborhoods)/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)');
