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
            <a href="{{ url('/') }}" class="menu-nav-2 {{ request()->is('/') ? 'active' : '' }}">
                <span>BERANDA</span>
            </a>

            <div class="nav-item-dropdown">
                <a href="{{ url('/informasi-profil') }}" class="menu-nav-2 {{ request()->is('organisasi', 'informasi-profil', 'visi-dan-misi', 'tugas-dan-fungsi', 'struktur', 'alamat-kantor-bnnp-bnnk', 'kepala-bnn-k-dari-masa-ke-masa') ? 'active' : '' }}">
                    <span>ORGANISASI</span>
                </a>
                <div class="dropdown-content">
                    <a href="{{ url('/informasi-profil') }}">Informasi Profil</a>
                    <a href="{{ url('/struktur') }}">Struktur Organisasi</a>
                    <a href="{{ url('/kepala-bnn-k-dari-masa-ke-masa') }}">Kepala BNNK dari Masa Ke Masa</a>
                        <div class="nav-item-dropdown-2">
                            <a href="#" style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Satuan Kerja</span>
                                <img id="icon-dropdown" src="{{ asset('images/assets/public/button/right-arrow-white.png') }}" width="10" height="10">
                            </a>
                        <div class="dropdown-content-2">
                            <a href="{{ url('/satuan-kerja/kasubbag-umum') }}">Kepala Sub Bagian Umum</a>
                            <a href="{{ url('/satuan-kerja/katim-bidang-pencegahan-dan-pemberdayaan-masyarakat') }}">Katim Bidang Pencegahan dan Pemberdayaan Masyarakat</a>
                            <a href="{{ url('/satuan-kerja/katim-bidang-rehabilitasi') }}">Katim Bidang Rehabilitasi</a>
                            <a href="{{ url('/satuan-kerja/katim-bidang-pemberantasan') }}">Katim Bidang Pemberantasan</a>
                            <a href="{{ url('/satuan-kerja/alamat-kantor-bnnp-bnnk') }}">BNN Provinsi, Kabupaten/Kota dan Balai Rehabilitasi</a>
                        </div>
                    </div>
                </div>
            </div>

            @php
                // Artikel & Siaran Pers ditayangkan lewat mesin berita, tetapi secara menu masuk PUBLIKASI.
                $halamanPublikasi = request()->is('artikel', 'artikel/*', 'siaran-pers', 'siaran-pers/*');

                // Flyout navbar dibaca dari database: penulis yang menambah kategorinya, editor yang
                // mengatur mana yang tampil dan urutannya lewat Pengaturan Menu.
                $kategoriNavbar = \App\Http\Controllers\BeritaController::kategoriNavbar();
                $submenuNavbar = \App\Http\Controllers\ReformasiBirokrasiController::submenuNavbar();
            @endphp

            <div class="nav-item-dropdown">
                <a href="{{ route('berita.satker.utama') }}" class="menu-nav-2 {{ request()->is('berita*') ? 'active' : '' }}">
                    <span>BERITA</span>
                </a>
                <div class="dropdown-content">
                    <div class="nav-item-dropdown-2">
                        <a href="{{ url('/satker') }}">
                            <span>Berita Satker</span>
                            <img id="icon-dropdown" src="{{ asset('images/assets/public/button/right-arrow-white.png') }}" width="10" height="10">
                        </a>
                        <div class="dropdown-content-2">
                            @foreach ($kategoriNavbar as $kategori)
                                <a href="{{ \App\Http\Controllers\BeritaController::categoryUrl($kategori->slug) }}">{{ $kategori->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    <a href="{{ route('berita.satker.foto') }}">Foto</a>
                    <a href="{{ route('berita.satker.video') }}">Video</a>
                </div>
            </div>

            <div class="nav-item-dropdown">
                <a href="#" class="menu-nav-2 {{ $halamanPublikasi ? 'active' : '' }}">
                    <span>PUBLIKASI</span>
                </a>
                <div class="dropdown-content">
                    <a href="{{ route('berita.satker.artikel') }}">Artikel</a>
                    <a href="{{ route('berita.satker.siaran-pers') }}">Siaran Pers</a>
                </div>
            </div>

            <a href="{{ url('kontak') }}" class="menu-nav-2 {{ request()->is('kontak') ? 'active' : '' }}">
                <span>KONTAK</span>
            </a>

            <div class="nav-item-dropdown">
                <a href="#" class="menu-nav-2 {{ request()->is('layanan') ? 'active' : '' }}">
                    <span>LAYANAN</span>
                </a>
                <div class="dropdown-content">
                    <a href="https://boss.bnn.go.id/">BNN One Stop Service (BOSS)</a>
                    <a href="https://www.lapor.go.id/">Toko Stop Narkoba</a>
                    <a href="https://perpustakaan.bnn.go.id/id">Perpustakaan Digital</a>
                </div>
            </div>

            <div class="nav-item-dropdown">
                <a href="{{ url('/ppid') }}" class="menu-nav-2 {{ request()->is('ppid', 'reformasi-birokrasi*') ? 'active' : '' }}">
                    <span>INFORMASI</span>
                </a>
                <div class="dropdown-content">
                    <a href="{{ url('/ppid') }}">Informasi Publik (PPID)</a>
                    <div class="nav-item-dropdown-2">
                        <a href="{{ url('/reformasi-birokrasi') }}">
                            <span>Reformasi Birokrasi</span>
                            <img id="icon-dropdown" src="{{ asset('images/assets/public/button/right-arrow-white.png') }}" width="10" height="10">
                        </a>
                        <div class="dropdown-content-2">
                            @foreach ($submenuNavbar as $submenu)
                                <a href="{{ url(\App\Http\Controllers\ReformasiBirokrasiController::BASE . '/' . $submenu->slug) }}">{{ $submenu->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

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
                        <a href="{{ route('user.history') }}" class="dropdown-item">
                            <i class="fa-regular fa-clock"></i> Riwayat Aktivitas
                        </a>
                        @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard Admin
                        </a>
                        @endif
                        @if(Auth::check() && Auth::user()->isEditor())
                        <a href="{{ route('editor.dashboard') }}" class="dropdown-item">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard Editor
                        </a>
                        @endif
                        @if(Auth::check() && Auth::user()->isAuthor())
                        <a href="{{ route('author.dashboard') }}" class="dropdown-item">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard Author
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

