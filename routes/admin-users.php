<?php

use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::patch('/admin/users/{account}/access', [AdminUserController::class, 'update'])
    ->whereNumber('account')
    ->middleware(['auth','verified','role:admin'])
    ->name('admin.users.access');
