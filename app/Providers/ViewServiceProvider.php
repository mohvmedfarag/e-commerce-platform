<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        view()->composer('dashboard.*', function () {
            if (! Cache::has('categoriesCount')) {
                Cache::remember('categoriesCount', now()->addMinutes(60), function () {
                    return Category::count();
                });
            }

            if (! Cache::has('brandsCount')) {
                Cache::remember('brandsCount', now()->addMinutes(60), function () {
                    return Brand::count();
                });
            }

            if (! Cache::has('adminsCount')) {
                Cache::remember('adminsCount', now()->addMinutes(60), function () {
                    return Admin::count();
                });
            }

            view()->share([
                'categoriesCount' => Cache::get('categoriesCount'),
                'brandsCount' => Cache::get('brandsCount'),
                'adminsCount' => Cache::get('adminsCount'),
            ]);
        });
    }
}
