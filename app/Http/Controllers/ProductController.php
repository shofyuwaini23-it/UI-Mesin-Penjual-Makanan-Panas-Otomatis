<?php

namespace App\Http\Controllers;

use App\Services\VendingApiService;
use App\Services\NutriRecApiService;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductController extends Controller
{
    protected VendingApiService $vendingApi;
    protected NutriRecApiService $nutriRecApi;

    public function __construct(
        VendingApiService $vendingApi,
        NutriRecApiService $nutriRecApi
    ) {
        $this->vendingApi = $vendingApi;
        $this->nutriRecApi = $nutriRecApi;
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

$nutritionData = DB::connection('nutrirec')
    ->table('makanan as m')
    ->join(
        'informasi_gizi as g',
        'm.id_makanan',
        '=',
        'g.id_makanan'
    )
    ->where('m.nama_makanan', $item['name'])
    ->select(
        'g.kalori',
        'g.karbohidrat',
        'g.lemak',
        'g.protein'
    )
    ->first();

                return [
                    'id' => $productId,
                    'name' => $item['name'],
                    'price' => (float) $item['price'],
                    'category' => $categoryName,
                    'category_key' => $categoryKey,
                    'recommended' => $item['recommended'] ?? false,
                    'image' => $item['image'] ?? null,
                    'description' => $item['description'] ?? '',
                    'nutrition' => $nutritionData ? [
    'kalori' => $nutritionData->kalori,
    'karbohidrat' => $nutritionData->karbohidrat,
    'lemak' => $nutritionData->lemak,
    'protein' => $nutritionData->protein,
] : null,
                    'stock' => (int) $stockByProduct->get($productId, 0),
                ];
            })
            ->values();
    }

/**
 * Memilih maksimal 3 produk untuk rekomendasi simulasi.
 */
private function simulateRecommendations(
    Collection $products,
    string $calorie,
    string $nutrition
): Collection {

    // Kata kunci sementara berdasarkan prioritas nutrisi.
    $keywords = match (strtolower($nutrition)) {
        'protein' => [
            'ayam', 'sapi', 'telur', 'tahu',
            'ikan', 'daging', 'bakso'
        ],
        'karbohidrat' => [
            'nasi', 'mie', 'bihun',
            'lontong', 'bubur'
        ],
        'lemak' => [
            'goreng', 'santan', 'balado'
        ],
        'seimbang' => [
            'sayur', 'pecel', 'capcay', 'sop'
        ],
        default => [],
    };

    // Cocokkan kata kunci dengan nama dan deskripsi produk.
    $matched = $products->filter(function ($product) use ($keywords) {
        $text = strtolower(
            $product['name'] . ' ' . $product['description']
        );

        foreach ($keywords as $keyword) {
            if (str_contains($text, $keyword)) {
                return true;
            }
        }

        return false;
    });

    // Jika tidak ada kecocokan, gunakan produk tersedia sebagai alternatif.
    $selected = $matched->isNotEmpty()
        ? $matched
        : $products;

    // Ambil maksimal 3 produk.
    return $selected
        ->take(3)
        ->values();
}


/**
 * Menghasilkan rekomendasi makanan melalui NutriRec Hybrid API.
 */

