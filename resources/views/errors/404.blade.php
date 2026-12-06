<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=LINE+Seed+JP:wght@400;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="error-404-body">

    <div class="error-wrapper">
        <div class="error-glow"></div>
        <div class="error-watermark">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN">
        </div>

        <div class="error-content">
            <div class="error-code">404</div>
            <h1 class="error-title">Page Not Found</h1>
            <p class="error-description">
                {{ (isset($exception) && $exception->getMessage()) ? $exception->getMessage() : 'Halaman yang Anda tuju tidak ditemukan. Silakan kembali ke beranda untuk melanjutkan penelusuran.' }}
            </p>
            <a href="{{ url('/') }}" class="error-btn">
                Kembali ke Beranda
            </a>
        </div>

    </div>

</body>

</html>
