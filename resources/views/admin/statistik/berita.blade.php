@extends('layouts.admin')

@section('title', 'Unggahan - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

    <div class="admin-header-controls">
        <form action="{{ route('admin.statistik.berita') }}" method="GET" id="filter-statistik-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">
            <input type="hidden" name="sort_by" id="sort-by-input" value="{{ $sortBy }}">

            <div class="admin-controls-top-row">
                <h1 class="admin-page-heading">Unggahan</h1>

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
                        <select name="jenis" id="jenis-select" class="admin-select">
                            <option value="semua" {{ ($selectedJenis ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Jenis</option>
                            <option value="berita" {{ ($selectedJenis ?? '') === 'berita' ? 'selected' : '' }}>Berita</option>
                            <option value="video" {{ ($selectedJenis ?? '') === 'video' ? 'selected' : '' }}>Video</option>
                            <option value="laporan" {{ ($selectedJenis ?? '') === 'laporan' ? 'selected' : '' }}>Laporan</option>
                        </select>
                    </div>

                    <div class="admin-select-wrapper">
                        <select name="kategori" id="kategori-select" class="admin-select">
                            @if(($selectedJenis ?? 'semua') === 'laporan')
                                <option value="Semua Kategori" {{ $selectedKategori === 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                                @foreach($laporanCategories as $cat)
                                    <option value="{{ $cat->slug }}" {{ $selectedKategori === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            @else
                                <option value="Unggulan" {{ $selectedKategori === 'Unggulan' ? 'selected' : '' }}>Unggulan</option>
                                <option value="Semua Kategori" {{ $selectedKategori === 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                                <option value="Berita Utama" {{ $selectedKategori === 'Berita Utama' ? 'selected' : '' }}>Berita Utama</option>
                                <option value="Berita Kegiatan" {{ $selectedKategori === 'Berita Kegiatan' ? 'selected' : '' }}>Berita Kegiatan</option>
                                @foreach($categories as $cat)
                                    @if(!in_array($cat->name, ['Berita Utama', 'Berita Kegiatan']))
                                        <option value="{{ $cat->slug }}" {{ $selectedKategori === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endif
                                @endforeach
                            @endif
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
                    <span class="author-page-count">{{ $articles->total() }} Unggahan</span>

                    <a href="{{ $articles->onFirstPage() ? 'javascript:void(0)' : $articles->url(1) }}" class="author-page-btn {{ $articles->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $articles->previousPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ $articles->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>

                    <span class="author-page-indicator">
                        <input type="text" value="{{ $articles->currentPage() }}" class="author-page-num" readonly>
                        <span class="author-page-total">dari {{ max(1, $articles->lastPage()) }}</span>
                    </span>

                    <a href="{{ $articles->nextPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ !$articles->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $articles->hasMorePages() ? $articles->url($articles->lastPage()) : 'javascript:void(0)' }}" class="author-page-btn {{ !$articles->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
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
                            <th class="col-stat-author">Diunggah Oleh</th>
                            <th class="col-stat-comments">Tanggapan</th>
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
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @forelse($articles as $article)
                            @php
                                $isLaporan = $article instanceof \App\Models\ReportBirokrasi;
                                $tanggapanCount = $isLaporan ? $article->tanggapan->count() : $article->comments->count();
                                $detailUrl = $isLaporan
                                    ? route('birokrasi.detail', ['kategori' => $article->kategoris->first()?->kategori ?? 'road-map', 'slug' => $article->slug])
                                    : \App\Http\Controllers\BeritaController::detailUrl($article);
                            @endphp
                            <tr data-timestamp="{{ $article->raw_timestamp ?? 0 }}">
                                <td class="cell-stat-judul">
                                    <div class="author-title-block">
                                        @include('layouts.partials.notification-badges', ['item' => $article])
                                        <div class="author-title-row">
                                            <a href="{{ $detailUrl }}{{ $isLaporan ? '?lihat=1' : '' }}" class="article-title-link">
                                                {{ $article->title }}
                                            </a>
                                        </div>
                                        <div class="author-row-actions">
                                            @if($isLaporan)
                                                <a href="{{ $detailUrl }}?lihat=1">Lihat</a>
                                                <span class="author-row-action-sep">|</span>
                                                <a href="{{ route('admin.statistik.laporan.tanggapan', $article->id) }}">Lihat Tanggapan</a>
                                                <span class="author-row-action-sep">|</span>
                                                <button type="button"
                                                        class="btn-delete-berita action-danger"
                                                        data-article-id="{{ $article->id }}"
                                                        data-article-title="{{ $article->title }}"
                                                        data-delete-url="{{ route('admin.statistik.laporan.destroy', $article->id) }}"
                                                        data-delete-label="Laporan">Hapus Laporan</button>
                                            @else
                                                <a href="{{ $detailUrl }}?lihat=1">Lihat</a>
                                                <span class="author-row-action-sep">|</span>
                                                <a href="{{ route('admin.statistik.berita.tanggapan', $article->id) }}">Lihat Tanggapan</a>
                                                <span class="author-row-action-sep">|</span>
                                                <button type="button"
                                                        class="btn-delete-berita action-danger"
                                                        data-article-id="{{ $article->id }}"
                                                        data-article-title="{{ $article->title }}"
                                                        data-delete-url="{{ route('admin.statistik.berita.destroy', $article->id) }}"
                                                        data-delete-label="Berita">Hapus Berita</button>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="cell-stat-author">{{ $article->user->name ?? 'Tidak diketahui' }}</td>
                                <td class="cell-stat-comments">{{ $tanggapanCount }}</td>
                                <td class="cell-stat-views">{{ $article->views_count ?? 0 }}</td>
                                <td class="cell-stat-date">{{ $article->formatted_created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="author-empty-cell">
                                    <i class="fa-regular fa-newspaper"></i>
                                    <span>Tidak ada data berita yang cocok dengan kriteria pencarian / filter.</span>
                                </td>
                            </tr>
                        @endforelse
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
            <h3 class="admin-modal-title text-danger" id="modalHapusBeritaTitle">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Berita
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalHapusBerita">&times;</button>
        </div>

        <form id="formHapusBerita" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-0" id="modalHapusBeritaDesc">Apakah Anda yakin ingin menghapus berita berikut?</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusBerita">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya</button>
            </div>
        </form>
    </div>
</div>

@php
    $adminKontenOptions = collect([
        ['value' => 'Unggulan', 'label' => 'Unggulan'],
        ['value' => 'Semua Kategori', 'label' => 'Semua Kategori'],
        ['value' => 'Berita Utama', 'label' => 'Berita Utama'],
        ['value' => 'Berita Kegiatan', 'label' => 'Berita Kegiatan'],
    ])->merge(
        $categories
            ->reject(fn ($c) => in_array($c->name, ['Berita Utama', 'Berita Kegiatan'], true))
            ->map(fn ($c) => ['value' => (string) $c->slug, 'label' => $c->name])
    )->values();

    $adminLaporanOptions = collect([
        ['value' => 'Semua Kategori', 'label' => 'Semua Kategori'],
    ])->merge(
        $laporanCategories->map(fn ($c) => ['value' => (string) $c->slug, 'label' => $c->name])
    )->values();
@endphp

<script>
    (function() {
        const jenisSelect = document.getElementById('jenis-select');
        const kategoriSelect = document.getElementById('kategori-select');
        if (!jenisSelect || !kategoriSelect) return;

        const kontenOptions = {{ \Illuminate\Support\Js::from($adminKontenOptions) }};
        const laporanOptions = {{ \Illuminate\Support\Js::from($adminLaporanOptions) }};

        function rebuildKategoriOptions(jenisValue) {
            const list = jenisValue === 'laporan' ? laporanOptions : kontenOptions;
            kategoriSelect.innerHTML = '';

            list.forEach(function(item) {
                const opt = document.createElement('option');
                opt.value = item.value;
                opt.textContent = item.label;
                if (item.value === 'Semua Kategori') {
                    opt.selected = true;
                }
                kategoriSelect.appendChild(opt);
            });
        }

        jenisSelect.addEventListener('change', function() {
            rebuildKategoriOptions(this.value);
        });
    })();
</script>

@endsection
