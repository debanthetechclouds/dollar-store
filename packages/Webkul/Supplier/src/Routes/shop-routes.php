<?php

use Illuminate\Support\Facades\Route;
use Webkul\Supplier\Http\Controllers\Shop\SupplierController;

Route::group(['middleware' => ['web', 'theme', 'locale', 'currency'], 'prefix' => 'supplier'], function () {
    Route::get('', [SupplierController::class, 'index'])->name('shop.supplier.index');
});