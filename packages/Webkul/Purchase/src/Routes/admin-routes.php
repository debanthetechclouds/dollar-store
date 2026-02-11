<?php

use Illuminate\Support\Facades\Route;
use Webkul\Purchase\Http\Controllers\Admin\PurchaseOrderController;
use Webkul\Purchase\Http\Controllers\Admin\PurchaseRequisitionController;

Route::group(['middleware' => ['web', 'admin'], 'prefix' => 'admin/'], function () {
    // Route::controller(PurchaseController::class)->group(function () {
    //     Route::get('', 'index')->name('admin.purchase.index');
    // });
    Route::prefix('purchase')->group(function () {
        
        // Purchase Orders Routes
        Route::controller(PurchaseOrderController::class)->prefix('orders')->group(function () {
            Route::get('', 'index')->name('admin.purchase.orders.index');
            Route::get('create', 'create')->name('admin.purchase.orders.create');
            Route::post('create', 'store')->name('admin.purchase.orders.store');
            Route::get('view/{id}', 'view')->name('admin.purchase.orders.view');
            Route::get('edit/{id}', 'edit')->name('admin.purchase.orders.edit');
            Route::put('edit/{id}', 'update')->name('admin.purchase.orders.update');
            Route::delete('{id}', 'destroy')->name('admin.purchase.orders.delete');
            Route::post('mass-delete', 'massDestroy')->name('admin.purchase.orders.mass_delete');
            
            // Order Actions
            Route::post('{id}/confirm', 'confirm')->name('admin.purchase.orders.confirm');
            Route::post('{id}/cancel', 'cancel')->name('admin.purchase.orders.cancel');
            
            // Order Comments
            Route::post('{id}/comments', 'addComment')->name('admin.purchase.orders.add_comment');
        });

        // Purchase Requisitions Routes
        Route::controller(PurchaseRequisitionController::class)->prefix('requisitions')->group(function () {
            Route::get('', 'index')->name('admin.purchase.requisitions.index');
            Route::get('create', 'create')->name('admin.purchase.requisitions.create');
            Route::post('create', 'store')->name('admin.purchase.requisitions.store');
            Route::get('edit/{id}', 'edit')->name('admin.purchase.requisitions.edit');
            Route::put('edit/{id}', 'update')->name('admin.purchase.requisitions.update');
            Route::delete('{id}', 'destroy')->name('admin.purchase.requisitions.delete');
            Route::post('mass-delete', 'massDestroy')->name('admin.purchase.requisitions.mass_delete');
            
            // Requisition Actions
            Route::post('{id}/approve', 'approve')->name('admin.purchase.requisitions.approve');
            Route::post('{id}/reject', 'reject')->name('admin.purchase.requisitions.reject');
            Route::post('{id}/convert-to-order', 'convertToOrder')->name('admin.purchase.requisitions.convert');
        });
    });
});