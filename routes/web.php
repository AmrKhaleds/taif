<?php

use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

Route::group(['as' => 'front.'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'store'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::post('/get-country-price', [CheckoutController::class, 'getCountryPrice'])->name('get.country.price');
});

// تحديد route للـ checkout success بدون prefix
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
