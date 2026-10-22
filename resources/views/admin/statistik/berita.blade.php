@extends('layouts.admin')

@section('title', 'Statistik Berita Satuan Kerja - BNN Kota Banjarmasin')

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
        <form action="{{ route('admin.statistik.berita') }}" method="GET" id="filter-statistik-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">
            <input type="hidden" name="sort_by" id="sort-by-input" value="{{ $sortBy }}">

            <div class="admin-controls-top-row">
                <h1 class="admin-page-heading">Statistik Berita Satuan Kerja</h1>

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
                            <option value="Unggulan" {{ $selectedKategori === 'Unggulan' ? 'selected' : '' }}>Unggulan</option>
                            <option value="Semua Kategori" {{ $selectedKategori === 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                            <option value="Berita Utama" {{ $selectedKategori === 'Berita Utama' ? 'selected' : '' }}>Berita Utama</option>
                            <option value="Berita Kegiatan" {{ $selectedKategori === 'Berita Kegiatan' ? 'selected' : '' }}>Berita Kegiatan</option>
                            @foreach($categories as $cat)
                                @if(!in_array($cat->name, ['Berita Utama', 'Berita Kegiatan']))
                                    <option value="{{ $cat->slug }}" {{ $selectedKategori === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-select-wrapper">
                        <select name="bulan" id="bulan-select" class="admin-select">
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
                    <a href="{{ $articles->url(1) }}" class="admin-page-nav-btn {{ $articles->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $articles->previousPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ $articles->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>
                    
                    <div class="admin-page-current-box">{{ $articles->currentPage() }}</div>
                    <span class="admin-page-total-label">dari {{ max(1, $articles->lastPage()) }}</span>

                    <a href="{{ $articles->nextPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ !$articles->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $articles->url($articles->lastPage()) }}" class="admin-page-nav-btn {{ !$articles->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card dengan Dukungan Scrollpad Vertikal & Horizontal --}}
    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <table class="admin-data-table table-statistik-berita" id="statistikBeritaTable">
                    <thead>
                        <tr>
                            <th class="col-stat-judul">Judul Berita</th>
                            <th class="col-stat-author">
                                <div class="th-sort-wrapper" id="sortAuthorWrapper" title="Urutkan berdasarkan Pengunggah">
                                    <span class="th-sort-label">Diunggah Oleh</span>
                                    <div class="sort-arrows-group">
                                        <button type="button" 
                                                class="sort-arrow-btn sort-arrow-up {{ $sortBy === 'author' && $sortOrder === 'asc' ? 'active' : '' }}" 
                                                data-sort-by="author"
                                                data-sort-order="asc">&#9650;</button>
                                        <button type="button" 
                                                class="sort-arrow-btn sort-arrow-down {{ $sortBy === 'author' && $sortOrder === 'desc' ? 'active' : '' }}" 
                                                data-sort-by="author"
                                                data-sort-order="desc">&#9660;</button>
                                    </div>
                                </div>
                            </th>
                            <th class="col-stat-views">Jumlah Pembaca</th>
                            <th class="col-stat-date">
                                <div class="th-sort-wrapper" id="sortDateWrapper" title="Urutkan berdasarkan Tanggal">
                                    <span class="th-sort-label">Dibuat sejak</span>
                                    <div class="sort-arrows-group">
                                        <button type="button" 
                                                class="sort-arrow-btn sort-arrow-up {{ $sortBy === 'created_at' && $sortOrder === 'asc' ? 'active' : '' }}" 
                                                data-sort-by="created_at"
                                                data-sort-order="asc">&#9650;</button>
                                        <button type="button" 
                                                class="sort-arrow-btn sort-arrow-down {{ $sortBy === 'created_at' && $sortOrder === 'desc' ? 'active' : '' }}" 
                                                data-sort-by="created_at"
                                                data-sort-order="desc">&#9660;</button>
                                    </div>
                                </div>
                            </th>
                            <th class="col-stat-aksi">Aksi</th>
                            <th class="col-stat-tanggapan">Tanggapan</th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @php $rowIndex = 0; @endphp
                        @forelse($articles as $article)
                            <tr class="{{ $rowIndex % 2 === 0 ? 'row-odd' : 'row-even' }}" data-timestamp="{{ $article->raw_timestamp ?? 0 }}">
                                <td class="cell-stat-judul">
                                    <span class="article-title-link">
                                        {{ strtoupper($article->title) }}
                                    </span>
                                </td>
                                <td class="cell-stat-author">{{ $article->user->email ?? 'authorbnnk1@gmail.com' }}</td>
                                <td class="cell-stat-views">{{ $article->views_count }}</td>
                                <td class="cell-stat-date">{{ $article->formatted_created_at }}</td>
                                <td class="cell-stat-aksi">
                                    <button type="button" 
                                            class="admin-action-btn btn-edit btn-edit-berita" 
                                            title="Edit Berita"
                                            data-article-id="{{ $article->id }}"
                                            data-article-title="{{ $article->title }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button type="button" 
                                            class="admin-action-btn btn-delete btn-delete-berita" 
                                            title="Hapus Berita"
                                            data-article-id="{{ $article->id }}"
                                            data-article-title="{{ $article->title }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </td>
                                <td class="cell-stat-tanggapan">
                                    <a href="{{ route('admin.statistik.berita.tanggapan', $article->id) }}" 
                                       class="admin-action-btn btn-tanggapan" 
                                       title="Lihat Tanggapan">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @empty
                            <tr class="row-odd">
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada data berita yang cocok dengan kriteria pencarian / filter.
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @endforelse

                        {{-- Baris Filler Zebra Striping untuk Menjaga Kerapian Tampilan (Total 8 Baris Sesuai Mockup) --}}
                        @for($i = $rowIndex; $i < max(8, $rowIndex + 4); $i++)
                            <tr class="filler-row {{ $i % 2 === 0 ? 'row-odd' : 'row-even' }}">
                                <td>&nbsp;</td>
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

            {{-- Custom Vertical Scrollpad --}}
            <div class="admin-table-scrollpad" id="adminScrollpad">
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="scrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                <div class="scrollpad-track" id="scrollpadTrack">
                    <div class="scrollpad-thumb" id="scrollpadThumb"></div>
                </div>
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="scrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
            </div>
        </div>

        {{-- Custom Horizontal Scrollpad (Bawah) --}}
        <div class="admin-table-hscrollpad" id="adminHScrollpad">
            <button type="button" class="hscrollpad-arrow-btn hscrollpad-arrow-left" id="scrollLeftBtn" title="Geser ke Kiri">&#9664;</button>
            <div class="hscrollpad-track" id="hscrollpadTrack">
                <div class="hscrollpad-thumb" id="hscrollpadThumb"></div>
            </div>
            <button type="button" class="hscrollpad-arrow-btn hscrollpad-arrow-right" id="scrollRightBtn" title="Geser ke Kanan">&#9654;</button>
            <div class="hscrollpad-corner"></div>
        </div>
    </div>

</div>

<!-- MODAL TANGGAPAN / KOMENTAR BERITA -->
<div id="modalTanggapanBerita" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-comments me-2 text-primary"></i> Tanggapan / Komentar Berita
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalTanggapanBerita">&times;</button>
        </div>
        <div class="admin-modal-body">
            <div class="mb-3">
                <label class="text-muted small mb-1">Judul Berita:</label>
                <p class="fw-bold text-dark mb-0" id="tanggapan_article_title">-</p>
            </div>
            <hr class="my-2">
            <label class="text-muted small mb-2">Daftar Tanggapan Pengguna:</label>
            <div id="tanggapan_comments_list" class="comments-scroll-area">
                <!-- Komentar akan di-render via JavaScript -->
            </div>
        </div>
        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalTanggapanBerita">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL HAPUS BERITA -->
<div id="modalHapusBerita" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Berita
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalHapusBerita">&times;</button>
        </div>

        <form id="formHapusBerita" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus berita berikut?</p>
                <p class="fw-bold text-dark fs-6 mb-0" id="hapus_article_title">-</p>
                <p class="text-muted small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusBerita">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya, Hapus Berita</button>
            </div>
        </form>
    </div>
</div>

@endsection
