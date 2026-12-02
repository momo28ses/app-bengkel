<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\SparepartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('categories.index');
});

Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('spareparts', SparepartController::class);
Route::resource('customers', CustomerController::class);
Route::resource('service-orders', ServiceOrderController::class);
Route::put('/service-orders/{id}/selesaikan', [ServiceOrderController::class, 'selesaikan'])
    ->name('service-orders.selesaikan');