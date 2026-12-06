<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Editor - BNN Kota Banjarmasin')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Anti-flicker Tema Warna Dashboard Editor -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('admin_theme_color') || 'default';
                document.documentElement.setAttribute('data-admin-theme', savedTheme);
            } catch (e) {}
        })();
    </script>

    <!-- Styles & Scripts Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">

    <!-- Top Navbar / Header Editor -->
    <header class="admin-topbar">
        <div class="admin-topbar-left">
            <a href="{{ route('editor.dashboard') }}" class="admin-topbar-brand">
                <img 
                    id="bnn-logo"
                    src="{{ asset('images/assets/public/logo/logo-bnn-kota-new.avif') }}" 
                    alt="Logo BNN"
                    width="230px"
                    height="auto"
                    class="me-2 logo-transition"
                >
            </a>
        </div>

        <div class="admin-topbar-right">
            @include('layouts.partials.staff-topbar-profile', [
                'avatarIcon' => 'images/assets/public/icon/icon-manager.png',
                'fallbackName' => 'editor-bnnk',
            ])
        </div>
    </header>

    <!-- Notifikasi mengambang: mengikuti sistem alert tanggapan berita -->
    @if(session('success') || session('error') || $errors->any())
        <div class="notif-flash-layer" id="notifFlashLayer">
            <div class="notif-flash-stack">
                @if(session('success'))
                    <div class="notif-flash notif-sukses" role="status">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="notif-flash notif-gagal" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any() && !session('error'))
                    <div class="notif-flash notif-gagal" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Editor Content Layout: Sidebar + Main Area -->
    <div class="admin-layout">
        @include('layouts.partials.staff-sidebar')

        <!-- Main Workspace -->
        <main class="admin-main {{ request()->routeIs('editor.beranda.*') ? 'admin-main-beranda' : '' }}">
            @yield('content')
        </main>
    </div>

    @include('partials.datetime-picker-modals')

    @yield('scripts')
</body>
</html>
