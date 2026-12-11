<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Menu - HotMeal</title>
    <link rel="stylesheet" href="{{ asset('css/kiosk-10inch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
        }

        .catalog-background {
            filter: blur(3px);
            pointer-events: none;
            user-select: none;
        }

        /* Lapisan modal */
        .detail-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(40, 25, 15, 0.35);
        }

        .detail-modal {
            width: 100%;
            max-width: 560px;
            max-height: 94vh;
            overflow-y: auto;
            padding: 18px;
            border-radius: 18px;
            background: #fff7ec;
            border: 1px solid #f0e2d2;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
        }

        .title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .title h2 {
            margin: 0;
            font-size: 30px;
        }

        /* Tombol close: kondisi normal krem dan X hitam */
        .close {
            border: 0;
            border-radius: 10px;
            padding: 8px 12px;
            background: #fff0df !important;
            font-size: 25px;
            color: #000000 !important;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        /* Tombol close saat disentuh atau dipilih */
        .close:hover,
        .close:active,
        .close:focus {
            background: #f4511e !important;
            color: #ffffff !important;
        }

        .close:focus {
            outline: none;
        }

        .food {
            width: 100%;
            height: 282px;
            object-fit: cover;
            border-radius: 14px;
        }

        .product-info {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-top: 16px;
        }

        .product-info h2 {
            margin: 0;
            font-size: 25px;
        }

        .price {
            color: #f4511e;
            font-size: 19px;
            white-space: nowrap;
        }

        /* Card stok tersedia */
        .stock {
            display: inline-block;
            margin-top: 10px;
            margin-bottom: 10px;
            padding: 5px 10px;
            border: 1px solid #b8e6c1;
            border-radius: 8px;
            background: #e4f8e8;
            color: #267a3e;
            font-size: 14px;
            font-weight: 500;
        }

        .description {
            font-size: 13px;
            line-height: 1.6;
            color: #81776e;
        }

        /* Tombol kandungan nutrisi */
        .nutrition {
            width: 100%;
            padding: 14px;
            border: 1px solid #efddca;
            border-radius: 12px;
            background: #fffaf4 !important;
            text-align: left;
            font-size: 17px;
            color: #432718 !important;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease,
                border-color 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        /* Tombol nutrisi tetap cream saat disentuh atau dipilih */
        .nutrition:hover,
        .nutrition:active,
        .nutrition:focus {
            background: #fffaf4 !important;
            border-color: #efddca !important;
            color: #432718 !important;
        }

        .nutrition:focus {
            outline: none;
        }

        .nutrition-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-weight: bold;
        }

        .nutrition-arrow {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            transition: transform 0.3s ease, filter 0.2s ease;
        }

        /* Panah tetap dengan warna normal saat tombol nutrisi disentuh */
        .nutrition:hover .nutrition-arrow,
        .nutrition:active .nutrition-arrow,
        .nutrition:focus .nutrition-arrow {
            filter: none;
        }

        .nutrition.open .nutrition-arrow {
            transform: rotate(180deg);
        }

        .nutrition small {
            display: block;
            margin-top: 7px;
            color: #897f75 !important;
            font-weight: normal;
            transition: color 0.2s ease;
        }

        /* Teks kecil tetap dengan warna normal saat tombol nutrisi disentuh */
        .nutrition:hover small,
        .nutrition:active small,
        .nutrition:focus small {
            color: #897f75 !important;
        }

        /* Detail kandungan nutrisi */
        .nutrition-detail {
            display: none;
            padding: 12px 0 4px;
        }

        .nutrition-detail.open {
            display: block;
        }

        .nutrition-heading {
            margin: 0 0 10px;
            font-size: 16px;
            color: #89715e;
        }

        .nutrition-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .nutrition-item {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 13px;
            border: 1px solid #efddca;
            border-radius: 10px;
            background: #fffaf4;
        }

        .nutrition-item span {
            color: #89715e;
            font-size: 18px;
        }

        .nutrition-item b {
            color: #432718;
            font-size: 17px;
        }

        .nutrition-empty {
            padding: 12px;
            border-radius: 10px;
            background: #fffaf4;
            color: #89715e;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Jumlah pesanan dan tombol beli */
        .purchase {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 16px;
        }

        .quantity {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 6px 8px;
            background: #fff3e5;
            border-radius: 12px;
        }

        .quantity button {
            width: 33px;
            height: 33px;
            border: 0;
            border-radius: 50%;
            background: #ffe5c6;
            font-size: 20px;
            cursor: pointer;
        }

        .quantity .plus {
            background: #f4511e;
            color: white;
        }

        .buy {
            flex: 1;
            padding: 15px 8px;
            border: 0;
            border-radius: 12px;
            background: #432718;
            color: white;
            font-weight: bold;
            font-size: 19px;
            cursor: pointer;
        }

        @media (max-width: 360px) {
            .detail-overlay {
                padding: 10px;
            }

            .detail-modal {
                padding: 14px;
            }

            .food {
                height: 160px;
            }

            .product-info h2 {
                font-size: 17px;
            }

            .price {
                font-size: 17px;
            }

            .purchase {
                gap: 6px;
            }

            .quantity {
                gap: 6px;
            }
        }
    </style>
</head>

<body>
    <div class="catalog-background modal-open">
        @include('partials.catalog')
    </div>

    {{-- MODAL DETAIL PRODUK --}}
    <div class="detail-overlay">
        <main class="detail-modal">
            <div class="title">
                <h2>Detail Menu</h2>
                <button
                    type="button"
                    class="close"
                    onclick="backToMenu()"
                    aria-label="Tutup detail menu"
                >
                    ×
                </button>
            </div>

            <img
                class="food"
                src="{{ $product['image'] }}"
                alt="{{ $product['name'] }}"
            >

            <div class="product-info">
                <h2>{{ $product['name'] }}</h2>

                <div class="price">
                    Rp{{ number_format($product['price'], 0, ',', '.') }}
                </div>
            </div>

            <div class="stock">
                @if($product['stock'] > 0)
                    Stok Tersedia: {{ $product['stock'] }}
                @else
                    Stok Habis
                @endif
            </div>

            {{-- KANDUNGAN NUTRISI --}}
            <button
                type="button"
                class="nutrition"
                id="nutritionButton"
                onclick="toggleNutrition()"
            >
                <span class="nutrition-title">
                    <span>Kandungan Nutrisi</span>

                    <img
                        class="nutrition-arrow"
                        src="{{ asset('images/icons/chevron-down.svg') }}"
                        alt="Panah buka informasi nutrisi"
                    >
                </span>

                <small>Lihat informasi nutrisi menu</small>
            </button>

            <div class="nutrition-detail" id="nutrition">

                <p class="nutrition-heading">
                    Informasi gizi per 1 porsi:
                </p>

                @if(isset($product['nutrition']))
                    <div class="nutrition-list">

                        <div class="nutrition-item">
                            <span>Kalori</span>
                            <b>
                                {{ $product['nutrition']['kalori'] ?? '-' }} kkal
                            </b>
                        </div>

                        <div class="nutrition-item">
                            <span>Karbohidrat</span>
                            <b>
                                {{ $product['nutrition']['karbohidrat'] ?? '-' }} g
                            </b>
                        </div>

                        <div class="nutrition-item">
                            <span>Lemak</span>
                            <b>
                                {{ $product['nutrition']['lemak'] ?? '-' }} g
                            </b>
                        </div>

                        <div class="nutrition-item">
                            <span>Protein</span>
                            <b>
                                {{ $product['nutrition']['protein'] ?? '-' }} g
                            </b>
                        </div>

                    </div>
                @else
                    <div class="nutrition-empty">
                        Informasi nutrisi belum tersedia untuk menu ini.
                    </div>
                @endif
            </div>

            {{-- JUMLAH PESANAN --}}
            <div class="purchase">

                <div class="quantity">
                    <button type="button" onclick="changeQty(-1)">−</button>

                    <b id="qty">1</b>

                    <button
                        type="button"
                        class="plus"
                        onclick="changeQty(1)"
                    >
                        +
                    </button>
                </div>

                <button
                    type="button"
                    class="buy"
                    onclick="buyProduct()"
                >
                    BELI  Rp<span id="totalPrice">{{ number_format($product['price'], 0, ',', '.') }}</span>
                </button>
            </div>
        </main>
    </div>

    <script>
    let quantity = 1;

    const price = {{ $product['price'] }};

    // Tanggal dan waktu
    function updateDate() {
        const dateElement = document.getElementById('date');
        const timeElement = document.getElementById('time');

        if (!dateElement || !timeElement) return;

        const now = new Date();

        dateElement.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'short',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        });

        timeElement.textContent = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            timeZone: 'Asia/Jakarta'
        }) + ' WIB';
    }

    updateDate();
    setInterval(updateDate, 60000);

    // Membuka dan menutup informasi nutrisi
    function toggleNutrition() {
        document.getElementById('nutrition').classList.toggle('open');
        document.getElementById('nutritionButton').classList.toggle('open');
    }

    // Memperbarui jumlah dan total harga
    function updateOrder() {
        const total = price * quantity;

        document.getElementById('qty').textContent = quantity;

        document.getElementById('totalPrice').textContent =
            total.toLocaleString('id-ID');
    }

    // Menambah atau mengurangi jumlah pesanan
    function changeQty(value) {
        quantity = Math.max(1, Math.min(8, quantity + value));

        updateOrder();
    }

    // Kembali ke katalog dengan pencarian dan kategori sebelumnya
    function backToMenu() {
        const url = new URL(
            @json(route('products.index')),
            window.location.origin
        );

        url.searchParams.set('search', @json($search ?? ''));
        url.searchParams.set('category', @json($category ?? 'all'));

        window.location.href = url.toString();
    }

    // Menuju halaman konfirmasi pesanan
    function buyProduct() {
        const url = new URL(
            @json(route('checkout.show', $product['id'])),
            window.location.origin
        );

        url.searchParams.set('quantity', quantity);

        window.location.href = url.toString();
    }
    </script>

    <script src="{{ asset('js/kiosk-viewport.js') }}"></script>
</body>
</html>