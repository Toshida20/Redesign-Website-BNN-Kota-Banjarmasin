        <!-- Sidebar Navigation (Gabungan Menu Author di Atas + Menu Editor di Bawah) -->
        <aside class="admin-sidebar">
            <nav class="admin-sidebar-nav">
                <!-- Group Menu Atas -->
                <div class="admin-nav-group">
                    <a href="{{ url('/') }}" class="admin-nav-link">
                        <img src="{{ asset('images/assets/public/icon/icon-home.png') }}" alt="Beranda" class="admin-nav-icon-img">
                        <span>Kembali ke Beranda</span>
                    </a>

                    <!-- MENU AUTHOR (Di Atas) -->
                    <!-- Postingan Berita (Dropdown) -->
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

                    <!-- Postingan Laporan (Dropdown) -->
                    <div class="admin-nav-item-has-submenu {{ request()->routeIs('author.birokrasi.*') ? 'open active' : '' }}">
                        <a href="javascript:void(0)" class="admin-nav-link admin-nav-parent {{ request()->routeIs('author.birokrasi.*') ? 'active' : '' }}" id="btnTogglePostinganBirokrasi">
                            <img src="{{ asset('images/assets/public/icon/icon-postingan-LHKPN.png') }}" alt="Postingan Laporan" class="admin-nav-icon-img">
                            <span>Postingan Laporan</span>
                        </a>
                        <div class="admin-nav-submenu" id="submenuPostinganBirokrasi" style="{{ request()->routeIs('author.birokrasi.*') ? 'display: flex;' : 'display: none;' }}">
                            <a href="{{ route('author.birokrasi.index') }}" class="admin-submenu-link {{ request()->routeIs('author.birokrasi.index') || request()->routeIs('author.birokrasi.edit') ? 'active' : '' }}">
                                Semua Postingan
                            </a>
                            <a href="{{ route('author.birokrasi.create') }}" class="admin-submenu-link {{ request()->routeIs('author.birokrasi.create') ? 'active' : '' }}">
                                Tambahkan Postingan
                            </a>
                        </div>
                    </div>

                    <!-- Postingan PPID -->
                    <a href="{{ route('author.ppid.index') }}" class="admin-nav-link {{ request()->routeIs('author.ppid.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-postingan-ppid.png') }}" alt="Postingan PPID" class="admin-nav-icon-img">
                        <span>Postingan PPID</span>
                    </a>

                    <!-- MENU EDITOR (Di Bawah Menu Author) -->
                    <a href="{{ route('editor.beranda.index') }}" class="admin-nav-link {{ request()->routeIs('editor.beranda.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-equalizer.png') }}" alt="Pengaturan Beranda" class="admin-nav-icon-img">
                        <span>Pengaturan Beranda</span>
                    </a>

                    <a href="{{ route('editor.konten-menu.index') }}" class="admin-nav-link {{ request()->routeIs('editor.konten-menu.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-preferences.png') }}" alt="Pengaturan Menu" class="admin-nav-icon-img">
                        <span>Pengaturan Menu</span>
                    </a>

                    <a href="{{ route('editor.menu.index') }}" class="admin-nav-link {{ request()->routeIs('editor.menu.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon_pengaturan_navigasi.png') }}" alt="Pengaturan Navigasi" class="admin-nav-icon-img">
                        <span>Pengaturan Navigasi</span>
                    </a>

                    <a href="{{ route('editor.pengaturan.theme') }}" class="admin-nav-link {{ request()->routeIs('editor.dashboard') || request()->routeIs('editor.pengaturan.*') ? 'active' : '' }}">
                        <img src="{{ asset('images/assets/public/icon/icon-settings-gear.png') }}" alt="Pengaturan" class="admin-nav-icon-img">
                        <span>Pengaturan</span>
                    </a>
                </div>
            </nav>
        </aside>
