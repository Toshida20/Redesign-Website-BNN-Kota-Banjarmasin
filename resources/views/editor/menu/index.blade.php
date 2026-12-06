@extends('layouts.editor')

@section('title', 'Pengaturan Menu - Editor BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container menu-builder">
    <div class="beranda-section-header">
        <h1 class="beranda-section-title">Menu di navbar beranda</h1>
        <a href="{{ route('beranda') }}" target="_blank" class="beranda-preview-btn text-decoration-none" title="Lihat Pratinjau Navbar Beranda">Preview</a>
    </div>

    <form action="{{ route('editor.menu.update') }}" method="POST" id="menuBuilderForm" class="menu-builder-form">
        @csrf
        <input type="hidden" name="struktur" id="menuStruktur">

        <div class="menu-builder-row">
            {{-- KARTU KIRI: menu navbar beranda yang menampung isi, tiap menu satu kotak tujuan.
                 BERANDA tidak ada di sini karena ia hanya tautan kembali ke halaman utama. --}}
            <section class="admin-table-card menu-builder-card">
                <div class="menu-builder-card-judul">
                    <h1 class="menu-builder-card-nama">Tampilkan Menu</h1>
                    <span class="menu-builder-jumlah menu-builder-jumlah--tetap">{{ count($menus) }} menu</span>
                </div>

                <div class="admin-table-layout-wrapper">
                    <div class="admin-table-scroll-viewport" id="menuBuilderUtama">
                        <div class="menu-builder-isi">
                            @foreach ($menus as $menu)
                                <div class="menu-builder-block">
                                    <div class="menu-builder-block-header">
                                        <h2 class="menu-builder-menu-nama">{{ $menu['label'] }}</h2>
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
                    </div>

                    <div class="admin-table-scrollpad menu-builder-scrollpad">
                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                        <div class="scrollpad-track">
                            <div class="scrollpad-thumb"></div>
                        </div>
                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                    </div>
                </div>

                <div class="menu-builder-footer menu-builder-footer--inside">
                    <button type="submit" class="admin-modal-btn btn-primary-green">Simpan Pengaturan Menu</button>
                </div>
            </section>

            {{-- KARTU KANAN: kategori dan tautan yang belum dipakai di navbar --}}
            <aside class="admin-table-card menu-builder-card menu-builder-card--pool">
                <div class="menu-builder-card-judul">
                    <h1 class="menu-builder-card-nama">Menu yang tersedia</h1>
                    <span class="menu-builder-jumlah" id="menuPoolJumlah">{{ count($pool) }}</span>
                </div>

                <div class="admin-table-layout-wrapper">
                    <div class="admin-table-scroll-viewport" id="menuPoolViewport">
                        <div class="menu-builder-isi menu-builder-isi--pool">
                            <div class="menu-drop-box menu-drop-box--pool" data-menu="pool" data-kosong="Semua item sudah dipakai di navbar.">
                                @foreach ($pool as $item)
                                    @include('editor.menu.item', ['item' => $item, 'anak' => []])
                                @endforeach
                            </div>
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
    </form>
</div>
@endsection
