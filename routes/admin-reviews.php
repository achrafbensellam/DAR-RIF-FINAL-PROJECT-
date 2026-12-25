<?php

use App\Http\Controllers\AdminReviewController;
use Illuminate\Support\Facades\Route;

Route::delete('/admin/reviews/{review}', [AdminReviewController::class, 'destroy'])
    ->whereNumber('review')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.reviews.destroy');
