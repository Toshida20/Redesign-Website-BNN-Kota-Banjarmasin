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

@if ($errors->any())
    <div class="notif-flash-layer">
        <div class="notif-flash-stack">
            <div class="notif-flash notif-gagal" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first('struktur') }}</span>
            </div>
        </div>
    </div>
@endif

<div class="admin-page-container">
    <div class="admin-table-card menu-builder">
        <form action="{{ route('editor.menu.update') }}" method="POST" id="menuBuilderForm">
            @csrf
            <input type="hidden" name="struktur" id="menuStruktur">

            <div class="menu-builder-row">
                {{-- KOLOM KIRI: tujuh menu navbar beranda, tiap menu satu kotak tujuan --}}
                <div class="admin-table-layout-wrapper menu-builder-utama">
                    <div class="admin-table-scroll-viewport menu-builder-viewport" id="menuBuilderUtama">
                        <p class="menu-navbar-petunjuk">
                            Seret pil dari sidebar kanan ke kotak di bawah nama menu. Pil di dalam
                            kotak bisa disusun ulang dan dipindah antar menu; pil bertanda grup
                            menampung anaknya di kotak kecil di bawah pil itu. Pil yang
                            dikembalikan ke sidebar tidak muncul di navbar beranda.
                        </p>

                        @foreach ($menus as $menu)
                            <div class="beranda-section-block">
                                <div class="beranda-section-header">
                                    <h1 class="beranda-section-title">{{ $menu['label'] }}</h1>
                                    <span class="menu-builder-url">
                                        {{ $menu['url'] ? '/' . ltrim($menu['url'], '/') : 'hanya membuka dropdown' }}
                                    </span>
                                </div>

                                <div class="menu-drop-box" data-menu="{{ $menu['kunci'] }}" data-kosong="Belum ada item di menu ini — seret pil ke kotak ini.">
                                    @foreach ($isi[$menu['kunci']] as $cabang)
                                        @include('editor.menu.item', [
                                            'item' => $cabang['item'],
                                            'anak' => $cabang['anak'],
                                        ])
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="admin-table-scrollpad menu-builder-scrollpad">
                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                        <div class="scrollpad-track">
                            <div class="scrollpad-thumb"></div>
                        </div>
                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                    </div>
                </div>

                {{-- KOLOM KANAN: kategori dan tautan yang belum dipakai di navbar --}}
                <aside class="menu-builder-sidebar">
                    <div class="menu-builder-sidebar-judul">
                        <h2>Menu yang tersedia</h2>
                        <span class="menu-builder-jumlah" id="menuPoolJumlah">{{ count($pool) }}</span>
                    </div>

                    <div class="admin-table-layout-wrapper menu-builder-sidebar-isi">
                        <div class="admin-table-scroll-viewport menu-builder-viewport" id="menuPoolViewport">
                            <div class="menu-drop-box menu-drop-box--pool" data-menu="pool" data-kosong="Semua item sudah dipakai di navbar.">
                                @foreach ($pool as $item)
                                    @include('editor.menu.item', ['item' => $item, 'anak' => []])
                                @endforeach
                            </div>
                        </div>

                        <div class="admin-table-scrollpad menu-builder-scrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track">
                                <div class="scrollpad-thumb"></div>
                            </div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                        </div>
                    </div>
                </aside>
            </div>

            <div class="menu-builder-footer">
                <button type="submit" class="admin-modal-btn btn-primary-green">Simpan Pengaturan Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection
