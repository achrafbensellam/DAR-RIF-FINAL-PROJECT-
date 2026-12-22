<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\House;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Gate::before(function (User $user, string $ability) {

        if ($user->is_blocked) {
            return false;
        }

        return $user->role === 'admin' ? true : null;
    });

    Gate::define('manage-house', function (User $user, House $house) {

        return $user->role === 'owner'
            && $user->is_approved
            && $user->id === $house->user_id;
    });
    }
}
