
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>HotMeal - Fast & Fresh Kiosk</title>

    <link rel="stylesheet" href="{{ asset('css/kiosk-10inch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/recommendation.css') }}">
</head>

<body>

    {{-- KATALOG --}}
    @include('partials.catalog')

    {{-- TANGGAL DAN WAKTU --}}
    <script>
       
function updateClock() {
    const now = new Date();

    const dateText = now.toLocaleDateString('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'short',
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });

    const timeText = now.toLocaleTimeString('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit'
    }) + ' WIB';

    document.querySelectorAll('.kiosk-header .date')
        .forEach(element => {
            element.textContent = dateText;
        });

    document.querySelectorAll('.kiosk-header .header-time')
        .forEach(element => {
            element.textContent = timeText;
        });
}

updateClock();
setInterval(updateClock, 60000);
    </script>

    <script src="{{ asset('js/recommendation.js') }}"></script>

    <script src="{{ asset('js/kiosk-viewport.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Waktu tanpa gerakan sebelum kembali standby
    const NO_MOTION_DELAY = 5000;

    let noMotionStart = null;

    async function checkPIRStatus() {
        try {
            const response = await fetch('/pir-status', {
                cache: 'no-store'
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();

            if (data.gerakan === true) {
                // Ada gerakan, reset hitungan
                noMotionStart = null;
                return;
            }

            // Tidak ada gerakan
            if (noMotionStart === null) {
                noMotionStart = Date.now();
                return;
            }

            // Sudah tidak ada gerakan selama 5 detik
            if (Date.now() - noMotionStart >= NO_MOTION_DELAY) {
                console.log('Tidak ada gerakan. Kembali ke standby.');

                window.location.href = "{{ route('standby') }}";
            }

        } catch (error) {
            console.error('Gagal membaca status PIR:', error);
        }
    }

    // Periksa status PIR setiap 500 ms
    setInterval(checkPIRStatus, 500);

});
</script>

</body>
</html>
