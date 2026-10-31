<?php

use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\AttributeController;
use App\Http\Controllers\Dashboard\BrandController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\ContactController;
use App\Http\Controllers\Dashboard\CouponController;
use App\Http\Controllers\Dashboard\FaqController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\WelcomeController;
use App\Http\Controllers\Dashboard\WorldController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

include __DIR__.'/admin_auth.php';

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale().'/dashboard',
        'as' => 'dashboard.',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth:admin'],
    ],
    function () {

        //############### Welcome Routes #################
        Route::get('welcome', [WelcomeController::class, 'index'])->name('welcome');

        //############### Roles Routes #################
        Route::resource('roles', RoleController::class);

        //############### Admin Routes #################
        Route::resource('admins', AdminController::class);
        Route::post('admins/{admin}/change-status', [AdminController::class, 'changeStatus'])->name('admins.status');

        //############### Users Routes #################
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('users/{user}/change-status', [UserController::class, 'changeStatus'])->name('users.status');

        //############### Contacts Routes #################
        Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
        Route::post('contacts/{contact}/change-status', [ContactController::class, 'changeStatus'])->name('contacts.status');

        //############### World Routes #################
        Route::group(['prefix' => 'world', 'as' => 'world.'], function () {

            Route::controller(WorldController::class)->group(function () {

                Route::get('countries', 'countries')->name('countries');
                Route::post('countries/{country}/change-status', 'changeStatus')->name('country.status');

                Route::get('/countries/{countryId}/governorates', 'governorates')->name('governorates');
                Route::get('governorates/{governorate}/change-status', 'changeGovernorateStatus')
                    ->name('governorate.status');
                Route::put('governorates/{governorate}/update-shipping-cost', 'updateShippingCost')
                    ->name('governorate.shipping_cost.update');

                Route::get('/governorates/{govId}/cities', 'cities')
                    ->name('cities');
            });
        });

        // ############### Categories Routes #################
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::post('categories/{category}/change-status', [CategoryController::class, 'changeStatus'])
        ->name('categories.status');
        Route::get('/categories/export', [CategoryController::class, 'export'])
        ->name('categories.export');

        // ############### Brands Routes #################
        Route::resource('brands', BrandController::class);
        Route::post('brands/{brand}/change-status', [BrandController::class, 'changeStatus'])->name('brands.status');

        // ############### Coupons Routes #################
        Route::resource('coupons', CouponController::class);
        Route::post('coupons/{coupon}/change-status', [CouponController::class, 'changeStatus'])->name('coupons.status');

        // ############### Coupons Routes #################
        Route::resource('faqs', FaqController::class);
        Route::post('faqs/{faq}/change-status', [FaqController::class, 'changeStatus'])->name('faqs.status');

        // ############### Settings Routes #################
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        // ############### Attributes Routes #################
        Route::resource('attributes', AttributeController::class);

        // ############### Products Routes #################
        Route::resource('products', ProductController::class);
        Route::post('products/{product}/change-status', [ProductController::class, 'changeStatus'])
            ->name('products.status');

        Route::livewire(
            'products/create/simple',
            'dashboard.products.create-simple-product'
        )->name('products.create.simple');

        Route::livewire(
            'products/create/variant',
            'dashboard.products.create-variant-product'
        )->name('products.create.variant');
    }
);

Route::get('confirm', function () {
    return view('dashboard.auth.password.reset');
});
