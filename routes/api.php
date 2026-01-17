<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{ProductController, OrderController, ReportController};
use App\Http\Controllers\{AuthController};

Route::get('/test', function () {
    return response()->json([
        'message' => 'API working'
    ]);
});

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('products', ProductController::class);
    Route::apiResource('orders', OrderController::class);

    Route::prefix('reports')->group(function () {
        Route::get('low-stock', [ReportController::class, 'lowStockReport']);
        Route::get('daily-sales', [ReportController::class, 'dailySalesReport']);
    });
});