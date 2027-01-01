<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - HotMeal</title>
    <link rel="stylesheet" href="{{ asset('css/kiosk-10inch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
}

/* =====================================
   BACKGROUND DAN OVERLAY
===================================== */

.catalog-background {
    filter: blur(3px);
    pointer-events: none;
    user-select: none;
}

.checkout-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 14px;
    background: rgba(33, 31, 28, 0.45);
}

/* =====================================
   MODAL KONFIRMASI
===================================== */

.checkout-modal {
    position: relative;
    width: 100%;
    max-width: 560px;
    max-height: 94vh;
    overflow-y: auto;
    padding: 24px;
    border: 1px solid #D8C8B8;
    border-radius: 17px;
    background: #FFF9F2;
    color: #211F1C;
    box-shadow: 0 8px 30px rgba(33, 31, 28, 0.16);
}

.checkout-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}

.checkout-header h2 {
    margin: 0;
    font-size: 23px;
    font-weight: 700;
    color: #211F1C;
}

.checkout-close {
    flex-shrink: 0;
    width: 42px;
    height: 42px;
    border: none;
    border-radius: 10px;
    background: #fff0df;
    color: #432718;
    font-size: 25px;
    cursor: pointer;
    transition: 0.2s ease;
}

.checkout-close:hover {
    background: #F15A24;
    color: #FFFFFF;
}

/* =====================================
   TAHAP 1: KONFIRMASI PESANAN
===================================== */

.checkout-product {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.checkout-product img {
    width: 82px;
    height: 82px;
    object-fit: cover;
    border-radius: 11px;
}

.checkout-product-info {
    flex: 1;
    min-width: 0;
}

.checkout-product-info h3 {
    margin: 0 0 5px;
    font-size: 20px;
    color: #211F1C;
}

.checkout-product-info p {
    margin: 3px 0;
    font-size: 17px;
    font-weight: 600;
    color: #F15A24;
}

.checkout-quantity {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0 15px;
    border-bottom: 1px solid #D8C8B8;
    font-size: 19px;
    color: #51483F;
}

.checkout-quantity strong {
    font-size: 17px;
    color: #211F1C;
}

/* TOTAL PESANAN */

.checkout-total-card {
    margin-top: 12px;
    padding: 15px;
    border: 1px solid #E8D9C8;
    border-radius: 12px;
    background: #FFF4E9;
    color: #211F1C;
}

.checkout-total-card small {
    display: block;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: #51483F;
}

.checkout-total-card h2 {
    margin: 5px 0;
    font-size: 26px;
    color: #F15A24;
}

.checkout-total-card p {
    margin: 0;
    font-size: 16px;
    color: #6B625A;
}

.checkout-question {
    margin: 16px 0 10px;
    font-size: 18px;
    font-weight: 600;
    color: #211F1C;
}

/* TOMBOL KONFIRMASI */

.checkout-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}

.checkout-button {
    min-height: 48px;
    padding: 12px;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s ease;
}

.checkout-edit {
    background: #E8D9C8;
    color: #211F1C;
}

.checkout-edit:hover {
    background: #D8C3AC;
}

.checkout-next {
    background: #F15A24;
    color: #FFFFFF;
}

.checkout-next:hover {
    background: #D94B19;
}

.checkout-button:hover {
    transform: translateY(-1px);
}

.checkout-button:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
}

/* =====================================
   MODAL QRIS
===================================== */

.payment-overlay {
    position: fixed;
    inset: 0;
    z-index: 1100;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 14px;
    background: rgba(33, 31, 28, 0.55);
}

.payment-overlay.show {
    display: flex;
}

.payment-modal {
    position: relative;
    width: 100%;
    max-width: 520px;
    max-height: 94vh;
    overflow-y: auto;
    padding: 24px;
    border: 1px solid #D8C8B8;
    border-radius: 16px;
    background: #FFF9F2;
    color: #211F1C;
    box-shadow: 0 8px 30px rgba(33, 31, 28, 0.18);
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 600px) {
    .checkout-modal,
    .payment-modal {
        padding: 18px;
    }

    .checkout-header h2 {
        font-size: 21px;
    }

    .checkout-total-card h2,
    .payment-total-card h2 {
        font-size: 24px;
    }
}
    </style>
</head>

