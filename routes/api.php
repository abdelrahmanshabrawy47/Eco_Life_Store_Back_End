<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::apiResource('categories', \App\Http\Controllers\CategoriesController::class);
Route::apiResource('products', \App\Http\Controllers\ProductController::class);
Route::apiResource('users', \App\Http\Controllers\UserController::class);
Route::apiResource('cart-items', \App\Http\Controllers\CartItemController::class);
Route::apiResource('order-items', \App\Http\Controllers\OrderItemController::class);
Route::apiResource('orders', \App\Http\Controllers\OrderController::class);
Route::apiResource('addresses', \App\Http\Controllers\AddressController::class);