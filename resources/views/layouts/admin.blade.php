<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin - BNN Kota Banjarmasin')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Anti-flicker Tema Warna Dashboard Admin -->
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

    <!-- Top Navbar / Header -->
    <header class="admin-topbar">
        <div class="admin-topbar-left">
            <a href="{{ route('admin.dashboard') }}" class="admin-topbar-brand">
                <img 
                    id="bnn-logo"
                    src="{{ asset('images/assets/public/logo/logo-bnn-kota-new.avif') }}" 
                    alt="Badan Narkotika Nasional Kota Banjarmasin"
                    width="230px"
                    height="auto"
                    class="me-2 logo-transition"
                >
            </a>
        </div>

        <div class="admin-topbar-right">
            @include('layouts.partials.staff-topbar-profile', [
                'avatarIcon' => 'images/assets/public/icon/icon-manager.png',
                'fallbackName' => 'admin-bnnk',
            ])
        </div>
    </header>

    <!-- Notifikasi mengambang: konsisten dengan dashboard admin/author/editor -->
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

    <!-- Admin Content Layout: Sidebar + Main Area -->
    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar">
            <nav class="admin-sidebar-nav">
                <!-- Group Menu Atas -->
                <div class="admin-nav-group">
                    <a href="{{ url('/') }}" class="admin-nav-link">
                        <img src="{{ asset('images/assets/public/icon/icon-home.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Kembali ke Beranda</span>
                    </a>

                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-user-settings.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Kelola Akun Petugas</span>
                    </a>

                    <a href="{{ route('admin.statistik.berita') }}" class="admin-nav-link {{ request()->routeIs('admin.statistik.berita*', 'admin.statistik.laporan*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-statistic.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Lihat Unggahan</span>
                    </a>

                    <a href="{{ route('admin.statistik.perkembangan') }}" class="admin-nav-link {{ request()->routeIs('admin.statistik.perkembangan*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-perkembangan.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Lihat Statistik Perkembangan</span>
                    </a>

                    <a href="{{ route('admin.pengaturan.theme') }}" class="admin-nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-settings-gear.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Pengaturan</span>
                    </a>

                    <a href="{{ route('admin.layanan-kontak.index') }}" class="admin-nav-link {{ request()->routeIs('admin.layanan-kontak.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-mail.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Layanan Kontak</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Workspace -->
        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>
