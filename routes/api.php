<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Public routes - No authentication required
 */
Route::middleware('throttle:auth')->prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

/**
 * Protected routes - Require authentication
 */
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    /**
     * Authentication routes
     */
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
        Route::get('/tokens', [AuthController::class, 'tokens']);
        Route::delete('/tokens/{tokenId}', [AuthController::class, 'revokeToken']);
    });

    /**
     * Category routes
     */
    Route::apiResource('categories', CategoryController::class);

    /**
     * Product routes
     */
    Route::prefix('products')->group(function () {
        Route::get('/low-stock', [ProductController::class, 'lowStock']);
        Route::post('/search-barcode', [ProductController::class, 'searchByBarcode']);
    });
    Route::apiResource('products', ProductController::class);

    /**
     * Transaction routes
     */
    Route::middleware('throttle:pos-transactions')->prefix('transactions')->group(function () {
        Route::post('/{transaction}/cancel', [TransactionController::class, 'cancel']);
        Route::get('/report', [TransactionController::class, 'report']);
    });
    Route::apiResource('transactions', TransactionController::class)
        ->only(['index', 'store', 'show'])
        ->middleware('throttle:pos-transactions');

    /**
     * User info route
     */
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

