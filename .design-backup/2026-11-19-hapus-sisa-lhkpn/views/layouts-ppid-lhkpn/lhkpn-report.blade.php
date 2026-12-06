@extends('layouts.master')

@section('title', $report->title . ' - Laporan LHKPN BNN Kota Banjarmasin')

@section('content')
@php
    $reportTags = !empty($report->tags)
        ? array_filter(array_map('trim', explode(',', $report->tags)))
        : ['Pengadaan Barang dan Jasa', 'Tahap Pemilihan'];

    $gambarLaporan = $report->thumbnail
        ? asset(ltrim($report->thumbnail, '/'))
        : asset('images/bnn-featured-thumbnail.jpg');

    // Ikuti sistem pratinjau berita: navbar utama disembunyikan dan bar staf
    // "Kembali" tampil untuk petugas saat membuka lewat "Lihat" (?lihat=1) atau
    // tombol Pratinjau pada form. Bawaannya sama persis dengan detail berita.
    $lihatPetugas = auth()->check() && auth()->user()->isStaff()
        && (request()->boolean('lihat') || ($pratinjau ?? false));
@endphp

{{-- Bar staf + drawer Catatan Pos: meniru persis sistem berita. Bar "Kembali"
     tampil untuk petugas, dan tombol "Komentar" membuka drawer revisi. --}}
@if($lihatPetugas)
    @include('layouts.ppid.lhkpn.partials.catatan-lhkpn')
@endif

<div class="container {{ $lihatPetugas ? 'mt-0' : 'mt-5' }} mb-5" style="padding-top: {{ $lihatPetugas ? '0' : '110px' }};">
    
    <div class="text-center mt-5 mb-4">
        <div class="article-tags">
            @foreach($reportTags as $tag)
                <span class="article-tag">{{ $tag }}</span>
            @endforeach
        </div>

        <h2 class="article-title px-md-4">{{ $report->title }}</h2>
        <div class="article-meta">
            <span class="meta-author">Oleh {{ $penulis }}</span>
            <span class="meta-separator">|</span>
            <span class="meta-date">{{ $tanggal }}</span>
        </div>
    </div>

    <div class="row">
        <!-- Main Content: Article and Table -->
        <div class="col-lg-8 mb-4 text-center">
            
            <img src="{{ $gambarLaporan }}" alt="{{ \App\Support\AltText::dari($report->title) }}" class="article-main-img mb-3">
            
            <div class="article-share mb-5">
                <div class="hashtags mb-2">#BNN #StopNarkoba #CegahNarkoba</div>
                <div class="media-social">
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="twitter">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="https://www.whatsapp.com/" target="_blank" rel="noopener noreferrer" aria-label="Whatsapp" class="whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="https://www.telegram.com/" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="telegram">
                        <i class="fa-brands fa-telegram"></i>
                    </a>
                </div>
            </div>

            {{-- Isi Laporan dari TinyMCE --}}
            @if(!empty($report->content))
                <div class="article-body text-start mb-4">
                    {!! \App\Support\KontenAman::saring(\App\Support\BacaJuga::render($report->content)) !!}
                </div>
            @endif

            {{-- Legacy Sections (Data Seeded / Basis Data Lama) --}}
            @if(isset($sections) && count($sections) > 0)
                @foreach($sections as $section)
                <div class="text-start table-header-title d-flex">
                    <div class="me-2">{{ $section->section_number }}.</div>
                    <div>{{ $section->title }}</div>
                </div>

                @if($section->type === 'accordion_image')
                    {{-- Satu tombol per tahun; panelnya menyimpan gambar ilustrasi statistik. --}}
                    <div class="lhkpn-accordion text-start mb-4">
                        @foreach($section->items as $item)
                            @php $panelId = 'lhkpnPanel-' . $section->id . '-' . $item->id; @endphp
                            <div class="lhkpn-accordion-item">
                                <button type="button" class="lhkpn-accordion-toggle"
                                        aria-expanded="false" aria-controls="{{ $panelId }}">
                                    <span class="lhkpn-accordion-icon"><i class="fa-solid fa-plus"></i></span>
                                    <span class="lhkpn-accordion-tahun">{{ $item->tahun_label }}</span>
                                </button>
                                <div class="lhkpn-accordion-panel" id="{{ $panelId }}">
                                    <img src="{{ $item->image_url }}"
                                         alt="Ilustrasi statistik {{ $item->tahun_label }}"
                                         class="lhkpn-accordion-img"
                                         loading="lazy">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="table-responsive text-start mb-4">
                        <table class="custom-report-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px;">NO</th>
                                    <th class="text-center">TAHUN</th>
                                    <th class="text-center" style="width: 100px;">LINK</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($section->items as $index => $item)
                                    <tr>
                                        <td class="text-center fw-medium">{{ $index + 1 }}.</td>
                                        <td class="text-center">{{ $item->tahun_label }}</td>
                                        <td class="text-center">
                                            @if($item->link_url)
                                                <a href="{{ $item->link_url }}" class="text-primary text-decoration-none">Lihat</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @endforeach
            @endif
            
        </div>
        
        @include('layouts.ppid.lhkpn.sidebar-laporan')
    </div>
</div>

    {{-- Perilaku buka/tutup akordeon cukup dipasok oleh handler di resources/js/app.js:
         satu listener dokumen untuk semua poster, baik warisan basis data maupun sisipan editor. --}}
@endsection