<body>

    {{-- LATAR BELAKANG KATALOG --}}
    <div class="catalog-background modal-open">
        @include('partials.catalog')
    </div>

    {{-- MODAL KONFIRMASI PESANAN --}}
    <div class="checkout-overlay">
        <div class="checkout-modal">

            <div class="checkout-header">
                <h2 id="checkoutTitle">Konfirmasi Pesanan</h2>

                <button type="button"
                        class="checkout-close"
                        onclick="closeCheckout()">
                    ×
                </button>
            </div>

            {{-- TAHAP 1 --}}
            <div id="orderStep" class="payment-step active">

                <div class="checkout-product">

                    <img src="{{ $product['image'] }}"
                         alt="{{ $product['name'] }}">

                    <div class="checkout-product-info">
                        <h3>{{ $product['name'] }}</h3>

                        <p>
                            Rp. {{ number_format($product['price'], 0, ',', '.') }}
                        </p>
                    </div>

                </div>

                <div class="checkout-quantity">
                    <span>Jumlah</span>
                    <strong>{{ $quantity }}</strong>
                </div>

                <div class="checkout-total-card">
                    <small>TOTAL BAYAR</small>

                    <h2>
                        Rp. {{ number_format($total, 0, ',', '.') }}
                    </h2>

                    <p>
                        {{ $quantity }} × {{ $product['name'] }}
                    </p>
                </div>

                <p class="checkout-question">
                    Apakah pesanan Anda sudah benar?
                </p>

                <div class="checkout-actions">

                    {{-- TOMBOL UBAH: KEMBALI KE DETAIL MENU --}}
                    <button type="button"
                            class="checkout-button checkout-edit"
                            onclick="editOrder()">
                        UBAH
                    </button>

                    {{-- TOMBOL LANJUT: BUAT PESANAN DAN BUKA QRIS --}}
                    <button type="button"
                            class="checkout-button checkout-next"
                            onclick="createOrderAndOpenQris()">
                        LANJUT
                    </button>

                </div>

            </div>

        </div>
    </div>

    {{-- MODAL QRIS --}}
    <div class="payment-overlay" id="qrisModal">
        <div class="payment-modal">
            @include('payment.qris-modal')
        </div>
    </div>

    @php
        $checkoutBackUrl = route('products.show', $product['id']);
        $catalogUrl = route('products.index');
        $orderStoreUrl = route('orders.store');
    @endphp

    <script>
        const checkoutBackUrl = @json($checkoutBackUrl);
        const catalogUrl = @json($catalogUrl);
        const orderStoreUrl = @json($orderStoreUrl);
        const paymentCheckoutUrl = @json(route('payment.checkout'));
        const productId = @json($product['id']);
        const quantity = @json($quantity);
        const csrfToken = @json(csrf_token());

        // Buat pesanan melalui Vending API,
// kemudian buat transaksi QRIS melalui Payment API.
async function createOrderAndOpenQris() {
    const button = document.querySelector('.checkout-next');

    if (!button || button.disabled) return;

    button.disabled = true;
    button.textContent = 'MEMPROSES...';

    try {
        // TAHAP 1: Buat pesanan melalui Vending API.
        const orderResponse = await fetch(orderStoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        });

        const orderResult = await orderResponse.json();

        if (!orderResponse.ok || !orderResult.success) {
            if (orderResult.error_url) {
                window.location.href = orderResult.error_url;
                return;
            }

            throw new Error(
                orderResult.message || 'Gagal membuat pesanan.'
            );
        }

        // Simpan informasi pesanan.
        window.currentOrder = orderResult.data;

        // TAHAP 2: Buat transaksi QRIS melalui Payment API.
        const paymentResponse = await fetch(paymentCheckoutUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const paymentResult = await paymentResponse.json();

        if (!paymentResponse.ok || !paymentResult.success) {
            throw new Error(
                paymentResult.message ||
                'Gagal membuat transaksi pembayaran.'
            );
        }

        // Simpan informasi pembayaran.
        window.currentPayment = paymentResult.data;

        // TAHAP 3: Tampilkan modal QRIS.
        document.getElementById('qrisModal').classList.add('show');

        // Tampilkan QRIS dan informasi pembayaran dari API.
        startQrisPayment(paymentResult.data);

    } catch (error) {
        console.error('Gagal memproses pesanan:', error);

        alert(
            error.message ||
            'Pesanan gagal diproses. Silakan coba kembali.'
        );

    } finally {
        button.disabled = false;
        button.textContent = 'LANJUT';
    }
}
        // Tombol UBAH: kembali ke detail menu
        function editOrder() {
            window.location.href = checkoutBackUrl;
        }

        // Tombol X: kembali langsung ke katalog
        function closeCheckout() {
            window.location.href = catalogUrl;
        }

        // Menutup modal QRIS
       function closeModal() {
    const confirmClose = confirm(
        'Tutup tampilan QRIS? Transaksi tetap aktif dan status pembayaran masih dipantau.'
    );

    if (!confirmClose) return;

    document.getElementById('qrisModal').classList.remove('show');

    const checkoutMessage = document.getElementById('checkoutMessage');

    if (checkoutMessage) {
        checkoutMessage.textContent =
            'Pembayaran QRIS masih menunggu konfirmasi. Silakan selesaikan pembayaran.';
    }
}
    </script>

    <script src="{{ asset('js/kiosk-viewport.js') }}"></script>
</body>
</html>