<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RazorpayController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    // Razorpay Standard Checkout APIs
    Route::post('/create-order', [RazorpayController::class, 'createOrder'])->name('razorpay.create-order');
    Route::post('/verify-payment', [RazorpayController::class, 'verifyPaymentSignature'])->name('razorpay.verify-payment');
    Route::post('/razorpay/webhook', [RazorpayController::class, 'handleWebhook'])->name('razorpay.webhook');

    // Categories API
    Route::apiResource('categories', CategoryController::class);

    // Products API
    Route::apiResource('products', ProductController::class);

    // Cart API
    Route::get('/cart', [CartItemController::class, 'index']);
    Route::post('/cart', [CartItemController::class, 'store']);
    Route::put('/cart/{cartItem}', [CartItemController::class, 'update']);
    Route::delete('/cart/{cartItem}', [CartItemController::class, 'destroy']);
    Route::delete('/cart-clear', [CartItemController::class, 'clear']);

    // Orders API
    Route::apiResource('orders', OrderController::class);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);

    // Reviews API
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);
});
