<?php

use Illuminate\Support\Facades\Route;
use Webkul\Supplier\Http\Controllers\Admin\SupplierController;

Route::group(['middleware' => ['web', 'admin'], 'prefix' => 'admin/supplier'], function () {
     Route::controller(SupplierController::class)->prefix('suppliers')->group(function () {
        Route::get('', 'index')->name('admin.suppliers.index');
        Route::get('create', 'create')->name('admin.suppliers.create');
        Route::post('create', 'store')->name('admin.suppliers.store');
        Route::get('edit/{id}', 'edit')->name('admin.suppliers.edit');
        Route::put('edit/{id}', 'update')->name('admin.suppliers.update');
        Route::delete('{id}', 'destroy')->name('admin.suppliers.delete');
        Route::post('mass-delete', 'massDestroy')->name('admin.suppliers.mass_delete');
    });
});
// use Illuminate\Support\Facades\Route;
// use Webkul\Supplier\Http\Controllers\Admin\SupplierController;

// Route::group(['middleware' => ['admin'], 'prefix' => config('app.admin_url')], function () {
//     Route::controller(SupplierController::class)->prefix('suppliers')->group(function () {
//         Route::get('', 'index')->name('admin.suppliers.index');
//         Route::get('create', 'create')->name('admin.suppliers.create');
//         Route::post('create', 'store')->name('admin.suppliers.store');
//         Route::get('edit/{id}', 'edit')->name('admin.suppliers.edit');
//         Route::put('edit/{id}', 'update')->name('admin.suppliers.update');
//         Route::delete('{id}', 'destroy')->name('admin.suppliers.delete');
//         Route::post('mass-delete', 'massDestroy')->name('admin.suppliers.mass_delete');
//     });
// });