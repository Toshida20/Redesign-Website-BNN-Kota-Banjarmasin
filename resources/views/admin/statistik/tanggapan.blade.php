@extends('layouts.admin')

@php
    $isLaporanMode = $isLaporan ?? false;
    $labelJenis = $isLaporanMode ? 'Laporan' : 'Berita';
    $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
    $filterAction = $isSuperAdmin
        ? ($isLaporanMode
            ? route('admin.statistik.laporan.tanggapan', $article->id)
            : route('admin.statistik.berita.tanggapan', $article->id))
        : ($isLaporanMode
            ? route('author.birokrasi.tanggapan', $article->id)
            : route('author.articles.tanggapan', $article->id));
    $backUrl = $isSuperAdmin
        ? ($isLaporanMode
            ? route('admin.statistik.berita', ['jenis' => 'laporan'])
            : route('admin.statistik.berita'))
        : ($isLaporanMode
            ? route('author.birokrasi.index')
            : route('author.dashboard'));
    $featuredImg = $isLaporanMode
        ? \App\Http\Controllers\ReformasiBirokrasiController::gambarUtama($article)
        : \App\Http\Controllers\BeritaController::gambarUtama($article);
@endphp

@section('title', 'Tanggapan ' . $labelJenis . ' - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

    <div class="admin-header-controls">
        <form action="{{ $filterAction }}" method="GET" id="filter-tanggapan-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">

            <div class="admin-controls-top-row">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ $backUrl }}" class="admin-back-circle-btn" title="Kembali ke Unggahan">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                    </a>
                    <h1 class="admin-page-heading mb-0">Tanggapan {{ $labelJenis }}</h1>
                </div>
            </div>

            <div class="tanggapan-title-search-row">
                <div class="admin-article-title-row">
                    <img src="{{ $featuredImg }}" alt="{{ $article->title }}" class="tanggapan-title-thumb">
                    <h2 class="tanggapan-article-title">{{ strtoupper($article->title) }}</h2>
                </div>

                <div class="admin-search-wrapper">
                    <input type="text" 
                           name="search" 
                           id="search-input"
                           value="{{ $searchTerm }}" 
                           placeholder="Ketik yang ingin anda cari" 
                           class="admin-search-input">
                    <button type="submit" class="admin-search-btn">
                        <span>Cari</span>
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </div>

            <div class="admin-controls-bottom-row">
                <div class="admin-filters-group">
                    <div class="admin-select-wrapper">
                        <select name="bulan" id="bulan-select" class="admin-select">
                            <option value="0" {{ $selectedBulan === 0 ? 'selected' : '' }}>Semua Bulan</option>
                            @foreach($bulanList as $num => $namaBulan)
                                <option value="{{ $num }}" {{ $selectedBulan === $num ? 'selected' : '' }}>{{ $namaBulan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-select-wrapper">
                        <select name="tahun" id="tahun-select" class="admin-select">
                            @for($y = 2024; $y <= 2027; $y++)
                                <option value="{{ $y }}" {{ $selectedTahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <button type="submit" class="admin-filter-btn">
                        Saring
                    </button>
                </div>

                {{-- Paginasi standar author --}}
                <div class="author-pagination-wrapper">
                    <span class="author-page-count">{{ $comments->total() }} Tanggapan</span>

                    <a href="{{ $comments->onFirstPage() ? 'javascript:void(0)' : $comments->url(1) }}" class="author-page-btn {{ $comments->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $comments->previousPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ $comments->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>

                    <span class="author-page-indicator">
                        <input type="text" value="{{ $comments->currentPage() }}" class="author-page-num" readonly>
                        <span class="author-page-total">dari {{ max(1, $comments->lastPage()) }}</span>
                    </span>

                    <a href="{{ $comments->nextPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ !$comments->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $comments->hasMorePages() ? $comments->url($comments->lastPage()) : 'javascript:void(0)' }}" class="author-page-btn {{ !$comments->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card Tanggapan --}}
    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <table class="admin-data-table" id="adminDataTable">
                    <thead>
                        <tr>
                            <th style="width: 30%;">Alamat Email</th>
                            <th style="width: 48%;">Pesan Tanggapan</th>
                            <th style="width: 22%;">
                                <div class="th-sort-wrapper" id="thSortWrapper" title="Klik untuk mengurutkan (Terlama / Terbaru)">
                                    <span class="th-sort-label">Dibuat sejak</span>
                                    <div class="sort-arrows-group">
                                        <button type="button"
                                                class="sort-arrow-btn sort-arrow-up {{ $sortOrder === 'asc' ? 'active' : '' }}"
                                                data-sort-order="asc"
                                                title="Saring dari yang terlama">&#9650;</button>
                                        <button type="button"
                                                class="sort-arrow-btn sort-arrow-down {{ $sortOrder === 'desc' ? 'active' : '' }}"
                                                data-sort-order="desc"
                                                title="Saring dari yang terbaru">&#9660;</button>
                                    </div>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @forelse($comments as $comment)
                            <tr data-timestamp="{{ $comment->raw_timestamp ?? 0 }}">
                                <td>
                                    <div class="author-title-block">
                                        <span class="admin-cell-title">{{ $comment->user->email ?? 'Tidak diketahui' }}</span>
                                        @if($isSuperAdmin)
                                            <div class="author-row-actions">
                                                <button type="button"
                                                        class="btn-delete-tanggapan action-danger"
                                                        data-comment-id="{{ $comment->id }}"
                                                        data-comment-email="{{ $comment->user->email ?? 'Pengguna' }}"
                                                        data-delete-url="{{ $isLaporanMode ? route('admin.statistik.laporan.tanggapan.destroy', $comment) : route('admin.statistik.tanggapan.destroy', $comment) }}">Hapus Tanggapan</button>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $comment->body }}</td>
                                <td>{{ $comment->formatted_created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="author-empty-cell">
                                    <i class="fa-regular fa-comments"></i>
                                    <span>Belum ada tanggapan untuk {{ strtolower($labelJenis) }} ini.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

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

@if($isSuperAdmin)
<!-- MODAL HAPUS TANGGAPAN -->
<div id="modalHapusTanggapan" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Tanggapan
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalHapusTanggapan">&times;</button>
        </div>

        <form id="formHapusTanggapan" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus tanggapan ini?</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusTanggapan">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya</button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection
