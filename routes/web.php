<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\PirController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return redirect()->route('standby');
});

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/recommendation', [RecommendationController::class, 'index'])
    ->name('recommendation.index');

Route::post('/recommendations/simulate', [
    ProductController::class,
    'recommendationSimulation'
])->name('recommendations.simulate');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/checkout/{id}', [ProductController::class, 'checkout'])
    ->name('checkout.show');

Route::post('/orders', [ProductController::class, 'createOrder'])
    ->name('orders.store');

// Payment API
Route::post('/payment/checkout', [PaymentController::class, 'checkout'])
    ->name('payment.checkout');

Route::get('/payment/status', [PaymentController::class, 'status'])
    ->name('payment.status');

Route::post('/payment/simulate', [PaymentController::class, 'simulatePay'])
    ->name('payment.simulate');

Route::post('/payment/cancel', [PaymentController::class, 'cancel'])
    ->name('payment.cancel');

Route::get('/payment/processing/{id}', [ProductController::class, 'processing'])
    ->name('payment.processing');

// Halaman otomatis setelah pembayaran dan saat pesanan selesai.
Route::get('/orders/status/{id}', [ProductController::class, 'status'])
    ->name('orders.status');

Route::get('/orders/finished/{id}', [ProductController::class, 'finished'])
    ->name('orders.finished');


// Route untuk seluruh halaman error HotMeal.
$errorTypes = [
    'menu-habis',
    'pesanan-gagal',
];

foreach ($errorTypes as $type) {
    Route::get("/errors/{$type}", [ErrorController::class, 'show'])
        ->defaults('type', $type)
        ->name("errors.{$type}");
}


// Halaman Standby.
Route::get('/standby', function () {
    return view('standby');
})->name('standby');


// Integrasi sensor PIR.
Route::post('/pir-detect', [PirController::class, 'detect']);

Route::get('/pir-status', [PirController::class, 'status']);
