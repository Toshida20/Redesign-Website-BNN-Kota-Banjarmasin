<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Staff - BNN Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="masuk-body">

    <div class="profile-bg-wrapper">
        <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="profile-bg-img">
        <div class="profile-bg-overlay"></div>
    </div>

    <div class="top-nav-bar">
        <a href="{{ url('/') }}" class="back-round-btn" title="Kembali ke Beranda">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="brand-header-right">
            <img 
                id="bnn-logo"
                src="{{ asset('images/assets/public/logo/logo-bnn-kota-new.avif') }}" 
                alt="Logo BNN"
                width="230px"
                height="auto"
                class="me-2 logo-transition"
            >
        </div>
    </div>

    <div class="masuk-container">
        <div class="login-card masuk-card auth-card {{ $errors->any() ? 'has-error' : '' }}" id="loginCard">

            <div class="masuk-logo-wrap">
                <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="card-logo masuk-logo-img">
            </div>

            <form action="{{ route('masuk.submit') }}" method="POST" autocomplete="off" id="masukLoginForm">
                @csrf

                <label class="field-label">Nama Pengguna atau Alamat Email</label>
                <div class="input-wrap {{ $errors->has('login') ? 'input-error' : '' }}">
                    <span class="icon">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="login" value="{{ old('login') }}" placeholder="Masukkan Nama Pengguna/Email anda" {{ !$errors->any() ? 'autofocus' : '' }}>
                </div>

                <label class="field-label">Password</label>
                <div class="input-wrap {{ $errors->has('password') ? 'input-error' : '' }}">
                    <span class="icon">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="passwordInput" placeholder="Masukkan password anda">
                    <button type="button" class="eye-btn" id="togglePasswordBtn" title="Tampilkan/Sembunyikan Sandi" tabindex="-1">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>

                <div id="alert-container">
                    @if(session('status'))
                        <div class="alert-success alert-visible" id="success-alert">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert-error alert-visible do-shake" id="server-alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-error alert-visible do-shake" id="server-alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingatkan Saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="link">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-masuk">Masuk</button>

                <div class="register-link" style="margin-top: 18px;">
                    <a href="{{ url('/') }}">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
