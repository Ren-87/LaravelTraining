<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChannelController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Mock Channel APIs
    Route::post('/channels/a/products', [ChannelController::class, 'channelA']);
    Route::post('/channels/b/products', [ChannelController::class, 'channelB']);

    // Public Route
    Route::post('/login', [AuthController::class, 'login']);

    // Webhook
    Route::post('/webhooks/order-status', [WebhookController::class, 'orderStatus']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/user', [AuthController::class, 'user']);

        // External API
        Route::get('/external-products', [ProductController::class, 'externalProducts']);

        // Product API
        Route::middleware('throttle:api')->group(function () {
            Route::apiResource('products', ProductController::class);
        });

    });

});