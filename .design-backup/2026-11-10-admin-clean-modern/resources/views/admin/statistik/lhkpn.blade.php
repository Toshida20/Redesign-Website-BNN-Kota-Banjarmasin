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

                {{-- Pagination Controls (Kanan Atas) --}}
                <div class="admin-pagination-group">
                    <a href="{{ $reports->url(1) }}" class="admin-page-nav-btn {{ $reports->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $reports->previousPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ $reports->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>
                    
                    <div class="admin-page-current-box">{{ $reports->currentPage() }}</div>
                    <span class="admin-page-total-label">dari {{ max(1, $reports->lastPage()) }}</span>

                    <a href="{{ $reports->nextPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ !$reports->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $reports->url($reports->lastPage()) }}" class="admin-page-nav-btn {{ !$reports->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card LHKPN --}}
    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <table class="admin-data-table" id="adminDataTable">
                    <thead>
                        <tr>
                            <th style="width: 32%;">Judul Laporan LHKPN</th>
                            <th style="width: 18%;">Periode</th>
                            <th style="width: 16%;">Jumlah Pembaca</th>
                            <th style="width: 20%;">Dibuat sejak</th>
                            <th style="width: 14%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @php $rowIndex = 0; @endphp
                        @forelse($reports as $report)
                            <tr class="{{ $rowIndex % 2 === 0 ? 'row-odd' : 'row-even' }}" data-timestamp="{{ $report->raw_timestamp ?? 0 }}">
                                <td class="fw-semibold text-primary">{{ $report->title }}</td>
                                <td>{{ $report->periode ?? '2026' }}</td>
                                <td>{{ $report->views_count }}</td>
                                <td>{{ $report->formatted_created_at }}</td>
                                <td>
                                    <button type="button" 
                                            class="admin-action-btn btn-delete btn-delete-lhkpn" 
                                            title="Hapus Laporan"
                                            data-lhkpn-id="{{ $report->id }}"
                                            data-lhkpn-title="{{ $report->title }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @empty
                            <tr class="row-odd">
                                <td colspan="5" class="text-center py-4 text-muted table-empty-text">
                                    Tidak ada data statistik LHKPN yang cocok dengan kriteria pencarian / filter.
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @endforelse

                        @for($i = $rowIndex; $i < max(8, $rowIndex + 4); $i++)
                            <tr class="filler-row {{ $i % 2 === 0 ? 'row-odd' : 'row-even' }}">
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        @endfor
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
