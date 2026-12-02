<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\SparepartController;
use Illuminate\Support\Facades\Route;

// Public (Bisa diakses sebelum login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected (Wajib login)
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('spareparts.index');
    });

    Route::resource('spareparts', SparepartController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('service-orders', ServiceOrderController::class);
    Route::put('/service-orders/{id}/selesaikan', [ServiceOrderController::class, 'selesaikan'])
        ->name('service-orders.selesaikan');

    // Khusus Admin
    Route::middleware(['admin'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
    });
});