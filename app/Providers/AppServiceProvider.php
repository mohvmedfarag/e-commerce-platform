<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        foreach (config('permissions_en') as $permission => $value) {
            Gate::define($permission, function($auth) use($permission){
                return $auth->hasAccess($permission);
            });
        }
    }
}
