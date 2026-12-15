<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        Gate::define('checkPermission', function ($user, $permission) {
            foreach ($user->roles as $role) {
                foreach ($role->permissions as $per) {
                    if ($per->title == $permission) {
                        return true;
                    }
                }
            }
            return false;
        });
    }
}
