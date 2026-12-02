<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ServiceOrderController;
use App\Http\Controllers\Api\SparepartController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('spareparts', SparepartController::class);
    Route::apiResource('customers', CustomerController::class);

    Route::get('/service-orders', [ServiceOrderController::class, 'index']);
    Route::get('/service-orders/{id}', [ServiceOrderController::class, 'show']);
    Route::put('/service-orders/{id}/selesaikan', [ServiceOrderController::class, 'selesaikan']);

    Route::get('/stats', [StatsController::class, 'index']);
});