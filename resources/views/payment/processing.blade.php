<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memproses Pembayaran - TAREMPA</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kiosk-10inch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <style>
        :root {
            --orange: #F15A24;
            --cream: #fff7ec;
            --brown: #39291e;
            --muted: #887c71;
            --green: #168b61;
        }

        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
        }

        /* KONTEN UTAMA */
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 36px 32px 30px;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .warning {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 30px;
            background: #ffe3d2;
            color: #d94314;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }
        .success-badge-top {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 30px;
            background: #d1fae5;
            color: #065f46;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        h1 {
            margin: 23px 0 14px;
            font-size: 38px;
            line-height: 1.2;
            font-weight: 800;
        }
        .description {
            max-width: 620px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 19px;
            line-height: 1.6;
        }

        /* KARTU ANIMASI */
        .processing-card {
            width: 100%;
            min-height: 380px;
            margin: 30px auto;
            padding: 35px 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid #f2e6da;
            border-radius: 30px;
            background: white;
            box-shadow: 0 12px 32px rgba(77, 48, 26, 0.09);
        }
        .loader {
            width: 160px;
            height: 160px;
            border: 20px solid #ffdfcc;
            border-top-color: var(--orange);
            border-radius: 50%;
            animation: spin 1.2s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ILUSTRASI PEMBAYARAN BERHASIL */
        .success-animation {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 200px;
            height: 200px;
            margin: 0 auto 10px;
        }
        .success-illustration {
            display: block;
            width: 200px;
            height: 200px;
        }
        .success-check {
            stroke-dasharray: 65;
            stroke-dashoffset: 65;
            animation: drawCheck 0.8s ease forwards 0.3s;
        }
        .success-circle-line {
            stroke-dasharray: 180;
            stroke-dashoffset: 180;
            animation: drawCircle 1s ease forwards;
        }

        @keyframes drawCheck {
            to {
                stroke-dashoffset: 0;
            }
        }

        @keyframes drawCircle {
            to {
                stroke-dashoffset: 0;
            }
        }

        .processing-message {
            margin-top: 25px;
            color: var(--orange);
            font-size: 18px;
            font-weight: 700;
        }

        /* KARTU DETAIL TRANSAKSI */
        .steps-card {
            padding: 26px;
            border: 1px solid #f0e3d6;
            border-radius: 28px;
            background: white;
            box-shadow: 0 8px 24px rgba(77, 48, 26, 0.06);
            text-align: left;
        }
        .summary-top-box {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px dashed #e5e7eb;
        }
        .summary-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-amount {
            font-size: 36px;
            font-weight: 900;
            color: var(--orange);
            margin-top: 4px;
        }
        .summary-order {
            font-size: 32px;
            font-weight: 900;
            color: var(--brown);
        }
        .step {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            margin-bottom: 22px;
        }
        .step:last-child {
            margin-bottom: 0;
        }
        .step-icon {
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #f4eadf;
            color: #8c8175;
            font-size: 16px;
            font-weight: 800;
        }
        .step.done .step-icon {
            background: var(--green);
            color: white;
        }
        .step.active .step-icon {
            background: var(--orange);
            color: white;
        }
        .step-title {
            padding-top: 2px;
            font-size: 17px;
            line-height: 1.4;
            font-weight: 800;
            color: #1f2937;
        }
        .step-detail {
            margin-top: 4px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
        }

        /* FOOTER */
        .footer {
            margin-top: 25px;
            padding: 0 0 10px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }
        .footer-mark {
            color: var(--green);
            font-weight: 900;
        }
        .hidden {
            display: none !important;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .topbar {
                min-height: 85px;
                padding: 15px 18px;
            }
            .brand-icon {
                width: 48px;
                height: 48px;
                font-size: 25px;
            }
            .brand-name {
                font-size: 21px;
            }
            .brand-subtitle {
                font-size: 11px;
            }
            .secure-label {
                font-size: 12px;
            }
            .container {
                padding: 25px 18px;
            }
            h1 {
                font-size: 30px;
            }
            .description {
                font-size: 16px;
            }
            .processing-card {
                min-height: 280px;
                margin: 22px auto;
            }
            .steps-card {
                padding: 20px;
            }
            .summary-amount {
                font-size: 27px;
            }
            .summary-order {
                font-size: 25px;
            }
            .step-title {
                font-size: 15px;
            }
            .step-detail {
                font-size: 12px;
            }
        }
       /* HEADER ORANGE HOTMEAL */
.kiosk-header {
    background: #F15A24 !important;
    color: #FFFFFF !important;
    border-bottom: 1px solid #D94816;
}

.kiosk-header .brand,
.kiosk-header .brand b,
.kiosk-header .brand small,
.kiosk-header .header-contact,
.kiosk-header .header-contact a,
.kiosk-header .header-info,
.kiosk-header .wifi,
.kiosk-header .date {
    color: #FFFFFF !important;
}

/* Ikon Call Center putih */
.kiosk-header .header-contact .header-icon {
    filter: brightness(0) invert(1) !important;
}

/* Ikon Wi-Fi putih */
.kiosk-header .wifi .header-icon {
    filter: brightness(0) invert(1) !important;
}

/* FOOTER */
footer.footer {
    display: block;
    margin-top: 25px;
    padding: 0 0 10px;
    background: transparent !important;
    color: #74665D !important;
    font-size: 13px;
    line-height: 1.6;
    text-align: center;
}

.footer-mark {
    color: #17865B;
    font-weight: 900;
}
    </style>
</head>

<body>

    {{-- HEADER HOTMEAL --}}
<header class="kiosk-header">

    <div>
        <div class="brand">
            <img
                src="{{ asset('images/logo 2.jpg') }}"
                alt="Logo HotMeal"
                class="logo"
            >

            <div>
                <b>HotMeal</b>
                <small>FAST & FRESH KIOSK</small>
            </div>
        </div>

        <div class="header-contact">
            <img
                src="{{ asset('images/icons/icon-call-center.svg') }}"
                alt="Call Center"
                class="header-icon"
            >

            <a href="tel:0778123456"
               style="color:inherit;text-decoration:none">
                Call Center
            </a>
        </div>
    </div>

    <div class="header-info">

        <div class="wifi">
            <img
                src="{{ asset('images/icons/icon-wifi.svg') }}"
                alt="Wi-Fi"
                class="header-icon"
            >

            <span>Wi-Fi Terhubung</span>
        </div>

        <div class="date" id="date"></div>
        <div id="time"></div>

    </div>

</header>

    <main class="container">

        <div>
            <div id="badgeContainer" class="warning">
                ⚠ JANGAN TUTUP LAYAR
            </div>

            <h1 id="pageTitle">
                Memproses pembayaran
            </h1>

            <p class="description" id="pageDescription">
                Harap tunggu sebentar. Kami sedang memverifikasi pembayaran sebesar
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>.
            </p>
        </div>

        <!-- KARTU ANIMASI -->
        <section class="processing-card" id="cardContainer">
            <div class="loader" id="loaderAnimation"></div>

            <div class="processing-message" id="processingMessage">
                <i class="fas fa-wifi"></i>
                Menghubungi penyedia pembayaran...
            </div>
        </section>

        <!-- KARTU TAHAPAN -->
        <section class="steps-card">

            <div id="successSummaryHeader" class="summary-top-box hidden">
                <div>
                    <div class="summary-label">TOTAL DIBAYAR</div>

                    <div class="summary-amount">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </div>
                </div>

                <div style="text-align: right;">
                    <div class="summary-label">NOMOR PESANAN</div>

                    <div class="summary-order">
                        {{ $orderNumber }}
                    </div>
                </div>
            </div>

            <div class="step done" id="step1">
                <div class="step-icon">
                    <i class="fas fa-check"></i>
                </div>

                <div>
                    <div class="step-title">
                        Detail transaksi diterima
                    </div>

                    <div class="step-detail" id="step1Detail">
                        Pesanan {{ $orderNumber }} • Rp {{ number_format($total, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="step active" id="step2">
                <div class="step-icon">
                    <i class="fas fa-sync-alt fa-spin" id="step2SpinnerIcon"></i>
                </div>

                <div>
                    <div class="step-title" id="step2Title">
                        Verifikasi pembayaran
                    </div>

                    <div class="step-detail" id="step2Detail">
                        Biasanya selesai dalam beberapa detik.
                    </div>
                </div>
            </div>

        </section>

        <footer class="footer">
            <span class="footer-mark">●</span>
            TAREMPA GO • SMART KIOSK<br>
            Antarmuka simulasi pembayaran terenkripsi
        </footer>

    </main>

    <script src="{{ asset('js/kiosk-viewport.js') }}"></script>

    <script>
    function updateClock() {
        const dateElement = document.getElementById('date');
        const timeElement = document.getElementById('time');

        if (!dateElement || !timeElement) return;

        const now = new Date();

        dateElement.textContent = now.toLocaleDateString('id-ID', {
            timeZone: 'Asia/Jakarta',
            weekday: 'short',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });

        timeElement.textContent = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit'
        }) + ' WIB';
    }

    updateClock();
    setInterval(updateClock, 60000);
</script>

    <!-- TRANSISI 10 DETIK KE HALAMAN SUKSES -->
    <script>
        
const paymentStatusUrl = @json(route('payment.status'));

let paymentPolling = null;
let paymentVerified = false;
let redirectTimer = null;

// Periksa status pembayaran melalui Payment API.
async function checkPaymentStatus() {
    if (paymentVerified) return;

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
                result.message || 'Gagal memeriksa pembayaran.'
            );
        }

        // Mendukung respons API yang dibungkus data.
        const payment = result.data?.data ?? result.data;

        if (!payment || !payment.status) {
            throw new Error('Status pembayaran tidak tersedia.');
        }

        const status = String(payment.status).toLowerCase();

        // PEMBAYARAN BERHASIL
        if (status === 'paid') {
            paymentVerified = true;
            clearInterval(paymentPolling);

            showPaymentSuccess(payment);
            return;
        }

        // PEMBAYARAN KEDALUWARSA / DIBATALKAN / GAGAL
        if (['expired', 'cancelled', 'failed'].includes(status)) {
            paymentVerified = true;
            clearInterval(paymentPolling);

            showPaymentFailure(status);
            return;
        }

        // PEMBAYARAN MASIH MENUNGGU
        document.getElementById('processingMessage').textContent =
            'Menunggu konfirmasi pembayaran...';

        document.getElementById('step2Detail').textContent =
            'Pembayaran belum terkonfirmasi. Mohon tunggu.';

    } catch (error) {
        console.error('Pemeriksaan pembayaran:', error);

        document.getElementById('processingMessage').textContent =
            'Menghubungkan kembali ke penyedia pembayaran...';

        document.getElementById('step2Detail').textContent =
            'Sedang mencoba memeriksa status pembayaran kembali.';
    }
}


