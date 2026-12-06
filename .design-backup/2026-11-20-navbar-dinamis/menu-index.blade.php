@extends('layouts.editor')

@section('title', 'Pengaturan Menu - Editor BNN Kota Banjarmasin')

@section('content')
@if (session('success'))
    <div class="notif-flash-layer" id="notifFlashLayer">
        <div class="notif-flash-stack">
            <div class="notif-flash notif-sukses" role="status">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    </div>
@endif

<div class="admin-page-container">
    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <form action="{{ route('editor.menu.update') }}" method="POST" class="menu-navbar-form">
                    @csrf

                    {{-- SECTION 1: SUBMENU BERITA --}}
                    <div class="beranda-section-block">
                        <div class="beranda-section-header">
                            <h1 class="beranda-section-title">Dropdown BERITA</h1>
                        </div>

                        <p class="menu-navbar-petunjuk">
                            Kategori yang dicentang tampil di submenu "Berita Satker" pada navbar beranda.
                            Penulis menambah kategori sendiri lewat tanda + di form berita; kategori baru masuk
                            daftar ini dalam keadaan belum dicentang.
                        </p>

                        <div class="author-category-checklist">
                            @foreach ($kategoriBerita as $kategori)
                                <label class="author-checkbox-item" for="navbar-berita-{{ $kategori->id }}">
                                    <input
                                        type="checkbox"
                                        name="navbar_berita[]"
                                        value="{{ $kategori->id }}"
                                        id="navbar-berita-{{ $kategori->id }}"
                                        class="author-checkbox-input"
                                        @checked($kategori->tampil_navbar)
                                    >
                                    <span class="author-checkbox-box">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <span class="author-checkbox-text">{{ $kategori->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- SECTION 2: SUBMENU INFORMASI --}}
                    <div class="beranda-section-block">
                        <div class="beranda-section-header">
                            <h1 class="beranda-section-title">Dropdown INFORMASI &mdash; Reformasi Birokrasi</h1>
                        </div>

                        <p class="menu-navbar-petunjuk">
                            Kategori yang dicentang tampil di submenu "Reformasi Birokrasi" pada navbar beranda.
                            Setiap kategori yang dicentang otomatis punya halaman daftarnya sendiri di
                            /reformasi-birokrasi.
                        </p>

                        <div class="author-category-checklist">
                            @foreach ($submenuBirokrasi as $submenu)
                                <label class="author-checkbox-item" for="navbar-birokrasi-{{ $submenu->id }}">
                                    <input
                                        type="checkbox"
                                        name="navbar_birokrasi[]"
                                        value="{{ $submenu->id }}"
                                        id="navbar-birokrasi-{{ $submenu->id }}"
                                        class="author-checkbox-input"
                                        @checked($submenu->tampil_navbar)
                                    >
                                    <span class="author-checkbox-box">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <span class="author-checkbox-text">{{ $submenu->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="menu-navbar-aksi">
                        <button type="submit" class="admin-modal-btn btn-primary-green">Simpan Pengaturan Menu</button>
                    </div>
                </form>
            </div>

            {{-- Custom Vertical Scrollpad --}}
            <div class="admin-table-scrollpad" id="adminScrollpad">
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="scrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                <div class="scrollpad-track" id="scrollpadTrack">
                    <div class="scrollpad-thumb" id="scrollpadThumb"></div>
                </div>
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="scrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
            </div>
        </div>
    </div>
</div>
@endsection
