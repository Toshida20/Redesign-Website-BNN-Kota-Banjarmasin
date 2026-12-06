<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title id="authPageTitle">Verifikasi Berhasil - BNN Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="split auth-split-viewport mode-register" id="authSplitContainer">

        <a href="{{ url('/') }}" class="back-btn back-btn-dark" id="authBackBtn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="split__left split-hero-panel split-hero-left" id="splitHeroLeft">
            <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="hero-bg-img">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="hero-logo">
            <div class="hero-bottom">
                <h1>KOTA BANJARMASIN</h1>
                <p>Badan Narkotika Nasional Republik Indonesia</p>
                <div class="hero-line-login"></div>
            </div>
        </div>

        <div class="split__left split-hero-panel split-hero-right" id="splitHeroRight">
            <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="hero-bg-img">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="hero-logo">
            <div class="hero-bottom">
                <h1>KOTA BANJARMASIN</h1>
                <p>Badan Narkotika Nasional Republik Indonesia</p>
                <div class="hero-line-login"></div>
            </div>
        </div>

        <!-- LAYER 3 (Paling Belakang) -->
        <div class="split-slider-layer layer-3" id="splitLayer3"></div>

        <!-- LAYER 2 (Layer ke-2) -->
        <div class="split-slider-layer layer-2" id="splitLayer2"></div>

        <!-- LAYER 1 (Paling Depan) -->
        <div class="split-slider-layer layer-1" id="splitLayer1">
            <div class="split-card-stage">

                <!-- CARD VERIFIKASI BERHASIL -->
                <div class="verify-card verify-success-card auth-card" id="verifySuccessCard">
                    <div class="success-icon-wrapper">
                        <div class="success-icon-circle">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    </div>

                    <h2 class="verify-success-title">Verifikasi Berhasil</h2>

                    <a href="{{ route('verify.complete') }}" class="btn-masuk btn-verify btn-kembali" id="btnToLogin">Kembali</a>
                </div>

                <!-- CARD LOGIN (Tampil setelah transisi ke /login) -->
                <div class="login-card auth-card" id="loginCard" style="display: none;">
                    <div class="login-header-text">
                        <p class="greeting"><strong>Halo,</strong> <span class="text-blue">Selamat Datang</span></p>
                        <h2 class="welcome-title">Silahkan Masuk ke<br>Akun Anda</h2>
                    </div>

                    <form method="POST" autocomplete="off" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        <label class="field-label">Alamat Email</label>
                        <div class="input-wrap">
                            <span class="icon">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" name="email" autocomplete="off" placeholder="Masukkan Email anda">
                        </div>

                        <label class="field-label">Password</label>
                        <div class="input-wrap">
                            <span class="icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" id="password" name="password" autocomplete="old-password" placeholder="Masukkan password anda">
                            <button type="button" class="eye-btn" id="togglePassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <div id="alert-container">
                            <div class="alert-success alert-visible" id="success-alert">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Registrasi berhasil! Silakan login.</span>
                            </div>
                        </div>

                        <div class="remember-row">
                            <label><input type="checkbox" name="remember">Ingatkan Saya</label>
                            <a href="{{ route('password.request') }}" class="link">Lupa Password?</a>
                        </div>

                        <button type="submit" class="btn-masuk">Masuk</button>

                        <div class="register-link">
                            <a href="{{ route('register') }}" id="btnToRegister">Belum Memiliki Akun?</a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
