<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OwnerWaitingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ClientDashboardController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,owner,client')->name('dashboard');

    Route::post('/presence', function (Request $request) {
        Cache::put('presence:'.$request->user()->id, now()->timestamp, now()->addDays(30));

        return response()->noContent();
    })->middleware('throttle:30,1')->name('presence.touch');

    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/presence', [AdminUserController::class, 'presence'])->name('admin.presence');
        Route::get(
            '/admin/dashboard',
            AdminDashboardController::class
        )->name('admin.dashboard');
    });

    Route::middleware('role:client')->group(function () {

        Route::get(
            '/client/dashboard',
            ClientDashboardController::class
        )->name('client.dashboard');
    });

    Route::middleware('role:owner')->group(function () {
        // This page must remain accessible before approval.
        Route::get('/owner/waiting', OwnerWaitingController::class)->name('owner.waiting');

        Route::middleware('owner.approved')->group(function () {
            // Route::get('/owner/dashboard', [DashboardController::class, 'owner'])->name('owner.dashboard');
            // Add future owner house management routes here.
        });
    });
});
