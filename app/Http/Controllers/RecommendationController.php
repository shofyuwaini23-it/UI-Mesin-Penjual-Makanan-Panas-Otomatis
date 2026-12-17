<?php

namespace App\Http\Controllers;

use App\Services\VendingApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Throwable;

class RecommendationController extends Controller
{
    protected VendingApiService $vendingApi;

    public function __construct(VendingApiService $vendingApi)
    {
        $this->vendingApi = $vendingApi;
    }

    /**
     * Mengambil data produk dari API perangkat lunak.
     */
    private function getProducts(): Collection
    {
        try {
            $apiProducts = $this->vendingApi->getProducts();

            return collect($apiProducts)
                ->filter(fn ($item) => $item['is_active'] ?? false)
                ->map(function ($item) {
                    return [
                        'id' => (int) $item['id'],
                        'name' => $item['name'],
                        'price' => (float) $item['price'],
                        'image' => $item['image'] ?? null,
                        'description' => $item['description'] ?? '',
                    ];
                })
                ->values();

        } catch (Throwable $e) {
            report($e);

            abort(
                503,
                'Data produk belum dapat diambil dari server.'
            );
        }
    }

    /**
     * Menampilkan halaman hasil rekomendasi.
     */
    public function index()
    {
        $products = $this->getProducts();

        return view('recommendation.result', compact('products'));
    }
}
