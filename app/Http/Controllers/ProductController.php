<?php

namespace App\Http\Controllers;

use App\Services\VendingApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Throwable;

class ProductController extends Controller
{
    protected VendingApiService $vendingApi;

    public function __construct(VendingApiService $vendingApi)
    {
        $this->vendingApi = $vendingApi;
    }

    /**
     * Mengubah data API menjadi format produk aplikasi.
     */
    private function formatProducts(
        array $apiProducts,
        array $inventory = []
    ): Collection {
        $stockByProduct = collect($inventory)
            ->groupBy(fn ($item) => data_get($item, 'product.id'))
            ->map(function ($items) {
                return $items->sum(
                    fn ($item) => (int) ($item['available_qty'] ?? 0)
                );
            });

        return collect($apiProducts)
            ->filter(fn ($item) => $item['is_active'] ?? false)
            ->map(function ($item) use ($stockByProduct) {

                $categoryName = data_get(
                    $item,
                    'category.name',
                    'Lainnya'
                );

                $categoryKey = str_contains(
                    strtolower($categoryName),
                    'snack'
                ) ? 'snack' : 'makanan';

                $productId = (int) $item['id'];

                return [
                    'id' => $productId,
                    'name' => $item['name'],
                    'price' => (float) $item['price'],
                    'category' => $categoryName,
                    'category_key' => $categoryKey,
                    'recommended' => $item['recommended'] ?? false,
                    'image' => $item['image'] ?? null,
                    'description' => $item['description'] ?? '',
                    'nutrition' => null,
                    'stock' => (int) $stockByProduct->get($productId, 0),
                ];
            })
            ->values();
    }

    /**
     * Mengambil produk saja untuk katalog.
     */
    private function products(): Collection
    {
        try {
            $apiProducts = $this->vendingApi->getProducts();

            return $this->formatProducts($apiProducts);

        } catch (Throwable $e) {
            report($e);

            abort(
                503,
                'Data produk belum dapat diambil dari server. Silakan coba kembali.'
            );
        }
    }

    /**
     * Mengambil produk beserta inventory untuk halaman yang membutuhkan stok.
     */
    private function productsWithStock(): Collection
    {
        try {
            $apiProducts = $this->vendingApi->getProducts();
            $inventory = $this->vendingApi->getInventory();

            return $this->formatProducts(
                $apiProducts,
                $inventory
            );

        } catch (Throwable $e) {
            report($e);

            abort(
                503,
                'Data produk atau stok belum dapat diambil dari server. Silakan coba kembali.'
            );
        }
    }

    /**
     * Filter pencarian dan kategori.
     */
    private function filterProducts($products, $search, $category)
    {
        return $products->filter(function ($product) use (
            $search,
            $category
        ) {
            $matchSearch = $search === '' ||
                str_contains(
                    strtolower($product['name']),
                    strtolower($search)
                );

            $matchCategory = match ($category) {
                'recommended' => $product['recommended'],
                'makanan' => $product['category_key'] === 'makanan',
                'snack' => $product['category_key'] === 'snack',
                default => true,
            };

            return $matchSearch && $matchCategory;
        })->values();
    }

    /**
     * Menentukan jumlah pesanan maksimal 8 dan sesuai stok.
     */
    private function orderQuantity(Request $request, $product)
    {
        $quantity = max(
            1,
            min(8, (int) $request->query('quantity', 1))
        );

        abort_if(
            $product['stock'] <= 0,
            409,
            'Produk sedang habis.'
        );

        return min($quantity, $product['stock']);
    }

    public function index(Request $request)
    {
        // Katalog hanya mengambil data produk, tanpa inventory.
        $allProducts = $this->products();

        $search = trim($request->query('search', ''));
        $category = $request->query('category', 'all');

        $products = $this->filterProducts(
            $allProducts,
            $search,
            $category
        );

        return view('products.index', compact(
            'products',
            'search',
            'category'
        ));
    }

    public function show(Request $request, $id)
    {
        $allProducts = $this->productsWithStock();

        $product = $allProducts->firstWhere('id', (int) $id);

        abort_if(!$product, 404);

        $search = trim($request->query('search', ''));
        $category = $request->query('category', 'all');

        $products = $this->filterProducts(
            $allProducts,
            $search,
            $category
        );

        return view('products.show', compact(
            'product',
            'products',
            'search',
            'category'
        ));
    }

    public function checkout(Request $request, $id)
    {
        // Ambil data sekali saja untuk menghindari request berulang.
        $allProducts = $this->productsWithStock();

        $product = $allProducts->firstWhere('id', (int) $id);

        abort_if(!$product, 404);

        $quantity = $this->orderQuantity($request, $product);

        $search = trim($request->query('search', ''));
        $category = $request->query('category', 'all');

        $products = $this->filterProducts(
            $allProducts,
            $search,
            $category
        );

        $total = $product['price'] * $quantity;

        return view('products.check', compact(
            'product',
            'products',
            'quantity',
            'total',
            'search',
            'category'
        ));
    }

    public function processing(Request $request, $id)
    {
        $allProducts = $this->productsWithStock();

        $product = $allProducts->firstWhere('id', (int) $id);

        abort_if(!$product, 404);

        $quantity = $this->orderQuantity($request, $product);

        $method = strtolower($request->query('method', 'qris'));

        abort_unless(
            in_array($method, ['qris', 'va'], true),
            404
        );

        $total = $product['price'] * $quantity;
        $orderNumber = 'A-024';

        return view('payment.processing', compact(
            'product',
            'quantity',
            'method',
            'total',
            'orderNumber'
        ));
    }

    public function status(Request $request, $id)
    {
        $allProducts = $this->productsWithStock();

        $product = $allProducts->firstWhere('id', (int) $id);

        abort_if(!$product, 404);

        $quantity = $this->orderQuantity($request, $product);

        $total = $product['price'] * $quantity;
        $orderNumber = 'A-024';

        return view('products.status', compact(
            'product',
            'quantity',
            'total',
            'orderNumber'
        ));
    }

    public function finished(Request $request, $id)
    {
        $allProducts = $this->productsWithStock();

        $product = $allProducts->firstWhere('id', (int) $id);

        abort_if(!$product, 404);

        $quantity = $this->orderQuantity($request, $product);

        $total = $product['price'] * $quantity;
        $orderNumber = 'A-024';

        return view('products.finished', compact(
            'product',
            'quantity',
            'total',
            'orderNumber'
        ));
    }
}
