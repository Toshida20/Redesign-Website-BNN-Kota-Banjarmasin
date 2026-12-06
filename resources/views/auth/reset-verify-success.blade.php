<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verifikasi Berhasil - BNN Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="split auth-split-viewport mode-register" id="resetSplitContainer" data-change-url="{{ route('password.change') }}">

        <a href="{{ route('password.change') }}" class="back-btn back-btn-dark" id="resetBackBtn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="split__left split-hero-panel split-hero-left">
            <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="hero-bg-img">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="hero-logo">
            <div class="hero-bottom">
                <h1>KOTA BANJARMASIN</h1>
                <p>Badan Narkotika Nasional Republik Indonesia</p>
                <div class="hero-line-login"></div>
            </div>
        </div>

        <div class="split__left split-hero-panel split-hero-right">
            <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="hero-bg-img">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="hero-logo">
            <div class="hero-bottom">
                <h1>KOTA BANJARMASIN</h1>
                <p>Badan Narkotika Nasional Republik Indonesia</p>
                <div class="hero-line-login"></div>
            </div>
        </div>

        <div class="split-slider-layer layer-3"></div>
        <div class="split-slider-layer layer-2"></div>
        <div class="split-slider-layer layer-1">
            <div class="split-card-stage">

                <div class="verify-card verify-success-card auth-card" id="resetSuccessCard">
                    <div class="success-icon-wrapper">
                        <div class="success-icon-circle">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    </div>

                    <h2 class="verify-success-title">Verifikasi Berhasil</h2>
                    <p style="font-size: 13px; color: #555555; margin-bottom: 24px; text-align: center; line-height: 1.5;">
                        Kode cocok. Anda akan otomatis diarahkan ke halaman ubah kata sandi...
                    </p>

                    <a href="{{ route('password.change') }}" class="btn-masuk btn-verify btn-kembali" id="btnToChange">Ubah Kata Sandi</a>
                </div>

                <div class="login-card auth-card" id="resetChangeCard" style="display: none;">
                    <div class="login-header-text">
                        <h2 class="welcome-title">Perbarui Kata Sandi<br>Akun Anda</h2>
                        <p style="font-size: 13px; color: #666; margin-top: 5px;">Silakan buat kata sandi baru untuk akun Anda.</p>
                    </div>

                    @include('auth.partials.reset-password-form')
                </div>

            </div>
        </div>
    </div>

    <script>
        (function () {
            var container = document.getElementById('resetSplitContainer');
            var successCard = document.getElementById('resetSuccessCard');
            var changeCard = document.getElementById('resetChangeCard');
            var btnToChange = document.getElementById('btnToChange');
            var transitioning = false;

            function slideToChange() {
                if (transitioning) return;
                transitioning = true;

                container.classList.remove('mode-register');
                container.classList.add('animating-to-login');

                setTimeout(function () {
                    successCard.classList.add('morph-out');

                    setTimeout(function () {
                        successCard.style.display = 'none';
                        successCard.classList.remove('morph-out');
                        changeCard.style.display = 'block';
                        changeCard.classList.add('morph-in');
                        setTimeout(function () {
                            changeCard.classList.remove('morph-in');
                        }, 220);
                    }, 180);
                }, 360);

                setTimeout(function () {
                    container.classList.remove('animating-to-login');
                    container.classList.add('mode-login');
                    window.history.pushState({ mode: 'change' }, '', container.getAttribute('data-change-url'));
                    document.title = 'Kata Sandi Baru - BNN Kota Banjarmasin';
                    transitioning = false;
                }, 1050);
            }

            if (btnToChange) {
                btnToChange.addEventListener('click', function (e) {
                    e.preventDefault();
                    slideToChange();
                });
            }

            setTimeout(function () {
                slideToChange();
            }, 3000);
        })();
    </script>
</body>

</html>