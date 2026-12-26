<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }} - HotMeal</title>

    <link rel="stylesheet" href="{{ asset('css/kiosk-10inch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/error.css') }}">
</head>

<body>
<div class="kiosk-stage">

    <main class="kiosk-screen error-screen">

        <!-- HEADER -->
        <header class="error-header">

            <div class="error-brand">
                <img src="{{ asset('images/logo 2.jpg') }}" alt="HotMeal">

                <div class="error-brand-text">
                    <h2>HotMeal</h2>
                    <p>FAST & FRESH KIOSK</p>
                </div>
            </div>

            <div class="header-status">
                <span class="status-dot"></span>
                SYSTEM NOTICE
            </div>

        </header>


        <!-- KONTEN ERROR -->
        <section class="error-content">

            <!-- ILUSTRASI -->
            <div class="error-illustration">

                <!-- LINGKARAN DEKORASI -->
                <div class="illustration-circle circle-one"></div>
                <div class="illustration-circle circle-two"></div>
                <div class="illustration-circle circle-three"></div>


                <!-- IKON DEKORASI SESUAI JENIS ERROR -->

                @if ($icon === 'package-x')

                    <!-- MENU SEDANG HABIS -->
                    <div class="illustration-decoration decoration-one">
                        <i data-lucide="utensils"></i>
                    </div>

                    <div class="illustration-decoration decoration-two">
                        <i data-lucide="sandwich"></i>
                    </div>

                    <div class="illustration-decoration decoration-three">
                        <i data-lucide="package"></i>
                    </div>

                @elseif ($icon === 'circle-alert')

                    <!-- PESANAN GAGAL -->
                    <div class="illustration-decoration decoration-one">
                        <i data-lucide="receipt-text"></i>
                    </div>

                    <div class="illustration-decoration decoration-two">
                        <i data-lucide="refresh-cw"></i>
                    </div>

                    <div class="illustration-decoration decoration-three">
                        <i data-lucide="clipboard-list"></i>
                    </div>

                @else

                    <!-- DEKORASI DEFAULT -->
                    <div class="illustration-decoration decoration-one">
                        <i data-lucide="info"></i>
                    </div>

                    <div class="illustration-decoration decoration-two">
                        <i data-lucide="help-circle"></i>
                    </div>

                    <div class="illustration-decoration decoration-three">
                        <i data-lucide="bell"></i>
                    </div>

                @endif


                <!-- ILUSTRASI UTAMA -->
                <div class="illustration-main">

                    <div class="illustration-icon">
                        <i data-lucide="{{ $icon }}"></i>
                    </div>

                    <div class="illustration-alert">
                        <i data-lucide="alert-circle"></i>
                    </div>

                </div>


                <!-- GARIS DAN CAPTION -->
                <div class="illustration-ground"></div>

                <div class="illustration-caption">
                    HOTMEAL SYSTEM NOTIFICATION
                </div>

            </div>


            <!-- PANEL INFORMASI ERROR -->
            <div class="error-message-card">

                <div class="error-label">
                    <span></span>
                    INFORMASI SISTEM
                </div>

                <h1>{{ $title }}</h1>

                <p>{{ $message }}</p>

                <div class="error-divider"></div>

                <div class="error-help">
                    <i data-lucide="info"></i>

                    <span>
                        Jika masalah masih terjadi, silakan hubungi
                        petugas HotMeal.
                    </span>
                </div>

                <a href="{{ $buttonUrl }}" class="error-button">
                    <span>{{ $buttonText }}</span>
                    <i data-lucide="arrow-right"></i>
                </a>

                <div class="error-footer-note">
                    TERIMA KASIH ATAS PENGERTIAN ANDA
                </div>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="error-footer">

            <span>HOTMEAL</span>
            <span class="footer-separator">•</span>
            <span>FAST & FRESH KIOSK</span>

        </footer>

    </main>

</div>


<!-- LUCIDE ICON -->
<script src="https://unpkg.com/lucide@latest"></script>

<script>
    if (window.lucide) {
        lucide.createIcons();
    }

    // RESPONSIVE SCALING KIOSK 10.1 INCH
    function scaleErrorKiosk() {

        const screen = document.querySelector('.error-screen');

        if (!screen) return;

        const scaleX = window.innerWidth / 720;
        const scaleY = window.innerHeight / 1520;

        const scale = Math.min(scaleX, scaleY);

        screen.style.transform =
            `translate(-50%, -50%) scale(${scale})`;
    }

    window.addEventListener('resize', scaleErrorKiosk);

    scaleErrorKiosk();
</script>

</body>
</html>