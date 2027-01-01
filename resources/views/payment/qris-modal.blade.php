<div class="modal-header">
    <div>
        <h2>Pembayaran QRIS</h2>
    </div>

    <button class="close" type="button" onclick="closeModal()">×</button>
</div>

<div class="qris-total">
    <small>TOTAL PEMBAYARAN</small>
    <h2 id="qrisAmount">Menunggu pembayaran...</h2>
    <p id="qrisMenu"></p>
</div>

<div class="qris-timer">
    <span>Selesaikan pembayaran sebelum waktu habis</span>
    <strong id="qrisTimer">02:00</strong>
</div>

<div class="qris-code">
    <div id="qrisCode"></div>
</div>

<p class="qris-note" id="qrisNote">
    Menyiapkan kode QRIS pembayaran...
</p>

<div id="qrisStatus" class="qris-status" role="status"></div>

<div class="qris-actions">
    <button type="button"
            class="qris-success"
            id="qrisSimulateButton"
            onclick="simulateQrisSuccess()">
        Simulasikan Pembayaran
    </button>
</div>

<div id="qrisRetryActions" style="display: none;">
    <button type="button"
            class="qris-success"
            id="qrisRetryButton"
            onclick="retryQrisPayment()">
        Buat QRIS Baru
    </button>
</div>

<script>
    let qrisRemaining = 0;
    let qrisInterval = null;
    let qrisStatusInterval = null;
    let currentPaymentCode = null;
    let paymentRedirecting = false;

    const paymentStatusUrl = @json(route('payment.status'));
    const paymentSimulateUrl = @json(route('payment.simulate'));
    const qrisRetryCheckoutUrl = @json(route('payment.checkout'));

    const processingUrl = @json(route('payment.processing', [
        'id' => $product['id']
    ]));

    const paymentCsrfToken = @json(csrf_token());
    const paymentQuantity = @json($quantity);

    function startQrisPayment(paymentData) {
        clearInterval(qrisInterval);
        clearInterval(qrisStatusInterval);

        paymentRedirecting = false;

        document.getElementById('qrisRetryActions').style.display = 'none';

        const retryButton = document.getElementById('qrisRetryButton');
        retryButton.disabled = false;
        retryButton.textContent = 'Buat QRIS Baru';

        const statusElement = document.getElementById('qrisStatus');
        statusElement.style.display = 'none';
        statusElement.textContent = '';

        currentPaymentCode = paymentData?.order_code;

        if (!currentPaymentCode) {
            showQrisError('Data transaksi pembayaran tidak valid.');
            return;
        }

        const amount = paymentData.total_amount || 0;

        document.getElementById('qrisAmount').textContent =
            'Rp ' + Number(amount).toLocaleString('id-ID');

        document.getElementById('qrisMenu').textContent =
            paymentData.menu_name || '';

        qrisRemaining = Number(paymentData.remaining_seconds || 0);

        document.getElementById('qrisNote').textContent =
            'Silakan pindai kode QR menggunakan aplikasi pembayaran yang mendukung QRIS.';

        const qrContainer = document.getElementById('qrisCode');
        qrContainer.innerHTML = '';

        const qr = paymentData.payment || {};

        if (qr.qr_url) {
            const image = document.createElement('img');
            image.src = qr.qr_url;
            image.alt = 'Kode QRIS pembayaran';
            image.style.width = '210px';
            image.style.height = '210px';
            qrContainer.appendChild(image);

        } else if (qr.qr_string) {
            if (typeof QRCode === 'undefined') {
                showQrisError('Generator QR belum berhasil dimuat.');
                return;
            }

            new QRCode(qrContainer, {
                text: qr.qr_string,
                width: 210,
                height: 210,
                correctLevel: QRCode.CorrectLevel.M
            });

        } else {
            showQrisError('Kode QRIS tidak tersedia dari Payment API.');
            return;
        }

        updateQrisTimer();

        if (qrisRemaining > 0) {
            qrisInterval = setInterval(updateQrisTimer, 1000);
        }

        checkQrisPaymentStatus();
        qrisStatusInterval = setInterval(checkQrisPaymentStatus, 3000);

        document.getElementById('qrisSimulateButton').disabled = false;
    }

    function updateQrisTimer() {
        const timer = document.getElementById('qrisTimer');

        const minutes = Math.floor(qrisRemaining / 60);
        const seconds = qrisRemaining % 60;

        timer.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        if (qrisRemaining <= 0) {
            clearInterval(qrisInterval);

            timer.textContent = '00:00';

            document.getElementById('qrisNote').textContent =
                'Waktu pembayaran berakhir. Memeriksa status transaksi...';

            checkQrisPaymentStatus();
            return;
        }

        qrisRemaining--;
    }

    async function checkQrisPaymentStatus() {
        if (!currentPaymentCode || paymentRedirecting) return;

        try {
            const response = await fetch(paymentStatusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Gagal memeriksa status pembayaran.'
                );
            }

            const payment = result.data?.data ?? result.data;
            const status = String(payment?.status || '').toLowerCase();

            if (status === 'paid') {
                goToProcessing();
                return;
            }

            if (['expired', 'cancelled', 'failed'].includes(status)) {
                clearInterval(qrisInterval);
                clearInterval(qrisStatusInterval);

                const messages = {
                    expired: 'Waktu pembayaran telah berakhir.',
                    cancelled: 'Transaksi pembayaran dibatalkan.',
                    failed: 'Pembayaran gagal diproses.'
                };

                showQrisError(messages[status]);

                document.getElementById('qrisSimulateButton').disabled = true;

                document.getElementById('qrisNote').textContent =
                    'Silakan buat transaksi QRIS baru untuk melanjutkan pembayaran.';

                document.getElementById('qrisRetryActions').style.display =
                    'block';
            }

        } catch (error) {
            console.error('Pemeriksaan status QRIS:', error);
        }
    }

    function goToProcessing() {
        if (paymentRedirecting) return;

        paymentRedirecting = true;

        clearInterval(qrisInterval);
        clearInterval(qrisStatusInterval);

        const params = new URLSearchParams({
            quantity: paymentQuantity,
            method: 'qris'
        });

        window.location.href =
            processingUrl + '?' + params.toString();
    }

    function showQrisError(message) {
        const status = document.getElementById('qrisStatus');

        status.className = 'qris-status error';
        status.style.display = 'block';
        status.textContent = message;
    }

    async function simulateQrisSuccess() {
        const button = document.getElementById('qrisSimulateButton');

        if (!currentPaymentCode || button.disabled || paymentRedirecting) {
            return;
        }

        button.disabled = true;
        button.textContent = 'MEMPROSES...';

        try {
            const response = await fetch(paymentSimulateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': paymentCsrfToken
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Simulasi pembayaran gagal.'
                );
            }

            goToProcessing();

        } catch (error) {
            showQrisError(error.message);

            button.disabled = false;
            button.textContent = 'Coba Simulasi Lagi';
        }
    }

    async function retryQrisPayment() {
        const button = document.getElementById('qrisRetryButton');

        if (button.disabled || paymentRedirecting) return;

        button.disabled = true;
        button.textContent = 'Membuat QRIS baru...';

        try {
            const response = await fetch(qrisRetryCheckoutUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': paymentCsrfToken
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success || !result.data) {
                throw new Error(
                    result.message || 'QRIS baru gagal dibuat.'
                );
            }

            startQrisPayment(result.data);

        } catch (error) {
            showQrisError(
                error.message || 'Gagal membuat QRIS baru.'
            );

            button.disabled = false;
            button.textContent = 'Coba Buat QRIS Lagi';
        }
    }
</script>