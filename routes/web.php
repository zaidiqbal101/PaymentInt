<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Payment\RazorpayController;
use App\Http\Controllers\RazorpayWebhookController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;

use Illuminate\Support\Facades\Log;

Route::get('/pay', [RazorpayController::class, 'index']);
Route::post('/create-order', [RazorpayController::class, 'createOrder']);
Route::post('/verify-payment', [RazorpayController::class, 'verifyPayment']);


Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);

Route::get('/pay/{id}', [ProductController::class, 'show']);

Route::post('/create-order', [RazorpayController::class, 'createOrder']);
Route::post('/verify-payment', [RazorpayController::class, 'verifyPayment']);

Route::post('/payment-callback', function () {
    Log::info('Razorpay CALLBACK hit');
    return redirect('/');
});
// Route::post('/razorpay/webhook', RazorpayWebhookController::class);
Route::get('/payments', [PaymentController::class, 'index']);