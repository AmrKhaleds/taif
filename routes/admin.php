<?php

use App\Http\Controllers\Admin\CountryPricingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Admin Authentication Routes
Auth::routes([
    'register' => false, // Disable registration for admin
    'reset' => true,
    'verify' => false
]);

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::middleware(['auth'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Orders Routes
        Route::resource('orders', OrderController::class)->except(['create', 'store', 'edit', 'update']);

        // Countries Pricing Routes
        Route::resource('countries', CountryPricingController::class)->except(['show']);
    });
});
