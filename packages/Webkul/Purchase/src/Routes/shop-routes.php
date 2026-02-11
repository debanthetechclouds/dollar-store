<?php

use Illuminate\Support\Facades\Route;
use Webkul\Purchase\Http\Controllers\Shop\PurchaseController;

Route::group(['middleware' => ['web', 'theme', 'locale', 'currency'], 'prefix' => 'purchase'], function () {
    Route::get('', [PurchaseController::class, 'index'])->name('shop.purchase.index');
});