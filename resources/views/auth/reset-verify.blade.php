<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Kata Sandi - BNN Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script>
        if (sessionStorage.getItem('is_internal_nav') === 'true') {
            document.documentElement.classList.add('internal-nav');
        }
    </script>
</head>

<body>
    <div class="page-transition initial-cover">
        <div class="transition-layer layer-1"></div>
        <div class="transition-layer layer-2"></div>
        <div class="transition-layer layer-3"></div>
    </div>

    <div class="split">

        <div class="split__right register-side-left">
            <a href="{{ route('password.request') }}" class="back-btn back-btn-dark">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="verify-card">
                <h2 class="verify-title">Verifikasi Reset<br>Kata Sandi</h2>

                <p class="verify-text-info">Kode reset telah dikirim ke alamat email</p>

                @php
                    $targetEmail = $email ?? '';
                    $parts = explode('@', $targetEmail);
                    $name = $parts[0];
                    $domain = $parts[1] ?? '';
                    $len = strlen($name);

                    if ($len <= 2) {
                        $obfuscatedName = substr($name, 0, 1) . '****';
                    } elseif ($len <= 4) {
                        $obfuscatedName = substr($name, 0, 1) . '****' . substr($name, -1);
                    } elseif ($len === 5) {
                        $obfuscatedName = substr($name, 0, 2) . '****' . substr($name, -1);
                    } else {
                        $visibleStart = substr($name, 0, 3);
                        $visibleEnd = substr($name, -2);
                        $obfuscatedName = $visibleStart . '****' . $visibleEnd;
                    }

                    $obfuscatedEmail = $obfuscatedName . ($domain ? '@' . $domain : '');
                @endphp
                <div class="obfuscated-email">{{ $obfuscatedEmail }}</div>

                <p class="verify-text-desc">Silakan masukkan kode OTP yang<br>dikirim ke email Anda untuk melanjutkan</p>

                <form method="POST" action="{{ route('password.verify.code') }}" id="verifyForm">
                    @csrf
                    <div class="code-inputs">
                        <input type="text" name="code[]" maxlength="1" class="code-box {{ $errors->has('code') ? 'code-box-error' : '' }}" autofocus autocomplete="off">
                        <input type="text" name="code[]" maxlength="1" class="code-box {{ $errors->has('code') ? 'code-box-error' : '' }}" autocomplete="off">
                        <input type="text" name="code[]" maxlength="1" class="code-box {{ $errors->has('code') ? 'code-box-error' : '' }}" autocomplete="off">
                        <input type="text" name="code[]" maxlength="1" class="code-box {{ $errors->has('code') ? 'code-box-error' : '' }}" autocomplete="off">
                        <input type="text" name="code[]" maxlength="1" class="code-box {{ $errors->has('code') ? 'code-box-error' : '' }}" autocomplete="off">
                    </div>

                    <div id="alert-container-verify">
                        @if ($errors->has('code'))
                            <div class="alert-error alert-visible do-shake" id="server-alert">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $errors->first('code') }}</span>
                            </div>
                        @endif

                        @if (session('resent'))
                            <div class="verify-resent-msg" id="server-resent">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ session('resent') }}</span>
                            </div>
                        @elseif (session('status'))
                            <div class="verify-resent-msg" id="server-resent">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="timer-container">
                        Kode berlaku selama <span id="countdown" data-expires-at="{{ $expiresAt ?? '' }}">01:59</span>
                    </div>

                    <button type="submit" class="btn-masuk btn-verify">Verifikasi Kode</button>

                    <div class="resend-link">
                        <span class="resend-text">Belum menerima kode?</span><br>
                        <a href="#" id="resendBtn" onclick="event.preventDefault(); document.getElementById('resendForm').submit();">Kirim ulang kode</a>
                    </div>
                </form>

                <form id="resendForm" method="POST" action="{{ route('password.resend') }}" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>

        <div class="split__left register-side-right">
            <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="hero-bg-img">
            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="hero-logo">
            <div class="hero-bottom">
                <h1>KOTA BANJARMASIN</h1>
                <p>Badan Narkotika Nasional Republik Indonesia</p>
                <div class="hero-line-login"></div>
            </div>
        </div>
    </div>

</body>
</html>