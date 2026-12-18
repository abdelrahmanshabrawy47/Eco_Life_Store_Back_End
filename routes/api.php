<?php

use Illuminate\Support\Facades\Route;

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);

Route::apiResource('categories', \App\Http\Controllers\CategoriesController::class);
Route::apiResource('products', \App\Http\Controllers\ProductController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [\App\Http\Controllers\AuthController::class, 'me']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);

    Route::apiResource('cart-items', \App\Http\Controllers\CartItemController::class);
    Route::apiResource('order-items', \App\Http\Controllers\OrderItemController::class);
    Route::apiResource('orders', \App\Http\Controllers\OrderController::class);
    Route::apiResource('addresses', \App\Http\Controllers\AddressController::class);
});