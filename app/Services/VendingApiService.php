<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class VendingApiService
{
    private function client()
    {
        $baseUrl = config('services.vending.base_url');

        if (empty($baseUrl)) {
            throw new RuntimeException(
                'API backend belum dikonfigurasi. Isi API_BASE_URL di file .env.'
            );
        }

        return Http::acceptJson()
            ->baseUrl(rtrim($baseUrl, '/'))
            ->timeout(config('services.vending.timeout', 15));
    }

    /**
     * Mengambil seluruh produk dari API.
     * Data disimpan dalam cache selama 5 menit.
     */
    public function getProducts(): array
    {
        return Cache::remember(
            'vending_products',
            now()->addMinutes(5),
            function () {
                $products = [];
                $page = 1;
                $lastPage = 1;

                do {
                    $response = $this->client()
                        ->get('/api/v1/products', [
                            'page' => $page,
                        ])
                        ->throw();

                    $result = $response->json();

                    if (!($result['success'] ?? false)) {
                        throw new RuntimeException(
                            'Gagal mengambil data produk dari API.'
                        );
                    }

                    $pagination = $result['data'] ?? [];
                    $pageProducts = $pagination['data'] ?? [];

                    $products = array_merge(
                        $products,
                        $pageProducts
                    );

                    $lastPage = (int) (
                        $pagination['last_page'] ?? 1
                    );

                    $page++;

                } while ($page <= $lastPage);

                return $products;
            }
        );
    }

    /**
     * Mengambil inventory berdasarkan mesin.
     * Data disimpan dalam cache selama 30 detik.
     */
    public function getInventory(): array
    {
        return Cache::remember(
            'vending_inventory_machine_3',
            now()->addSeconds(30),
            function () {
                $response = $this->client()
                    ->get('/api/v1/inventory', [
                        'machine_id' => 3,
                    ])
                    ->throw();

                $result = $response->json();

                if (!($result['success'] ?? false)) {
                    throw new RuntimeException(
                        'Gagal mengambil data inventory dari API.'
                    );
                }

                return $result['data'] ?? [];
            }
        );
    }
}
