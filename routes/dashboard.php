<?php

use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\Auth\AuthController;
use App\Http\Controllers\Dashboard\Auth\ForgetPasswordController;
use App\Http\Controllers\Dashboard\Auth\ResetPasswordController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\WelcomeController;
use App\Http\Controllers\Dashboard\WorldController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale().'/dashboard',
        'as' => 'dashboard.',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
    ],
    function () {
        //############### Auth #################
        Route::controller(AuthController::class)->group(function () {
            Route::get('login', 'showLoginForm')->name('showLoginForm');
            Route::post('login', 'login')->name('login');
            Route::post('logout', 'logout')->name('logout');
        });

        //################# Reset Password #####################
        Route::group(['prefix' => 'password', 'as' => 'password.'], function () {

            Route::controller(ForgetPasswordController::class)->group(function () {
                Route::get('email', 'showEmailForm')->name('email');
                Route::post('email', 'sendOtp')->name('email.sendOtp');
                Route::get('verify/{email}', 'showOtpForm')->name('verify');
                Route::post('verify', 'verifyOtp')->name('verify.post');
            });

            Route::controller(ResetPasswordController::class)->group(function () {
                Route::get('reset/{email}', 'showResetForm')->name('reset');
                Route::post('reset', 'resetPassword')->name('reset.post');
            });
        });

        Route::group(['middleware' => 'auth:admin'], function () {

            //############### Welcome Routes #################
            Route::get('welcome', [WelcomeController::class, 'index'])->name('welcome');

            //############### Roles Routes #################
            Route::resource('roles', RoleController::class);

            //############### Admin Routes #################
            Route::resource('admins', AdminController::class);
            Route::post('admins/{admin}/change-status', [AdminController::class, 'changeStatus'])->name('admins.status');

            //############### World Routes #################
            Route::group(['prefix' => 'world', 'as' => 'world.'], function () {
                Route::controller(WorldController::class)->group(function(){
                    Route::get('countries', 'countries')->name('countries');
                    Route::post('countries/{country}/change-status', 'changeStatus')->name('country.status');

                    Route::get('/countries/{countryId}/governorates', 'governorates')->name('governorates');
                    Route::get('governorates/{governorate}/change-status', 'changeGovernorateStatus')->name('governorate.status');
                    Route::put('governorates/{governorate}/update-shipping-cost', 'updateShippingCost')
                    ->name('governorate.shipping_cost.update');

                    Route::get('/governorates/{govId}/cities', 'cities')
                    ->name('cities');
                });
            });
        });
    }
);

Route::get('confirm', function () {
    return view('dashboard.auth.password.reset');
});
