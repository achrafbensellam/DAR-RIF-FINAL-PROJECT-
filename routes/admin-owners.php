<?php

use App\Http\Controllers\AdminOwnerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth','verified','role:admin'])->prefix('admin/owners')->name('admin.owners.')->group(function () {
    Route::get('{owner}/document/{version}', [AdminOwnerController::class, 'document'])
        ->whereNumber('owner')->where('version','[a-f0-9]{64}')->name('document');
    Route::patch('{owner}/decision', [AdminOwnerController::class, 'decide'])
        ->whereNumber('owner')->name('decide');
});
