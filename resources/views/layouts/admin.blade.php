<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin - BNN Kota Banjarmasin')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Styles & Scripts Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">

    <!-- Top Navbar / Header -->
    <header class="admin-topbar">
        <div class="admin-topbar-left">
            <a href="{{ route('admin.dashboard') }}" class="admin-topbar-brand">
                <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" class="admin-topbar-logo">
                <div class="admin-topbar-title">
                    <span class="admin-instansi-name">Badan Narkotika Nasional</span>
                    <span class="admin-instansi-sub">Kota Banjarmasin</span>
                </div>
            </a>
        </div>

        <div class="admin-topbar-right">
            <div class="admin-profile-badge">
                <div class="admin-profile-avatar">
                    <img src="{{ asset('images/assets/public/icon/icon-manager.png') }}" alt="Admin BNNK" class="admin-profile-img">
                </div>
                <div class="admin-profile-text">
                    <span class="admin-greeting">Selamat datang kembali,</span>
                    <span class="admin-username">{{ Auth::user()->name ?? 'Admin BNNK' }}</span>
                </div>
            </div>
        </div>
    </header>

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

                    <div class="admin-nav-dropdown-item {{ request()->routeIs('admin.statistik.*') ? 'open' : '' }}">
                        <a href="{{ route('admin.statistik.berita') }}" class="admin-nav-link admin-nav-parent {{ request()->routeIs('admin.statistik.*') ? 'active' : '' }}" id="btnToggleStatistik">
                            <img src="{{ asset('images/assets/public/icon/icon-statistic.png') }}" alt="" class="admin-nav-icon-img">
                            <span>Lihat Statistik Unggahan</span>
                        </a>
                        <div class="admin-nav-submenu" id="submenuStatistik" style="{{ request()->routeIs('admin.statistik.*') ? 'display: flex;' : 'display: none;' }}">
                            <a href="{{ route('admin.statistik.berita') }}" class="admin-submenu-link {{ request()->routeIs('admin.statistik.berita') ? 'active' : '' }}">
                                <span>Berita Satuan Kerja</span>
                            </a>
                            <a href="{{ route('admin.statistik.lhkpn') }}" class="admin-submenu-link {{ request()->routeIs('admin.statistik.lhkpn') ? 'active' : '' }}">
                                <span>LHKPN</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('admin.dashboard') }}#pengaturan" class="admin-nav-link">
                        <img src="{{ asset('images/assets/public/icon/icon-settings-gear.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Pengaturan</span>
                    </a>

                    <a href="{{ route('admin.dashboard') }}#kontak" class="admin-nav-link">
                        <img src="{{ asset('images/assets/public/icon/icon-mail.png') }}" alt="" class="admin-nav-icon-img">
                        <span>Layanan Kontak</span>
                    </a>
                </div>

                <!-- Group Menu Bawah: Keluar Akun -->
                <div class="admin-nav-footer">
                    <form action="{{ route('masuk.logout') }}" method="POST" id="logout-backoffice-form">
                        @csrf
                        <button type="submit" class="admin-logout-btn">
                            <i class="fa-solid fa-arrow-right-from-bracket admin-logout-icon"></i>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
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
