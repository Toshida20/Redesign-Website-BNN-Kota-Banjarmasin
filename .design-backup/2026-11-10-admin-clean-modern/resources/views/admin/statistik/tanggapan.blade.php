@extends('layouts.admin')

@section('title', 'Tanggapan Berita - BNN Kota Banjarmasin')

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
        <form action="{{ route('admin.statistik.berita.tanggapan', $article->id) }}" method="GET" id="filter-tanggapan-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">

            <div class="admin-controls-top-row">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.statistik.berita') }}" class="admin-back-circle-btn" title="Kembali ke Statistik Berita">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                    </a>
                    <h1 class="admin-page-heading mb-0">Tanggapan Berita</h1>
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

            <div class="admin-article-title-row">
                <a href="javascript:void(0)" class="article-title-link article-title-detail-link" title="Detail Berita Satuan Kerja">
                    {{ strtoupper($article->title) }}
                </a>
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

                {{-- Pagination Controls (Kanan Atas) Sesuai Mockup --}}
                <div class="admin-pagination-group">
                    <a href="{{ $comments->url(1) }}" class="admin-page-nav-btn {{ $comments->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $comments->previousPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ $comments->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>
                    
                    <div class="admin-page-current-box">{{ $comments->currentPage() }}</div>
                    <span class="admin-page-total-label">dari {{ max(1, $comments->lastPage()) }}</span>

                    <a href="{{ $comments->nextPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ !$comments->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $comments->url($comments->lastPage()) }}" class="admin-page-nav-btn {{ !$comments->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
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
                            <th style="width: 22%;">Alamat Email</th>
                            <th style="width: 32%;">Pesan Tanggapan</th>
                            <th style="width: 15%;">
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
                            <th style="width: 17%;">Perizinan</th>
                            <th style="width: 14%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @php $rowIndex = 0; @endphp
                        @forelse($comments as $comment)
                            <tr class="{{ $rowIndex % 2 === 0 ? 'row-odd' : 'row-even' }}" data-timestamp="{{ $comment->raw_timestamp ?? 0 }}">
                                <td>{{ $comment->user->email ?? 'Tidak diketahui' }}</td>
                                <td>{{ $comment->body }}</td>
                                <td>{{ $comment->formatted_created_at }}</td>
                                <td class="cell-perizinan">
                                    @if($comment->permission_status === \App\Models\Comment::PERMISSION_ACCEPTED)
                                        <span class="perizinan-status is-accepted">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>Izin Diterima</span>
                                        </span>
                                    @elseif($comment->permission_status === \App\Models\Comment::PERMISSION_REJECTED)
                                        <span class="perizinan-status is-rejected">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            <span>Izin Ditolak</span>
                                        </span>
                                    @else
                                        <div class="perizinan-actions">
                                            <form action="{{ route('admin.statistik.tanggapan.accept', $comment) }}" method="POST" class="perizinan-form">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="admin-action-btn btn-approve" title="Terima izin tanggapan">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.statistik.tanggapan.reject', $comment) }}" method="POST" class="perizinan-form">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="admin-action-btn btn-reject" title="Tolak izin tanggapan">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" 
                                            class="admin-action-btn btn-delete btn-delete-tanggapan" 
                                            title="Hapus Tanggapan"
                                            data-comment-id="{{ $comment->id }}"
                                            data-comment-email="{{ $comment->user->email ?? 'Pengguna' }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                    <button type="button" 
                                            class="admin-action-btn btn-pink-mail" 
                                            title="Fitur Kirim Pesan Segera Hadir" 
                                            disabled>
                                        <i class="fa-solid fa-envelope"></i>
                                    </button>
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @empty
                            <tr class="row-odd">
                                <td colspan="5" class="text-center py-4 text-muted table-empty-text">
                                    Belum ada tanggapan untuk berita ini.
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @endforelse

                        {{-- Baris Filler Zebra Striping untuk Menjaga Kerapian Tampilan Sesuai Mockup (Total 8 Baris) --}}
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
                <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus pesan tanggapan dari:</p>
                <p class="fw-bold text-dark fs-6 mb-0" id="hapus_comment_email">-</p>
                <p class="text-muted small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusTanggapan">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

@endsection
