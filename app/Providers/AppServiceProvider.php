<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Gate::define('Anak', function(User $user) {
            return $user->role === 'Anak';
        });

        Gate::define('Ortu', function(User $user) {
            return $user->role === 'Ortu';
        });

        Paginator::useBootstrap();
    }
}