// Tampilkan halaman sukses setelah API mengonfirmasi pembayaran.
function showPaymentSuccess(payment) {
    const badge = document.getElementById('badgeContainer');

    badge.className = 'success-badge-top';
    badge.innerHTML =
        '<i class="fas fa-check-circle"></i> TRANSAKSI BERHASIL';

    document.getElementById('pageTitle').textContent =
        'Pembayaran berhasil!';

    document.getElementById('pageDescription').textContent =
        'Terima kasih. Pesanan Anda sudah diteruskan ke mesin untuk disiapkan.';

    // Ganti loading dengan ilustrasi centang.
    document.getElementById('cardContainer').innerHTML = `
        <div class="success-animation">
            <svg viewBox="0 0 140 140"
                 class="success-illustration"
                 xmlns="http://www.w3.org/2000/svg">

                <circle cx="70" cy="70" r="70" fill="#DDF5EA"/>

                <path class="success-check"
                      d="M45 73 L61 89 L94 55"
                      fill="none"
                      stroke="#29231F"
                      stroke-width="2.2"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <path class="success-circle-line"
                      d="M75 37 A34 34 0 1 0 104 71"
                      fill="none"
                      stroke="#29231F"
                      stroke-width="2"
                      stroke-linecap="round"/>

                <path d="M33 42 L37 38"
                      stroke="#F4511E"
                      stroke-width="5"
                      stroke-linecap="round"/>

                <path d="M99 36 L103 29"
                      stroke="#FFBD35"
                      stroke-width="6"
                      stroke-linecap="round"/>

                <path d="M39 96 L42 102"
                      stroke="#15966D"
                      stroke-width="5"
                      stroke-linecap="round"/>
            </svg>
        </div>
    `;

    // Tampilkan ringkasan pembayaran.
    document.getElementById('successSummaryHeader')
        .classList.remove('hidden');

    // Tampilkan nomor antrean dari Payment API.
    const queueNumber = payment.queue_number || '-';

    document.querySelector('.summary-order').textContent =
        queueNumber;

    // Ubah tahapan pembayaran.
    const step2 = document.getElementById('step2');

    step2.classList.remove('active');
    step2.classList.add('done');

    step2.querySelector('.step-icon').innerHTML =
        '<i class="fas fa-check"></i>';

    document.getElementById('step2Title').textContent =
        'Pembayaran diterima';

    document.getElementById('step2Detail').textContent =
        'QRIS • ' + new Date().toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit'
        }) + ' WIB';

    // Lanjut ke halaman status pesanan.
    redirectTimer = window.setTimeout(function () {
        window.location.href = @json(
            route('orders.status', [
                'id' => $product['id'],
                'quantity' => $quantity
            ])
        );
    }, 5000);
}


// Tampilkan kondisi pembayaran gagal.
function showPaymentFailure(status) {
    const messages = {
        expired: 'Waktu pembayaran telah berakhir.',
        cancelled: 'Transaksi pembayaran dibatalkan.',
        failed: 'Pembayaran gagal diproses.'
    };

    document.getElementById('badgeContainer').textContent =
        'PEMBAYARAN TIDAK BERHASIL';

    document.getElementById('pageTitle').textContent =
        'Pembayaran belum berhasil';

    document.getElementById('pageDescription').textContent =
        messages[status] || 'Terjadi masalah pada pembayaran.';

    document.getElementById('loaderAnimation').style.display = 'none';

    document.getElementById('processingMessage').textContent =
        messages[status];

    document.getElementById('step2').classList.remove('active');

    document.getElementById('step2Title').textContent =
        'Pembayaran tidak berhasil';

    document.getElementById('step2Detail').textContent =
        messages[status];
}


// Mulai pemeriksaan saat halaman selesai dimuat.
window.addEventListener('DOMContentLoaded', function () {
    checkPaymentStatus();

    paymentPolling = window.setInterval(
        checkPaymentStatus,
        3000
    );
});
    </script>
</body>
</html>