public function recommendationSimulation(Request $request)
{
    $validated = $request->validate([
        'calorie' => [
            'required',
            'in:Rendah,Sedang,Tinggi'
        ],
        'nutrition' => [
            'required',
            'in:Protein,Karbohidrat,Lemak,Seimbang'
        ],
        'has_allergy' => [
            'required',
            'in:Ya,Tidak'
        ],
        'allergy_ingredients' => [
            'nullable',
            'array'
        ],
        'allergy_ingredients.*' => [
            'string'
        ],
    ]);

    try {
        // 1. Ambil referensi dari NutriRec AI.
        $reference = $this->nutriRecApi->getReferenceData();

        $calorie = collect($reference['target_kalori'] ?? [])
            ->firstWhere('nama_kategori', $validated['calorie']);

        $nutrition = collect($reference['prioritas_nutrisi'] ?? [])
            ->firstWhere('nama_prioritas', $validated['nutrition']);

        if (!$calorie || !$nutrition) {
            throw new \RuntimeException(
                'Data referensi kalori atau nutrisi tidak ditemukan.'
            );
        }

        // 2. Konversi pilihan alergi menjadi ID API.
        $selectedAllergens = $validated['allergy_ingredients'] ?? [];

        $allergenReferences = collect($reference['alergen'] ?? []);

        $allergenIds = [];

        if ($validated['has_allergy'] === 'Ya') {
            if (empty($selectedAllergens)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pilih minimal satu bahan alergi.',
                ], 422);
            }

            foreach ($selectedAllergens as $name) {
                $allergen = $allergenReferences->firstWhere(
                    'nama_alergen',
                    $name
                );

                if (!$allergen) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Referensi alergen tidak ditemukan: ' . $name,
                    ], 422);
                }

                $allergenIds[] = (int) $allergen['id_alergen'];
            }
        }

        // 3. Susun payload sesuai kontrak Hybrid API.
        $payload = [
            'target_kalori_id' => (int) $calorie['id_target'],
            'prioritas_id' => (int) $nutrition['id_prioritas'],
            'status_alergi' => $validated['has_allergy'] === 'Ya',
            'alergen_ids' => $allergenIds,
        ];

        // 4. Minta rekomendasi dari NutriRec AI.
        $recommendations = $this->nutriRecApi
            ->getHybridRecommendations($payload);

        // 5. Ambil produk dari Vending API.
        $vendingProducts = collect(
            $this->vendingApi->getProducts()
        );

        // 6. Cocokkan kandidat AI dengan produk Vending API.
        $candidates = collect($recommendations['kandidat'] ?? []);

        $matchedProducts = [];
        $unmatchedProducts = [];

        foreach ($candidates as $candidate) {
            $aiName = mb_strtolower(
                trim($candidate['nama_makanan'] ?? '')
            );

            $vendingProduct = $vendingProducts->first(
                function ($product) use ($aiName) {
                    $vendingName = mb_strtolower(
                        trim($product['name'] ?? '')
                    );

                    return $vendingName === $aiName;
                }
            );

            if (!$vendingProduct) {
                $unmatchedProducts[] =
                    $candidate['nama_makanan'] ?? 'Nama tidak diketahui';

                continue;
            }

            // Gabungkan data Vending API dan NutriRec AI.
            $matchedProducts[] = array_merge($candidate, [
                'id' => $vendingProduct['id'],
                'name' => $vendingProduct['name'],
                'price' => $vendingProduct['price'],
                'image' => $vendingProduct['image'],
                'description' => $vendingProduct['description'],
            ]);
        }

        // 7. Kirim hasil ke JavaScript.
        return response()->json([
            'success' => true,

            'mode' => $recommendations['mode'] ?? null,
            'version' => $recommendations['versi_model'] ?? null,
            'dataset_version' => $recommendations['versi_dataset'] ?? null,
            'method' => $recommendations['metode_digunakan'] ?? null,
            'fallback' => $recommendations['fallback_digunakan'] ?? false,
            'alpha' => $recommendations['alpha'] ?? null,

            'jumlah_kandidat' => count($matchedProducts),
            'jumlah_kandidat_api' => $recommendations['jumlah_kandidat'] ?? 0,

            'message' => $recommendations['pesan_kosong'] ?? (
                empty($matchedProducts)
                    ? 'Belum ada produk rekomendasi yang cocok dengan katalog.'
                    : 'Preferensi berhasil diproses oleh NutriRec.'
            ),

            'peringatan' => $recommendations['peringatan'] ?? [],
            'produk_tidak_ditemukan' => $unmatchedProducts,

            'data' => $matchedProducts,
        ]);

    } catch (Throwable $e) {

        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Rekomendasi belum dapat ditampilkan.',
        ], 502);
    }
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

        if ($product['stock'] <= 0) {
            throw new HttpResponseException(
                redirect()->route('errors.menu-habis')
            );
        }

        return min($quantity, $product['stock']);
    }

    public function index(Request $request)
{
    // Katalog mengambil produk beserta stok mesin SIMULATOR.
    $allProducts = $this->productsWithStock();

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

        if ($product['stock'] <= 0) {
            return redirect()->route('errors.menu-habis');
        }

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
        $orderNumber = session('current_payment.queue_number', 'Menunggu nomor antrean');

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
        $orderNumber = session('current_payment.queue_number', 'Menunggu nomor antrean');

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
        $orderNumber = session('current_payment.queue_number', 'Menunggu nomor antrean');

        session()->forget([
            'current_order',
            'current_payment',
            'current_payment_status',
        ]);

        return view('products.finished', compact(
            'product',
            'quantity',
            'total',
            'orderNumber'
        ));
    }
    
/**
 * Membuat order melalui API backend.
 */
public function createOrder(Request $request)
{
    $validated = $request->validate([
        'product_id' => ['required', 'integer', 'min:1'],
        'quantity' => ['required', 'integer', 'min:1', 'max:8'],
    ]);

    try {
        $productId = (int) $validated['product_id'];
        $quantity = (int) $validated['quantity'];

        // Ambil informasi produk dari Vending API.
        $product = $this->products()
            ->firstWhere('id', $productId);

        if (!$product) {
            throw new \RuntimeException(
                'Produk tidak ditemukan.'
            );
        }

        // Cari slot dengan stok yang mencukupi.
        $slot = $this->vendingApi->findAvailableSlot(
            $productId,
            $quantity
        );

        // Kirim order ke API backend.
        $order = $this->vendingApi->createOrder([
            [
                'product_id' => $productId,
                'slot_id' => (int) $slot['slot']['id'],
                'quantity' => $quantity,
            ],
        ]);

        // Simpan informasi order untuk tahap pembayaran.
        $currentOrder = [
            'id' => $order['id'],
            'order_code' => $order['order_code'],
            'status' => $order['status'],
            'total_amount' => $order['total_amount'],
            'product_id' => $productId,
            'product_name' => $product['name'],
            'quantity' => $quantity,
        ];

        session([
            'current_order' => $currentOrder,
        ]);

        // Hapus transaksi pembayaran sebelumnya.
        session()->forget('current_payment');

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil dibuat.',
            'data' => $currentOrder,
        ]);

    } catch (Throwable $e) {
        report($e);

        $message = strtolower($e->getMessage());

        $stockFailure = str_contains($message, 'stok')
            || str_contains($message, 'slot dengan stok');

        return response()->json([
            'success' => false,
            'error_type' => $stockFailure
                ? 'menu_habis'
                : 'pesanan_gagal',

            'error_url' => $stockFailure
                ? route('errors.menu-habis')
                : route('errors.pesanan-gagal'),

            'message' => $stockFailure
                ? 'Menu sedang habis atau stok tidak mencukupi.'
                : 'Pesanan gagal diproses. Silakan coba kembali.',
        ], 500);
    }
}
}