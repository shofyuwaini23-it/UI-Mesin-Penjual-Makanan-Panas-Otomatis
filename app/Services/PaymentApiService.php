<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaymentApiService
{
    private function client()
    {
        $baseUrl = config('services.payment.base_url');

        if (empty($baseUrl)) {
            throw new RuntimeException(
                'Payment API belum dikonfigurasi.'
            );
        }

        return Http::acceptJson()
            ->asJson()
            ->baseUrl(rtrim($baseUrl, '/'))
            ->timeout(config('services.payment.timeout', 15));
    }

    public function health(): array
    {
        return $this->client()
            ->get('/health')
            ->throw()
            ->json();
    }

    public function createCheckout(array $data): array
    {
        return $this->client()
            ->post('/payments/checkout', $data)
            ->throw()
            ->json();
    }

    public function getStatus(string $orderCode): array
    {
        return $this->client()
            ->get('/payments/' . urlencode($orderCode) . '/status')
            ->throw()
            ->json();
    }

    public function simulatePay(string $orderCode): array
    {
        return $this->client()
            ->post(
                '/payments/' . urlencode($orderCode) . '/simulate-pay'
            )
            ->throw()
            ->json();
    }

    public function cancel(string $orderCode): array
    {
        return $this->client()
            ->post(
                '/payments/' . urlencode($orderCode) . '/cancel'
            )
            ->throw()
            ->json();
    }
}
