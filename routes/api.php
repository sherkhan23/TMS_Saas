<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\OrderController;
use App\Http\Controllers\CourierController;
Route::middleware(['resolve.tenant'])->group(function () {
    // Orders
    Route::post('/orders', [\App\Http\Controllers\OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/assign', [OrderController::class, 'assign']);
    Route::post('/orders/{id}/status', [OrderController::class, 'changeStatus']);
});
