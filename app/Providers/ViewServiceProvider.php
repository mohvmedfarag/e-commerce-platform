<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Setting;
use App\Models\User;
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

            if (! Cache::has('usersCount')) {
                Cache::remember('usersCount', now()->addMinutes(60), function () {
                    return User::count();
                });
            }

            if (! Cache::has('contactsCount')) {
                Cache::remember('contactsCount', now()->addMinutes(60), function () {
                    return Contact::where('is_read', false)->count();
                });
            }

            view()->share([
                'categoriesCount' => Cache::get('categoriesCount'),
                'brandsCount' => Cache::get('brandsCount'),
                'adminsCount' => Cache::get('adminsCount'),
                'usersCount'  => Cache::get('usersCount'),
                'contactsCount' => Cache::get('contactsCount'),
            ]);
        });

        $setting = $this->firstOrCreateSetting();

        view()->share([
            'setting' => $setting,
        ]);
    }

    public function firstOrCreateSetting()
    {
        $getSetting = Setting::firstOr(function () {
            return Setting::create(
                [
                    'site_name' => [
                        'en' => 'E-Commerce',
                        'ar' => 'متجر إلكتروني',
                    ],

                    'site_desc' => [
                        'en' => 'E-Commerce website',
                        'ar' => 'موقع متجر إلكتروني',
                    ],

                    'site_address' => [
                        'en' => 'Cairo, Egypt',
                        'ar' => 'القاهرة، مصر',
                    ],

                    'meta_desc' => [
                        'en' => 'Best online shopping website.',
                        'ar' => 'أفضل موقع للتسوق عبر الإنترنت.',
                    ],

                    'site_copyright' => [
                        'en' => '© 2026 All Rights Reserved.',
                        'ar' => '© 2026 جميع الحقوق محفوظة.',
                    ],

                    'site_phone' => '+20 100 000 0000',
                    'site_email' => 'info@example.com',
                    'email_support' => 'support@example.com',

                    'facebook' => 'https://facebook.com/example',
                    'instagram' => 'https://instagram.com/example',
                    'youtube' => 'https://youtube.com/@example',
                    'github' => 'https://github.com/example',
                    'linkedin' => 'https://linkedin.com/company/example',

                    // ضع أسماء الملفات الموجودة داخل uploads/settings
                    'logo' => 'logo.png',
                    'favicon' => 'favicon.ico',

                    'promotion_video_url' => 'https://www.youtube.com/watch?v=xxxxxxxxxxx',
                ]
            );
        });

        return $getSetting;
    }
}
