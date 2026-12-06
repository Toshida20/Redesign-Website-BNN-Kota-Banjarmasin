<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Author - BNN Kota Banjarmasin')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Anti-flicker Tema Warna Dashboard Author -->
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
<body class="admin-body @yield('body_class', '')">

    <!-- Top Navbar / Header Author -->
    <header class="admin-topbar">
        <div class="admin-topbar-left">
            <a href="{{ route('author.dashboard') }}" class="admin-topbar-brand">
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
            <div class="admin-profile-badge">
                <div class="admin-profile-avatar">
                    <img src="{{ asset('images/assets/public/icon/icon-login-avatar.png') }}" alt="Author BNNK" class="admin-profile-img">
                </div>
                <div class="admin-profile-text">
                    <span class="admin-greeting">Selamat datang kembali,</span>
                    <span class="admin-username">{{ Auth::user()->name ?? 'Author BNNK' }}</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Author Content Layout: Sidebar + Main Area -->
    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar">
            <nav class="admin-sidebar-nav">
                <!-- Group Menu Atas -->
                <div class="admin-nav-group">
                    <a href="{{ url('/') }}" class="admin-nav-link">
                        <img src="{{ asset('images/assets/public/icon/icon-home.png') }}" alt="Beranda" class="admin-nav-icon-img">
                        <span>Kembali ke Beranda</span>
                    </a>

                    <!-- Postingan Berita (Dropdown, mengikuti sistem sidebar admin) -->
                    <div class="admin-nav-item-has-submenu {{ request()->routeIs('author.dashboard') || request()->routeIs('author.articles.*') ? 'open active' : '' }}">
                        <a href="javascript:void(0)" class="admin-nav-link admin-nav-parent {{ request()->routeIs('author.dashboard') || request()->routeIs('author.articles.*') ? 'active' : '' }}" id="btnTogglePostinganBerita">
                            <img src="{{ asset('images/assets/public/icon/icon-postingan-berita.png') }}" alt="Postingan Berita" class="admin-nav-icon-img">
                            <span>Postingan Berita</span>
                        </a>
                        <div class="admin-nav-submenu" id="submenuPostinganBerita" style="{{ request()->routeIs('author.dashboard') || request()->routeIs('author.articles.*') ? 'display: flex;' : 'display: none;' }}">
                            <a href="{{ route('author.dashboard') }}" class="admin-submenu-link {{ request()->routeIs('author.dashboard') || request()->routeIs('author.articles.edit') ? 'active' : '' }}">
                                Semua Postingan
                            </a>
                            <a href="{{ route('author.articles.create') }}" class="admin-submenu-link {{ request()->routeIs('author.articles.create') ? 'active' : '' }}">
                                Tambahkan Postingan
                            </a>
                        </div>
                    </div>

                    <!-- Postingan LHKPN (Dropdown, mengikuti sistem sidebar admin) -->
                    <div class="admin-nav-item-has-submenu {{ request()->routeIs('author.lhkpn.*') ? 'open active' : '' }}">
                        <a href="javascript:void(0)" class="admin-nav-link admin-nav-parent {{ request()->routeIs('author.lhkpn.*') ? 'active' : '' }}" id="btnTogglePostinganLhkpn">
                            <img src="{{ asset('images/assets/public/icon/icon-postingan-LHKPN.png') }}" alt="Postingan LHKPN" class="admin-nav-icon-img">
                            <span>Postingan LHKPN</span>
                        </a>
                        <div class="admin-nav-submenu" id="submenuPostinganLhkpn" style="{{ request()->routeIs('author.lhkpn.*') ? 'display: flex;' : 'display: none;' }}">
                            <a href="{{ route('author.lhkpn.index') }}" class="admin-submenu-link {{ request()->routeIs('author.lhkpn.index') || request()->routeIs('author.lhkpn.edit') ? 'active' : '' }}">
                                Semua Postingan
                            </a>
                            <a href="{{ route('author.lhkpn.create') }}" class="admin-submenu-link {{ request()->routeIs('author.lhkpn.create') ? 'active' : '' }}">
                                Tambahkan Postingan
                            </a>
                        </div>
                    </div>

                    <!-- Postingan PPID (Dropdown, mengikuti sistem sidebar admin) -->
                    <div class="admin-nav-item-has-submenu {{ request()->routeIs('author.ppid.*') ? 'open active' : '' }}">
                        <a href="javascript:void(0)" class="admin-nav-link admin-nav-parent {{ request()->routeIs('author.ppid.*') ? 'active' : '' }}" id="btnTogglePostinganPpid">
                            <img src="{{ asset('images/assets/public/icon/icon-postingan-ppid.png') }}" alt="Postingan PPID" class="admin-nav-icon-img">
                            <span>Postingan PPID</span>
                        </a>
                        <div class="admin-nav-submenu" id="submenuPostinganPpid" style="{{ request()->routeIs('author.ppid.*') ? 'display: flex;' : 'display: none;' }}">
                            <a href="{{ route('author.ppid.index') }}" class="admin-submenu-link {{ request()->routeIs('author.ppid.index') || request()->routeIs('author.ppid.edit') ? 'active' : '' }}">
                                Semua Postingan
                            </a>
                            <a href="{{ route('author.ppid.create') }}" class="admin-submenu-link {{ request()->routeIs('author.ppid.create') ? 'active' : '' }}">
                                Tambahkan Postingan
                            </a>
                        </div>
                    </div>

                    <!-- Pengaturan Warna -->
                    <a href="{{ route('author.pengaturan.theme') }}" class="admin-nav-link {{ request()->routeIs('author.pengaturan.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-settings-gear.png') }}" alt="Pengaturan" class="admin-nav-icon-img">
                        <span>Pengaturan</span>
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
