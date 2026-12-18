<?php

use Illuminate\Support\Facades\Route;

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);

Route::apiResource('categories', \App\Http\Controllers\CategoriesController::class)
    ->only(['index', 'show']);
Route::apiResource('products', \App\Http\Controllers\ProductController::class)
    ->only(['index', 'show']);

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::apiResource('categories', \App\Http\Controllers\CategoriesController::class)
        ->only(['store', 'update', 'destroy']);
    Route::apiResource('products', \App\Http\Controllers\ProductController::class)
        ->only(['store', 'update', 'destroy']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [\App\Http\Controllers\AuthController::class, 'me']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);

    Route::apiResource('cart-items', \App\Http\Controllers\CartItemController::class);
    Route::apiResource('order-items', \App\Http\Controllers\OrderItemController::class);
    Route::apiResource('orders', \App\Http\Controllers\OrderController::class)
        ->except(['update']);
    Route::apiResource('addresses', \App\Http\Controllers\AddressController::class);
});

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::match(['put', 'patch'], '/orders/{order}', [
        \App\Http\Controllers\OrderController::class,
        'update',
    ]);
});