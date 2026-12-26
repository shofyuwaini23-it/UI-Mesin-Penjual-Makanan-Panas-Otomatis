<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan</title>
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

.payment-step {
    display: none;
}

.payment-step.active {
    display: block;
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

/* =====================================
   TAHAP 2: METODE PEMBAYARAN
===================================== */

.payment-heading {
    margin: 0 0 18px;
    font-size: 25px;
    font-weight: 700;
    color: #211F1C;
}

.payment-description {
    margin: 0 0 18px;
    color: #6B625A;
    font-size: 15px;
}

/* TOTAL PEMBAYARAN */

.payment-total-card {
    margin-bottom: 14px;
    padding: 16px;
    border-radius: 12px;
    background: #F15A24;
    color: #FFFFFF;
}

.payment-total-card small {
    font-size: 18px;
    font-weight: 700;
}

.payment-total-card h2 {
    margin: 5px 0;
    font-size: 27px;
    color: #FFFFFF;
}

.payment-total-card p {
    margin: 0;
    font-size: 14px;
    color: #FFF0E8;
}

.payment-available {
    margin: 0 0 12px;
    color: #6B625A;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.payment-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

/* =====================================
   CARD METODE PEMBAYARAN
===================================== */

.payment-option {
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    min-height: 76px;
    padding: 13px;
    border: 1px solid #D8C8B8;
    border-radius: 16px;
    cursor: pointer;
    transition: 0.2s ease;
}

.payment-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

/* QRIS */

.payment-option.qris-option {
    background: #211F1C;
    border-color: #211F1C;
    color: #FFFFFF;
}

.qris-option .payment-info strong {
    color: #211F1C;
}

.qris-option .payment-info small {
    color: #6B625A;
}

.qris-option .payment-icon {
    background: #F15A24;
    color: #FFFFFF;
}

.qris-option .payment-arrow {
    color: #F15A24;
}

.payment-option.qris-option:hover {
    border-color: #F15A24;
}

/* VIRTUAL ACCOUNT */

.payment-option.va-option {
    background: #FFF9F2;
    border-color: #D8C8B8;
    color: #211F1C;
}

.va-option .payment-info strong {
    color: #211F1C;
}

.va-option .payment-info small {
    color: #6B625A;
}

.va-option .payment-icon {
    background: #E8D9C8;
    color: #F15A24;
}

.va-option .payment-arrow {
    color: #F15A24;
}

.payment-option.va-option:hover {
    border-color: #F15A24;
    background: #FFF4E9;
}

/* IKON PEMBAYARAN */

.payment-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    border-radius: 11px;
    font-size: 22px;
}

.payment-icon img {
    width: 30px;
    height: 30px;
    object-fit: contain;
}

.payment-info {
    flex: 1;
    min-width: 0;
}

.payment-info strong {
    display: block;
    margin-bottom: 5px;
    font-size: 16px;
    font-weight: 700;
}

.payment-info small {
    display: block;
    font-size: 13px;
    line-height: 1.4;
}

/* IKON PANAH KANAN */

.payment-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.payment-arrow img {
    width: 22px;
    height: 22px;
    object-fit: contain;
}

/* TOMBOL KEMBALI */

.payment-back {
    margin-top: 16px;
    padding: 0;
    border: none;
    background: transparent;
    color: #6B625A;
    font-size: 12px;
    text-align: left;
    cursor: pointer;
}

.payment-back:hover {
    color: #F15A24;
}

/* =====================================
   MODAL QRIS DAN VIRTUAL ACCOUNT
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

                    {{-- TOMBOL LANJUT: PILIH METODE PEMBAYARAN --}}
                    <button type="button"
                            class="checkout-button checkout-next"
                            onclick="showPaymentStep()">
                        LANJUT
                    </button>

                </div>

            </div>

            {{-- TAHAP 2: PILIH METODE PEMBAYARAN --}}
            <div id="paymentStep" class="payment-step">
                <p class="payment-description">
                    Semua transaksi aman dan diproses secara nontunai.
                </p>

                <div class="payment-total-card">
                    <small>TOTAL BAYAR</small>

                    <h2>
                        Rp. {{ number_format($total, 0, ',', '.') }}
                    </h2>

                    <p>
                        {{ $quantity }} × {{ $product['name'] }}
                    </p>
                </div>

                <p class="payment-available">
                    METODE TERSEDIA
                </p>

                <div class="payment-options">

                    {{-- CARD QRIS --}}
                    <label class="payment-option qris-option">

                        <input type="radio"
                               name="payment"
                               value="qris"
                               onchange="confirmPayment('qris')">

                        <div class="payment-icon">
                            <img
                                src="{{ asset('images/icons/qr-code.svg') }}"
                                alt="Ikon QRIS"
                            >
                        </div>

                        <div class="payment-info">
                            <strong>QRIS</strong>

                            <small>
                                Pindai dengan GoPay, OVO, DANA, ShopeePay,
                                atau aplikasi bank.
                            </small>
                        </div>

                        <span class="payment-arrow">
                            <img
                                src="{{ asset('images/icons/chevron-right.svg') }}"
                                alt="Lanjut"
                            >
                        </span>

                    </label>

                    {{-- CARD VIRTUAL ACCOUNT --}}
                    <label class="payment-option va-option">

                        <input type="radio"
                               name="payment"
                               value="va"
                               onchange="confirmPayment('va')">

                        <div class="payment-icon">
                            <img
                                src="{{ asset('images/icons/wallet.svg') }}"
                                alt="Ikon Virtual Account"
                            >
                        </div>

                        <div class="payment-info">
                            <strong>Virtual Account</strong>

                            <small>
                                Transfer melalui m-banking atau e-wallet
                                ke nomor VA.
                            </small>
                        </div>

                        <span class="payment-arrow">
                            <img
                                src="{{ asset('images/icons/chevron-right.svg') }}"
                                alt="Lanjut"
                            >
                        </span>

                    </label>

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

    {{-- MODAL VIRTUAL ACCOUNT --}}
    <div class="payment-overlay" id="vaModal">
        <div class="payment-modal">
            @include('payment.va-modal')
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
        const productId = @json($product['id']);
        const quantity = @json($quantity);
        const csrfToken = @json(csrf_token());

        async function showPaymentStep() {
    const button = document.querySelector('.checkout-next');

    button.disabled = true;
    button.textContent = 'MEMPROSES...';

    try {
        const response = await fetch(orderStoreUrl, {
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

        const result = await response.json();

        if (!response.ok || !result.success) {
            if (result.error_url) {
                window.location.href = result.error_url;
                return;
            }
            throw new Error(result.message || 'Gagal membuat pesanan.');
        }

        // Simpan informasi order dari backend.
        window.currentOrder = result.data;

        document.getElementById('orderStep').classList.remove('active');
        document.getElementById('paymentStep').classList.add('active');

        document.getElementById('checkoutTitle').textContent =
            'Pilih metode pembayaran';

    } catch (error) {
        window.location.href = @json(route('errors.pesanan-gagal'));
        return;
    } finally {
        button.disabled = false;
        button.textContent = 'LANJUT';
    }
}

        // Kembali ke konfirmasi pesanan
        function backToOrderStep() {
            document.getElementById('paymentStep').classList.remove('active');
            document.getElementById('orderStep').classList.add('active');

            document.getElementById('checkoutTitle').textContent =
                'Konfirmasi Pesanan';
        }

        // Membuka modal berdasarkan metode pembayaran
        function confirmPayment(method) {
            const qrisModal = document.getElementById('qrisModal');
            const vaModal = document.getElementById('vaModal');

            if (method === 'qris') {
                vaModal.classList.remove('show');
                qrisModal.classList.add('show');
            }

            if (method === 'va') {
                qrisModal.classList.remove('show');
                vaModal.classList.add('show');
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

        // Menutup modal QRIS atau VA
        function closeModal() {
            document.getElementById('qrisModal').classList.remove('show');
            document.getElementById('vaModal').classList.remove('show');
        }
    </script>

    <script src="{{ asset('js/kiosk-viewport.js') }}"></script>
</body>
</html>