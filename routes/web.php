<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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

Route::get('/payment/processing/{id}', [ProductController::class, 'processing'])
    ->name('payment.processing');

// Halaman otomatis setelah pembayaran dan saat pesanan selesai.
Route::get('/orders/status/{id}', [ProductController::class, 'status'])
    ->name('orders.status');

Route::get('/orders/finished/{id}', [ProductController::class, 'finished'])
    ->name('orders.finished');

Route::get('/standby', function () {
    return view('standby');
})->name('standby');

Route::post('/pir-detect', function (Request $request) {
    $gerakan = $request->input('gerakan');

    Cache::put('pir_gerakan', (bool) $gerakan, now()->addSeconds(10));

    return response()->json([
        'status' => 'success',
        'gerakan' => (bool) $gerakan
    ]);
});

Route::get('/pir-status', function () {
    return response()->json([
        'gerakan' => Cache::get('pir_gerakan', false)
    ]);
});