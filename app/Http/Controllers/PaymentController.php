<?php

namespace App\Http\Controllers;

use App\Services\PaymentApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentController extends Controller
{
    protected PaymentApiService $paymentApi;

    public function __construct(PaymentApiService $paymentApi)
    {
        $this->paymentApi = $paymentApi;
    }

    /**
     * Membuat transaksi pembayaran QRIS.
     */
    public function checkout()
    {
        $order = session('current_order');

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Data pesanan tidak ditemukan.',
            ], 404);
        }

        try {
            $payment = $this->paymentApi->createCheckout([
                'menu_id' => $order['product_id'],
                'menu_name' => $order['product_name'],
                'amount' => (int) $order['total_amount'],
                'expiry_minutes' => 2,
            ]);

            session([
                'current_payment' => $payment['data'],
            ]);

            session()->forget('current_payment_status');

            return response()->json($payment);

        } catch (Throwable $e) {
            Log::error('Payment checkout gagal', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran gagal dibuat. Silakan coba kembali.',
            ], 500);
        }
    }

/**
 * Mengambil status pembayaran.
 */
public function status()
{
    $payment = session('current_payment');

    if (!$payment || empty($payment['order_code'])) {
        return response()->json([
            'success' => false,
            'message' => 'Transaksi pembayaran tidak ditemukan.',
        ], 404);
    }

    try {
        $result = $this->paymentApi->getStatus($payment['order_code']);

        // Ambil data pembayaran dari respons API.
        $paymentData = $result['data']['data']
            ?? $result['data']
            ?? $result;

        // Simpan status dan nomor antrean terbaru ke session.
        if (is_array($paymentData)) {
            $updatedPayment = array_merge($payment, $paymentData);

            session([
                'current_payment' => $updatedPayment,
            ]);
        }

        return response()->json($result);

    } catch (Throwable $e) {
        Log::error('Gagal mengambil status pembayaran', [
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Status pembayaran belum dapat diperiksa.',
        ], 500);
    }
}
    /**
     * Simulasi pembayaran berhasil untuk mode mock.
     */
    public function simulatePay()
    {
        $payment = session('current_payment');

        if (!$payment || empty($payment['order_code'])) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi pembayaran tidak ditemukan.',
            ], 404);
        }

        try {
            return response()->json(
                $this->paymentApi->simulatePay($payment['order_code'])
            );

        } catch (Throwable $e) {
            Log::error('Simulasi pembayaran gagal', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Simulasi pembayaran gagal.',
            ], 500);
        }
    }

    /**
     * Membatalkan transaksi pembayaran.
     */
    public function cancel()
    {
        $payment = session('current_payment');

        if (!$payment || empty($payment['order_code'])) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi pembayaran tidak ditemukan.',
            ], 404);
        }

        try {
            return response()->json(
                $this->paymentApi->cancel($payment['order_code'])
            );

        } catch (Throwable $e) {
            Log::error('Pembatalan pembayaran gagal', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran gagal dibatalkan.',
            ], 500);
        }
    }
}