<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Password Berhasil Direset - BNN Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="split">
        <div class="split__left">
            <a href="{{ route('login') }}" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="hero-bg-img">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="hero-logo">
            <div class="hero-bottom">
                <h1>KOTA BANJARMASIN</h1>
                <p>Badan Narkotika Nasional Republik Indonesia</p>
                <div class="hero-line-login"></div>
            </div>
        </div>

        <div class="split__right">
            <div class="verify-card verify-success-card">
                <div class="success-icon-wrapper">
                    <div class="success-icon-circle">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                <h2 class="verify-success-title" style="margin-bottom: 8px;">Password Sudah Berhasil Direset</h2>
                <p style="font-size: 13px; color: #555555; margin-bottom: 24px; text-align: center; line-height: 1.5;">
                    Kata sandi baru Anda telah aktif. Anda akan otomatis diarahkan ke halaman login...
                </p>

                <a href="{{ route('login') }}" class="btn-masuk btn-verify btn-kembali" style="width: 170px;">Masuk Sekarang</a>
            </div>
        </div>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "{{ route('login') }}";
        }, 3000);
    </script>
</body>

</html>
