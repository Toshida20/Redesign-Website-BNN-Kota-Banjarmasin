<div class="navigation-tab">
<nav class="navbar navbar-dark" style="background-color: #174b83;">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img 
                id="bnn-logo"
                src="{{ asset('images/assets/public/logo/logo-bnn-kota-new.avif') }}" 
                alt="Logo BNN"
                width="288px"
                height="auto"
                class="me-2 logo-transition"
            >
        </a>
        
        <div class="d-flex align-items-center gap-3">
            <a href="https://bnn.go.id/" class="nav-link text-white menu-nav"><span>BNN Pusat</span></a>
            <a href="https://jdih.bnn.go.id/" class="nav-link text-white menu-nav"><span>Peraturan (JDIH)</span></a>
            <a href="#" class="nav-link text-white menu-nav"><span>Government Public Relations (GPR)</span></a>
        </div>
    </div>
</nav>

<nav class="navbar navbar-light navbar-second">
    <div class="container-fluid">
        <div class="navbar-right">
            <div class="menu-nav-2-container">
            {{-- Ketujuh menu dibaca dari config/navbar.php; hanya label, halaman tujuan, dan
                 pola URL aktifnya yang tetap di file, isi dropdown-nya diatur editor lewat
                 Pengaturan Menu dan tersimpan di tabel navbar_items. --}}
            @foreach (config('navbar.menus') as $menu)
                @include('layouts.main.navigation-bar.menu', [
                    'menu' => $menu,
                    'isi' => \App\Models\NavbarItem::pohon($menu['kunci']),
                ])
            @endforeach

            </div>
        </div>
        
        <div class="login-user">
            @guest
                <a href="{{ url('/login') }}" class="glow-button" title="Masuk ke Akun">
                    <span class="button-inner">
                        <span class="button-content">
                            <img class="login-icon" src="{{ asset('images/assets/public/icon/icon-login-avatar.png') }}" alt="">
                            <span>Masuk</span>
                        </span>
                    </span>
                </a>
            @endguest

            @auth
                {{-- Wadah profil yang ditampilkan saat user sudah login --}}
                <div class="profile-dropdown-container">
                    <div class="login-user-header" id="profileDropdownBtn">
                        <div class="login-arrow">
                            <i class="fa-solid fa-chevron-down" id="profileDropdownIcon"></i>
                        </div>
                        <div class="login-text">
                            <small>Login Sebagai</small>
                            <strong title="{{ Auth::user()->name ?? 'Tamu' }}">{{ Auth::user()->name ?? 'Tamu' }}</strong>
                        </div>
                        <div class="user-icon">
                            <img src="{{ Auth::user()->getAvatarUrl() }}" class="rounded-circle" width="45" height="45" alt="Avatar">
                        </div>
                    </div>

                    {{-- Dropdown Menu --}}
                    <div class="profile-dropdown-menu" id="profileDropdownMenu">
                        <a href="{{ route('user.profile') }}" class="dropdown-item">
                            <i class="fa-regular fa-circle-user"></i> Kelola Profil
                        </a>
                        @if(Auth::check() && Auth::user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard Super Admin
                        </a>
                        @endif
                        @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('author.dashboard') }}" class="dropdown-item">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard Admin
                        </a>
                        @endif
                        <a href="#" class="dropdown-item logout-item" onclick="confirmLogout(event)">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar
                        </a>
                    </div>
                </div>

                {{-- Hidden Form for Logout --}}
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                {{-- Modal Konfirmasi Logout --}}
                <div id="logoutModal" class="custom-modal-overlay">
                    <div class="admin-modal-card admin-modal-card-sm">
                        <div class="admin-modal-header border-0 pb-0">
                            <h3 class="admin-modal-title text-danger">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i> Konfirmasi Keluar
                            </h3>
                            <button type="button" class="admin-modal-close-btn" onclick="closeLogoutModal()" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="admin-modal-body py-3">
                            <p class="text-secondary mb-0">Apakah anda yakin ingin keluar dari akun ini?</p>
                        </div>
                        <div class="admin-modal-footer">
                            <button type="button" onclick="closeLogoutModal()" class="admin-modal-btn btn-secondary">Tidak</button>
                            <button type="button" onclick="document.getElementById('logout-form').submit();" class="admin-modal-btn btn-primary-red">Ya</button>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
        </div>    
    </nav>
</div>

