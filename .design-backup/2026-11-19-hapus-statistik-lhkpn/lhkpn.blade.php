@extends('layouts.admin')

@section('title', 'Statistik LHKPN - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

    @if(session('success'))
        <div class="admin-alert admin-alert-success mb-3">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="admin-alert-close">&times;</button>
        </div>
    @endif

    <div class="admin-header-controls">
        <form action="{{ route('admin.statistik.lhkpn') }}" method="GET" id="filter-lhkpn-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">

            <div class="admin-controls-top-row">
                <h1 class="admin-page-heading">Statistik LHKPN</h1>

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
                        <select name="kategori" id="kategori-select" class="admin-select">
                            <option value="Semua Kategori" {{ $selectedKategori === 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ in_array($selectedKategori, [$cat->slug, $cat->name], true) ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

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
                    <span class="author-page-count">{{ $reports->total() }} Laporan</span>

                    <a href="{{ $reports->onFirstPage() ? 'javascript:void(0)' : $reports->url(1) }}" class="author-page-btn {{ $reports->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $reports->previousPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ $reports->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>

                    <span class="author-page-indicator">
                        <input type="text" value="{{ $reports->currentPage() }}" class="author-page-num" readonly>
                        <span class="author-page-total">dari {{ max(1, $reports->lastPage()) }}</span>
                    </span>

                    <a href="{{ $reports->nextPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ !$reports->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $reports->hasMorePages() ? $reports->url($reports->lastPage()) : 'javascript:void(0)' }}" class="author-page-btn {{ !$reports->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card LHKPN --}}
    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <table class="admin-data-table table-statistik-lhkpn" id="adminDataTable">
                    <thead>
                        <tr>
                            <th class="col-stat-judul">Judul Laporan LHKPN</th>
                            <th class="col-stat-author">Diunggah Oleh</th>
                            <th class="col-stat-views">Jumlah Pembaca</th>
                            <th class="col-stat-date">
                                <div class="th-sort-wrapper" id="sortDateWrapper" title="Urutkan berdasarkan Tanggal">
                                    <span class="th-sort-label">Dibuat sejak</span>
                                    <div class="sort-arrows-group">
                                        <button type="button"
                                                class="sort-arrow-btn sort-arrow-up {{ $sortOrder === 'asc' ? 'active' : '' }}"
                                                data-sort-by="created_at"
                                                data-sort-order="asc">&#9650;</button>
                                        <button type="button"
                                                class="sort-arrow-btn sort-arrow-down {{ $sortOrder === 'desc' ? 'active' : '' }}"
                                                data-sort-by="created_at"
                                                data-sort-order="desc">&#9660;</button>
                                    </div>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @forelse($reports as $report)
                            <tr data-timestamp="{{ $report->raw_timestamp ?? 0 }}">
                                <td class="cell-stat-judul">
                                    <div class="author-title-block">
                                        <div class="author-title-row">
                                            <a href="{{ url('/lhkpn-report/' . $report->slug) }}" class="article-title-link">
                                                {{ $report->title }}
                                            </a>
                                        </div>
                                        <div class="author-row-actions">
                                            <a href="{{ url('/lhkpn-report/' . $report->slug) }}?lihat=1">Lihat</a>
                                            <span class="author-row-action-sep">|</span>
                                            <button type="button"
                                                    class="btn-delete-lhkpn action-danger"
                                                    data-lhkpn-id="{{ $report->id }}"
                                                    data-lhkpn-title="{{ $report->title }}">Hapus Laporan</button>
                                        </div>
                                    </div>
                                </td>
                                <td class="cell-stat-author">{{ $report->user->name ?? 'Tidak diketahui' }}</td>
                                <td class="cell-stat-views">{{ $report->views_count }}</td>
                                <td class="cell-stat-date">{{ $report->formatted_created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="author-empty-cell">
                                    <i class="fa-regular fa-file-lines"></i>
                                    <span>Tidak ada data statistik LHKPN yang cocok dengan kriteria pencarian / filter.</span>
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

<!-- MODAL HAPUS LHKPN -->
<div id="modalHapusLhkpn" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Laporan LHKPN
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalHapusLhkpn">&times;</button>
        </div>

        <form id="formHapusLhkpn" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus laporan LHKPN berikut?</p>
                <p class="fw-bold text-dark fs-6 mb-0" id="hapus_lhkpn_title">-</p>
                <p class="text-muted small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusLhkpn">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

@endsection
