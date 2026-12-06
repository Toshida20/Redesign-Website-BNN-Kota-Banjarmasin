@extends('layouts.author')

@section('title', 'Semua Postingan Berita - Dashboard Author BNN Kota Banjarmasin')

@section('content')
<div class="author-dashboard-wrapper">

    <!-- Notifikasi mengambang: mengikuti sistem alert tanggapan berita -->
    @if(session('success') || session('error'))
        <div class="notif-flash-layer" id="notifFlashLayer">
            <div class="notif-flash-stack">
                @if(session('success'))
                    <div class="notif-flash notif-sukses" role="status">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="notif-flash notif-gagal" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Header Section: Title & Search -->
    <div class="author-header-row">
        <h1 class="author-page-title">Semua Postingan Berita</h1>

        <form action="{{ route('author.dashboard') }}" method="GET" class="author-search-form">
            @if(request('kategori')) <input type="hidden" name="kategori" value="{{ request('kategori') }}"> @endif
            @if(request('tanggal')) <input type="hidden" name="tanggal" value="{{ request('tanggal') }}"> @endif
            @if(request('bulan')) <input type="hidden" name="bulan" value="{{ request('bulan') }}"> @endif
            @if(request('tahun')) <input type="hidden" name="tahun" value="{{ request('tahun') }}"> @endif

            <input 
                type="text" 
                name="search" 
                value="{{ $searchTerm }}" 
                placeholder="Ketik yang ingin anda cari" 
                class="author-search-input"
            >
            <button type="submit" class="author-search-btn">
                <span>Cari</span>
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <!-- Filter & Pagination Bar -->
    <div class="author-toolbar-row">
        <!-- Filter Form -->
        <form action="{{ route('author.dashboard') }}" method="GET" class="author-filter-form">
            @if($searchTerm)
                <input type="hidden" name="search" value="{{ $searchTerm }}">
            @endif

            <!-- Dropdown Jenis -->
            <div class="author-select-wrapper">
                <select name="jenis" id="filterJenisPostingan" class="author-select">
                    <option value="semua" {{ ($selectedJenis ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Jenis</option>
                    <option value="berita" {{ ($selectedJenis ?? '') === 'berita' ? 'selected' : '' }}>Berita</option>
                    <option value="video" {{ ($selectedJenis ?? '') === 'video' ? 'selected' : '' }}>Video</option>
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Kategori -->
            <div class="author-select-wrapper">
                <select name="kategori" id="filterKategoriPostingan" class="author-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriKonten as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$selectedKategori === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Tanggal -->
            <div class="author-select-wrapper">
                <select name="tanggal" class="author-select">
                    <option value="">Semua Tanggal</option>
                    @foreach($tanggalList as $tgl)
                        <option value="{{ $tgl }}" {{ (string)$selectedTanggal === (string)$tgl ? 'selected' : '' }}>{{ $tgl }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Bulan -->
            <div class="author-select-wrapper">
                <select name="bulan" class="author-select">
                    <option value="">Semua Bulan</option>
                    @foreach($bulanList as $num => $namaBulan)
                        <option value="{{ $num }}" {{ (string)$selectedBulan === (string)$num ? 'selected' : '' }}>{{ $namaBulan }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Urutan (Terbaru / Terlama) -->
            <div class="author-select-wrapper">
                <select name="order" class="author-select">
                    <option value="desc" {{ $sortOrder === 'desc' ? 'selected' : '' }}>Terbaru</option>
                    <option value="asc" {{ $sortOrder === 'asc' ? 'selected' : '' }}>Terlama</option>
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <button type="submit" class="author-btn-saring">
                Saring
            </button>
        </form>

        <!-- Pagination Controls -->
        <div class="author-pagination-wrapper">
            <span class="author-page-count">{{ $articles->total() }} Unggahan</span>

            @if($articles->onFirstPage())
                <span class="author-page-btn disabled">&laquo;</span>
                <span class="author-page-btn disabled">&lsaquo;</span>
            @else
                <a href="{{ $articles->url(1) }}" class="author-page-btn">&laquo;</a>
                <a href="{{ $articles->previousPageUrl() }}" class="author-page-btn">&lsaquo;</a>
            @endif

            <span class="author-page-indicator">
                <input type="text" value="{{ $articles->currentPage() }}" class="author-page-num" readonly>
                <span class="author-page-total">dari {{ $articles->lastPage() ?: 1 }}</span>
            </span>

            @if($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}" class="author-page-btn">&rsaquo;</a>
                <a href="{{ $articles->url($articles->lastPage()) }}" class="author-page-btn">&raquo;</a>
            @else
                <span class="author-page-btn disabled">&rsaquo;</span>
                <span class="author-page-btn disabled">&raquo;</span>
            @endif
        </div>
    </div>

    <!-- Table Container Card dengan Scrollpad Sama Persis Dashboard Admin & Editor -->
    <div class="author-table-card">
        <div class="author-table-layout-wrapper">
            <div class="author-table-scroll-viewport" id="authorTableScrollViewport">
                <table class="author-table">
                <thead>
                    <tr>
                        <th class="col-judul">Judul Berita</th>
                        <th class="col-author">Diunggah Oleh</th>
                        <th class="col-kategori">Kategori</th>
                        <th class="col-tanggal">
                            <div class="th-sort-wrapper" title="Urutkan berdasarkan Tanggal">
                                <span class="th-sort-label">Dibuat sejak</span>
                                <div class="sort-arrows-group">
                                    <a href="{{ request()->fullUrlWithQuery(['order' => 'asc']) }}"
                                       class="sort-arrow-btn sort-arrow-up {{ $sortOrder === 'asc' ? 'active' : '' }}"
                                       title="Terlama">&#9650;</a>
                                    <a href="{{ request()->fullUrlWithQuery(['order' => 'desc']) }}"
                                       class="sort-arrow-btn sort-arrow-down {{ $sortOrder === 'desc' ? 'active' : '' }}"
                                       title="Terbaru">&#9660;</a>
                                </div>
                            </div>
                        </th>
                        <th class="col-gambar"><span class="author-th-gambar">Gambar Unggulan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        @php
                            $isLaporan = $article instanceof \App\Models\ReportBirokrasi;
                            $publishedDate = (!$isLaporan && $article->published_at)
                                ? \Carbon\Carbon::parse($article->published_at)
                                : \Carbon\Carbon::parse($article->created_at);
                            $isPublished = $article->status === 'published';
                            $statusText = $isPublished ? 'Terbit' : ($article->status === 'draft' ? 'Draf' : 'Arsip');
                            $pillStatus = $isPublished ? 'is-terbit' : ($article->status === 'draft' ? 'is-draf' : 'is-arsip');
                            $rowIdPrefix = $isLaporan ? 'laporan' : 'article';
                            $editUrl = $isLaporan
                                ? route('author.birokrasi.edit', $article->id)
                                : route('author.articles.edit', $article->id);
                            $previewUrl = $isLaporan
                                ? route('author.birokrasi.preview.saved', $article)
                                : route('author.articles.preview.saved', $article);
                            $featuredImg = $isLaporan
                                ? \App\Http\Controllers\ReformasiBirokrasiController::gambarUtama($article)
                                : \App\Http\Controllers\BeritaController::gambarUtama($article);
                            // Thumbnail berita video = bingkai pertama videonya.
                            $thumbVideo = (!$isLaporan && $article->featured_video)
                                ? \App\Http\Controllers\BeritaController::videoUtama($article)
                                : null;
                            $labelJenis = $isLaporan ? 'Laporan' : ($jenisList[$article->jenis] ?? 'Berita');
                            if (!$isLaporan) {
                                $catId = $article->categories->first()->id ?? '';
                                $editPayload = json_encode([
                                    'id' => $article->id,
                                    'title' => $article->title,
                                    'slug' => $article->slug,
                                    'status' => $article->status,
                                    'published_at' => $publishedDate->format('Y-m-d H:i:s'),
                                    'bulan' => (int) $publishedDate->format('n'),
                                    'tanggal' => (int) $publishedDate->format('j'),
                                    'tahun' => (int) $publishedDate->format('Y'),
                                    'jam' => $publishedDate->format('H'),
                                    'menit' => $publishedDate->format('i'),
                                    'category_id' => $catId,
                                    'category_ids' => $article->categories->pluck('id')->all(),
                                    'jenis' => $article->jenis,
                                    'featured_image' => $article->featured_image,
                                    'featured_image_url' => $featuredImg,
                                ]);
                            }
                        @endphp
                        <tr id="{{ $rowIdPrefix }}-row-{{ $article->id }}">
                            <!-- Judul Berita + Aksi dropdown (muncul saat kursor menyentuh baris) -->
                            <td class="col-judul">
                                <div class="author-title-block">
                                    @include('layouts.partials.notification-badges', ['item' => $article])
                                    <div class="author-title-row">
                                        <a href="{{ $editUrl }}" class="author-article-title">
                                            {{ $article->title }}
                                        </a>
                                    </div>
                                    <div class="author-row-actions">
                                        @if($isLaporan)
                                            <a href="{{ $editUrl }}">Edit Laporan</a>
                                            <span class="author-row-action-sep">|</span>
                                            <a href="{{ $previewUrl }}">Lihat</a>
                                            <span class="author-row-action-sep">|</span>
                                            <a href="{{ route('author.birokrasi.tanggapan', $article->id) }}">Lihat Tanggapan</a>
                                        @else
                                            <a href="{{ $editUrl }}">Edit Berita</a>
                                            <span class="author-row-action-sep">|</span>
                                            <a href="javascript:void(0)" onclick="openEditModal({{ $editPayload }})">Edit Cepat Berita</a>
                                            <span class="author-row-action-sep">|</span>
                                            <a href="{{ $previewUrl }}">Lihat</a>
                                            <span class="author-row-action-sep">|</span>
                                            <a href="{{ route('author.articles.tanggapan', $article->id) }}">Lihat Tanggapan</a>
                                            <span class="author-row-action-sep">|</span>
                                            <button type="button" onclick="bukaModalDuplikasi({{ $article->id }}, {{ json_encode($article->title) }})">Duplikasi</button>
                                            <span class="author-row-action-sep">|</span>
                                            <button type="button" class="action-danger" onclick="bukaModalHapusBerita({{ $article->id }}, {{ json_encode($article->title) }})">Hapus Berita</button>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Diunggah Oleh -->
                            <td class="col-author">
                                <span class="author-name-text">{{ $article->user->name ?? 'Author BNNK' }}</span>
                            </td>

                            <!-- Kategori -->
                            <td class="col-kategori">
                                <div class="author-category-list">
                                    @if($isLaporan)
                                        @forelse($article->kategoris as $idx => $cat)
                                            <span class="author-category-badge cat-{{ ($idx % 10) + 1 }}">{{ \App\Http\Controllers\ReformasiBirokrasiController::judulKategori($cat->kategori) }}</span>
                                        @empty
                                            <span class="author-category-badge cat-1">Laporan</span>
                                        @endforelse
                                    @else
                                        @forelse($article->categories as $cat)
                                            <span class="author-category-badge cat-{{ (($cat->id - 1) % 10) + 1 }}">{{ $cat->name }}</span>
                                        @empty
                                            <span class="author-category-badge cat-1">Bidang Umum</span>
                                        @endforelse
                                    @endif
                                </div>
                            </td>

                            <!-- Dibuat sejak / Tanggal -->
                            <td class="col-tanggal">
                                <div class="author-date-block">
                                    <span class="author-status-pill {{ $pillStatus }}">{{ $statusText }}</span>
                                    <span class="author-time-line">{{ $publishedDate->translatedFormat('j M Y') }} &middot; {{ $publishedDate->format('H:i') }} WITA</span>
                                </div>
                            </td>

                            <!-- Gambar Unggulan Thumbnail -->
                            <td class="col-gambar">
                                <div class="author-thumb-wrapper" id="thumb-container-{{ $rowIdPrefix }}-{{ $article->id }}">
                                    @if($thumbVideo)
                                        {{-- #t=0.1: bingkai pertama, bukan kotak kosong --}}
                                        <video src="{{ $thumbVideo }}#t=0.1" muted playsinline preload="metadata"
                                               class="author-thumb-img author-thumb-video"
                                               id="thumb-img-{{ $article->id }}"
                                               aria-label="Cuplikan video {{ $article->title }}"></video>
                                    @else
                                        <img src="{{ $featuredImg }}" alt="{{ $article->title }}" class="author-thumb-img" id="thumb-img-{{ $rowIdPrefix }}-{{ $article->id }}">
                                    @endif
                                    <span class="author-thumb-jenis author-category-badge">{{ $labelJenis }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="author-empty-cell">
                                <i class="fa-regular fa-newspaper"></i>
                                <span>Tidak ada postingan berita yang cocok dengan kriteria saringan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Custom Vertical Scrollpad (Sama Persis dengan Dashboard Admin & Editor) -->
        <div class="admin-table-scrollpad author-table-scrollpad" id="authorTableScrollpad">
            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="authorTableScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
            <div class="scrollpad-track" id="authorTableScrollpadTrack">
                <div class="scrollpad-thumb" id="authorTableScrollpadThumb"></div>
            </div>
            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="authorTableScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
        </div>
    </div>
</div>

<!-- ==========================================
     MODAL 1: EDIT CEPAT BERITA (Matching Mockup)
     ========================================== -->
<div id="modalEditBerita" class="author-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-md admin-modal-card-flex modal-edit-container">
        <!-- Header -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Edit Cepat Berita
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="closeEditModal()" aria-label="Tutup">&times;</button>
        </div>

        <!-- Form Body -->
        <form id="formEditBerita" onsubmit="submitEditBerita(event)" class="author-modal-form">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-article-id">
            <input type="hidden" id="edit-featured-image-val" name="featured_image">

            <!-- Middle Row: Scrollable Viewport + Scrollpad -->
            <div class="modal-edit-middle-row">
                <div class="admin-modal-body author-modal-body" id="modalEditScrollViewport">
                    <!-- Judul Berita -->
                    <div class="admin-form-group">
                        <label class="admin-form-label" for="edit-title">Judul Berita</label>
                        <input type="text" id="edit-title" name="title" class="admin-form-input" required>
                    </div>

                    <!-- Slug -->
                    <div class="admin-form-group">
                        <label class="admin-form-label" for="edit-slug">Slug</label>
                        <input type="text" id="edit-slug" name="slug" class="admin-form-input" required>
                    </div>

                    <!-- Kapan Terbit -->
                    <div class="admin-form-group">
                        <label class="admin-form-label">Kapan Terbit</label>
                        <input type="hidden" id="edit-bulan" name="bulan">
                        <input type="hidden" id="edit-tanggal" name="tanggal">
                        <input type="hidden" id="edit-tahun" name="tahun">
                        <input type="hidden" id="edit-jam" name="jam">
                        <input type="hidden" id="edit-menit" name="menit">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <button type="button" class="btn-picker-trigger" id="btnAturTanggalTerbit">
                                <i class="fa-regular fa-calendar"></i>
                                <span>Atur Tanggal Terbit</span>
                            </button>
                            <button type="button" class="btn-picker-trigger" id="btnAturWaktuRilis">
                                <i class="fa-regular fa-clock"></i>
                                <span>Atur Waktu Rilis</span>
                            </button>
                        </div>
                        <div class="picker-selected-preview mt-1" id="labelKapanTerbitPreview"></div>
                    </div>

                    <!-- Status -->
                    <div class="admin-form-group">
                        <label class="admin-form-label" for="edit-status">Status</label>
                        <select id="edit-status" name="status" class="admin-form-select">
                            <option value="terbit">Terbit</option>
                            <option value="draft">Draft</option>
                            <option value="arsip">Arsip</option>
                        </select>
                    </div>

                    <!-- Gambar Unggulan Row -->
                    <div class="author-featured-section-row">
                        <!-- Left: Preview -->
                        <div class="author-featured-col-left">
                            <label class="admin-form-label mb-0">Gambar Unggulan</label>
                            <div class="author-featured-preview-box">
                                <img id="edit-featured-preview-img" src="{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}" alt="Preview">
                            </div>
                        </div>

                        <!-- Right: Actions -->
                        <div class="author-featured-col-right">
                            <label class="admin-form-label mb-0">Aksi Gambar Unggulan</label>
                            <div class="author-featured-actions-list">
                                <a href="javascript:void(0)" class="author-action-link" onclick="openMediaModalFromEdit()">Ganti Gambar Unggulan</a>
                                <a href="javascript:void(0)" class="author-action-link link-remove" onclick="removeFeaturedImageInModal()">Hapus Gambar Unggulan</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pengaturan Jenis Postingan (pilihan tunggal, default Berita) -->
                    <div class="admin-form-group author-category-section">
                        <label class="author-category-header-title">Jenis Postingan</label>
                        <div class="author-category-checklist">
                            @foreach($jenisList as $jenisKey => $jenisLabel)
                                <label class="author-checkbox-item" for="edit-jenis-{{ $jenisKey }}">
                                    <input
                                        type="radio"
                                        name="jenis"
                                        value="{{ $jenisKey }}"
                                        id="edit-jenis-{{ $jenisKey }}"
                                        class="author-checkbox-input edit-jenis-radio"
                                    >
                                    <span class="author-checkbox-box author-radio-box">
                                        <span class="author-radio-dot"></span>
                                    </span>
                                    <span class="author-checkbox-text">{{ $jenisLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Pengaturan Kategori Berjudul "Kategori" -->
                    <div class="admin-form-group author-category-section">
                        <label class="author-category-header-title">Kategori</label>
                        <div class="author-category-checklist">
                            @foreach($kategoriKonten as $cat)
                                <label class="author-checkbox-item" for="edit-cat-{{ $cat->id }}">
                                    <input 
                                        type="checkbox" 
                                        name="category_ids[]" 
                                        value="{{ $cat->id }}" 
                                        id="edit-cat-{{ $cat->id }}" 
                                        class="author-checkbox-input edit-category-checkbox"
                                    >
                                    <span class="author-checkbox-box">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <span class="author-checkbox-text">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Custom Vertical Scrollpad (Matching Other Roles) -->
                <div class="author-modal-scrollpad" id="modalEditScrollpad">
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="modalScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                    <div class="scrollpad-track" id="modalScrollpadTrack">
                        <div class="scrollpad-thumb" id="modalScrollpadThumb"></div>
                    </div>
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="modalScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
                </div>
            </div>

            <!-- Footer -->
            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue" id="btn-save-edit">Terapkan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL 2: GAMBAR UNGGULAN BERITA (PERSIS SEPERTI GAMBAR SLIDER HIGHLIGHT)
     ========================================================================= -->
<div id="modalGambarUnggulan" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-images me-2 text-primary"></i> Gambar Unggulan Berita
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="closeMediaModal()" aria-label="Tutup">&times;</button>
        </div>

        <!-- Tabs Modal -->
        <div class="slider-modal-tabs">
            <button type="button" class="slider-tab-btn active" id="tabBtnPustakaMedia" onclick="switchMediaTab('pustaka')">Pustaka Media</button>
            <button type="button" class="slider-tab-btn" id="tabBtnUnggahGambar" onclick="switchMediaTab('unggah')">Unggah Gambar</button>
        </div>

        <!-- Body Modal -->
        <div class="slider-modal-body">
            <!-- TAB 1: PUSTAKA MEDIA -->
            <div class="slider-tab-pane active" id="tabPustakaMedia">
                <!-- Filter Bar: Saring Media -->
                <div class="media-filter-bar">
                    <span class="media-filter-label">Saring Media</span>
                    <div class="media-filter-controls">
                        <div class="media-select-wrap">
                            <select id="filterMediaTanggal" class="media-select">
                                <option value="semua">Semua Tanggal</option>
                                @for($d = 1; $d <= 31; $d++)
                                    <option value="{{ $d }}">{{ $d }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="media-select-wrap">
                            <select id="filterMediaBulan" class="media-select">
                                <option value="semua">Semua Bulan</option>
                                @foreach($bulanList as $num => $namaBulan)
                                    <option value="{{ $num }}">{{ $namaBulan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="media-select-wrap">
                            <select id="filterMediaTahun" class="media-select">
                                <option value="semua">Semua Tahun</option>
                                @foreach($tahunList as $thn)
                                    <option value="{{ $thn }}">{{ $thn }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMedia" onclick="loadMediaList()">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid Card dengan Scrollpad di dalamnya -->
                    <div class="media-gallery-card">
                        <div class="media-gallery-scroll" id="mediaGalleryContainer">
                            <div class="media-gallery-grid" id="mediaGrid">
                                <div class="text-muted p-4 small" id="mediaLoadingIndicator">
                                    <i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka media...
                                </div>
                            </div>
                        </div>

                        <div class="author-modal-scrollpad media-gallery-scrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track"><div class="scrollpad-thumb"></div></div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Card Pratinjau Gambar & Pengaturan Tambahan -->
                    <div class="media-sidebar-card">
                        <div class="media-sidebar-panel">
                        <!-- Pratinjau Gambar -->
                        <div class="media-sidebar-section">
                            <h4 class="media-sidebar-heading">Pratinjau Gambar</h4>
                            <div class="media-preview-box">
                                <div id="mediaPreviewSkeleton" class="media-preview-skeleton" style="display: none;">
                                    <div class="media-skeleton-thumb media-skeleton-shimmer"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 75%;"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 50%;"></div>
                                </div>
                                <img src="" alt="Pratinjau Gambar" id="mediaSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <div id="mediaPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-image"></i>
                                    <span>Pilih gambar dari daftar di sebelah kiri</span>
                                </div>
                            </div>
                        </div>

                        <!-- Buang berkas yang sedang dipilih dari Pustaka Media -->
                        <div class="media-sidebar-section" id="sectionAksiMedia" style="display: none;">
                            <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" onclick="hapusMediaPustaka()" disabled>
                                <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Gambar</span>
                            </button>
                        </div>

                        <!-- Pengaturan Tambahan: Text Alt -->
                        <div class="media-sidebar-section" id="sectionPengaturanTambahan" style="display: none;">
                            <h4 class="media-sidebar-heading">Pengaturan Tambahan</h4>
                            <div class="media-link-wrapper">
                                <label for="mediaAltText" class="media-input-label">Text Alt</label>
                                <input type="text" 
                                       id="mediaAltText" 
                                       class="media-text-input" 
                                       placeholder="Text Alt">
                            </div>
                        </div>
                    </div>

                        <div class="author-modal-scrollpad media-sidebar-scrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track"><div class="scrollpad-thumb"></div></div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: UNGGAH GAMBAR -->
            <div class="slider-tab-pane" id="tabUnggahGambar" style="display: none;">
                <div class="slider-dropzone-wrapper">
                    <div class="slider-dropzone-box" id="sliderDropzone" onclick="document.getElementById('authorFileInput').click()">
                        <input type="file" id="authorFileInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" style="display: none;" onchange="handleMediaUpload(this.files)">
                        <div class="slider-dropzone-inner">
                            <svg class="slider-dropzone-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 32V38C8 39.1 8.9 40 10 40H38C39.1 40 40 39.1 40 38V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <path d="M14 22L24 12L34 22" stroke="#9ca3af" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 12V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <rect x="8" y="8" width="32" height="32" rx="6" stroke="#9ca3af" stroke-width="2.5" stroke-dasharray="4 4" fill="none"/>
                            </svg>
                            <p class="slider-dropzone-main-text">Click or drag files to this area to upload.</p>
                            <p class="slider-dropzone-sub-text">Support for a single or bulk upload.</p>
                            <span class="slider-dropzone-footer-note">Ukuran berkas maksimal: 20 MB (JPG, PNG, WEBP, AVIF)</span>
                        </div>
                    </div>
                    <div id="uploadProgressBar" class="author-upload-progress" style="display: none; max-width: 860px; margin: 12px auto 0;">
                        <div class="author-progress-bar-fill" id="uploadBarFill" style="width: 0%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" onclick="closeMediaModal()">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnApplyMedia" onclick="applySelectedMedia()">
                Terapkan Perubahan
            </button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA (desain sama dengan modal hapus admin) -->
<div id="modalKonfirmasiHapusPustaka" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Gambar
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusPustaka">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus gambar berikut dari Pustaka Media?</p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusPustaka">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="eksekusiHapusMediaPustaka()">Ya</button>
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
                <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus berita berikut?</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusBerita">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI DUPLIKASI BERITA -->
<div id="modalKonfirmasiDuplikasi" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-clone me-2 text-primary"></i> Duplikasi Berita
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiDuplikasi">&times;</button>
        </div>

        <form id="formDuplikasiBerita" action="" method="POST">
            @csrf
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-1">Apakah Anda ingin menduplikasi artikel berita berikut?</p>
                <p class="fw-bold text-dark fs-6 mb-0" id="duplikasi_article_title">-</p>
                <p class="text-muted small mt-2 mb-0">Artikel duplikat akan disimpan sebagai draf baru.</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiDuplikasi">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue">Ya, Duplikasi</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS GAMBAR UNGGULAN -->
<div id="modalKonfirmasiHapusGambar" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Gambar Unggulan
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusGambar">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-1">Apakah Anda yakin ingin melepas gambar unggulan ini?</p>
            <p class="text-muted small mt-2 mb-0">
                Gambar hanya dilepas dari berita ini; berkas aslinya tetap ada di Pustaka Media.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusGambar">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnEksekusiHapusGambarModal" onclick="eksekusiHapusGambarModal()">Ya, Lepas Gambar</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // State Tracker
    let currentEditArticle = null;
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaUrl = null;
    let targetContext = 'edit_modal'; // 'edit_modal' or 'direct_article'
    let directArticleId = null;
    // Text Alt terisi otomatis dari judul; tulisan tangan author tidak ditimpa selama modal terbuka.
    let altDitulisTangan = false;

    /**
     * Buka Modal Edit Cepat Berita
     */
    function openEditModal(data) {
        currentEditArticle = data;
        document.getElementById('edit-article-id').value = data.id;
        document.getElementById('edit-title').value = data.title;
        document.getElementById('edit-slug').value = data.slug;
        document.getElementById('edit-bulan').value = data.bulan;
        document.getElementById('edit-tanggal').value = data.tanggal;
        document.getElementById('edit-tahun').value = data.tahun;
        document.getElementById('edit-jam').value = data.jam;
        document.getElementById('edit-menit').value = data.menit;
        document.getElementById('edit-status').value = data.status === 'published' ? 'terbit' : (data.status === 'archived' ? 'arsip' : 'draft');
        document.getElementById('edit-featured-image-val').value = data.featured_image || '';
        rapikanAngkaTerbit();

        // Set checked status pada kategori checkboxes
        const catIds = Array.isArray(data.category_ids) ? data.category_ids.map(Number) : (data.category_id ? [Number(data.category_id)] : []);
        document.querySelectorAll('.edit-category-checkbox').forEach(cb => {
            cb.checked = catIds.includes(Number(cb.value));
        });

        // Set pilihan tunggal Jenis Postingan sesuai jenis artikel
        const jenisTerpilih = data.jenis || 'berita';
        document.querySelectorAll('.edit-jenis-radio').forEach(r => {
            r.checked = r.value === jenisTerpilih;
        });

        const previewImg = document.getElementById('edit-featured-preview-img');
        if (data.featured_image_url) {
            previewImg.src = data.featured_image_url;
            previewImg.style.display = 'block';
        } else {
            previewImg.src = '{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}';
        }

        const viewport = document.getElementById('modalEditScrollViewport');
        if (viewport) viewport.scrollTop = 0;

        document.getElementById('modalEditBerita').style.display = 'flex';

        setTimeout(() => {
            if (window.updateModalScrollpad) window.updateModalScrollpad();
        }, 50);
    }

    function closeEditModal() {
        document.getElementById('modalEditBerita').style.display = 'none';
        currentEditArticle = null;
    }

    /**
     * Inisialisasi Custom Scrollpad untuk Modal Edit Berita (Sama seperti dashboard role Admin)
     */
    function initModalScrollpad() {
        const viewport = document.getElementById('modalEditScrollViewport');
        const track = document.getElementById('modalScrollpadTrack');
        const thumb = document.getElementById('modalScrollpadThumb');
        const upBtn = document.getElementById('modalScrollUpBtn');
        const downBtn = document.getElementById('modalScrollDownBtn');

        if (!viewport || !track || !thumb) return;

        function updateThumb() {
            const scrollHeight = viewport.scrollHeight;
            const clientHeight = viewport.clientHeight;
            const scrollTop = viewport.scrollTop;
            const trackHeight = track.clientHeight;

            if (trackHeight <= 0) return;

            if (scrollHeight <= clientHeight) {
                thumb.style.height = (trackHeight - 4) + 'px';
                thumb.style.top = '2px';
                return;
            }

            const thumbHeight = Math.max(30, Math.floor((clientHeight / scrollHeight) * trackHeight));
            const maxScrollTop = scrollHeight - clientHeight;
            const maxThumbTop = trackHeight - thumbHeight;
            const thumbTop = Math.min(maxThumbTop, Math.max(0, (scrollTop / maxScrollTop) * maxThumbTop));

            thumb.style.height = thumbHeight + 'px';
            thumb.style.top = thumbTop + 'px';
        }

        viewport.addEventListener('scroll', updateThumb);

        if (upBtn) {
            upBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: -60, behavior: 'smooth' });
            });
        }

        if (downBtn) {
            downBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: 60, behavior: 'smooth' });
            });
        }

        track.addEventListener('click', function(e) {
            if (e.target === thumb) return;
            const trackRect = track.getBoundingClientRect();
            const clickY = e.clientY - trackRect.top;
            const trackH = track.clientHeight;
            const scrollRatio = clickY / trackH;
            viewport.scrollTop = scrollRatio * (viewport.scrollHeight - viewport.clientHeight);
        });

        let isDragging = false;
        let startY = 0;
        let startScrollTop = 0;

        thumb.addEventListener('mousedown', function(e) {
            isDragging = true;
            startY = e.clientY;
            startScrollTop = viewport.scrollTop;
            document.body.style.userSelect = 'none';
        });

        window.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            const deltaY = e.clientY - startY;
            const trackH = track.clientHeight;
            const thumbH = thumb.clientHeight;
            const scrollableTrackHeight = trackH - thumbH;
            if (scrollableTrackHeight <= 0) return;

            const scrollRatio = deltaY / scrollableTrackHeight;
            const scrollDelta = scrollRatio * (viewport.scrollHeight - viewport.clientHeight);
            viewport.scrollTop = startScrollTop + scrollDelta;
        });

        window.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                document.body.style.userSelect = '';
            }
        });

        window.updateModalScrollpad = updateThumb;
    }

    document.addEventListener('DOMContentLoaded', initModalScrollpad);
    initModalScrollpad();

    /**
     * Inisialisasi Custom Scrollpad untuk Tabel Postingan Berita Author
     * (Sama persis dengan Dashboard Admin dan Editor)
     */
    function initAuthorTableScrollpad() {
        const viewport = document.getElementById('authorTableScrollViewport');
        const track = document.getElementById('authorTableScrollpadTrack');
        const thumb = document.getElementById('authorTableScrollpadThumb');
        const upBtn = document.getElementById('authorTableScrollUpBtn');
        const downBtn = document.getElementById('authorTableScrollDownBtn');

        if (!viewport || !track || !thumb) return;

        function updateThumb() {
            const scrollHeight = viewport.scrollHeight;
            const clientHeight = viewport.clientHeight;
            const scrollTop = viewport.scrollTop;
            const trackHeight = track.clientHeight;

            if (trackHeight <= 0) return;

            if (scrollHeight <= clientHeight) {
                thumb.style.height = (trackHeight - 4) + 'px';
                thumb.style.top = '2px';
                return;
            }

            const thumbHeight = Math.max(30, Math.floor((clientHeight / scrollHeight) * trackHeight));
            const maxScrollTop = scrollHeight - clientHeight;
            const maxThumbTop = trackHeight - thumbHeight;
            const thumbTop = Math.min(maxThumbTop, Math.max(0, (scrollTop / maxScrollTop) * maxThumbTop));

            thumb.style.height = thumbHeight + 'px';
            thumb.style.top = thumbTop + 'px';
        }

        viewport.addEventListener('scroll', updateThumb);
        window.addEventListener('resize', updateThumb);

        if (upBtn) {
            upBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: -80, behavior: 'smooth' });
            });
        }

        if (downBtn) {
            downBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: 80, behavior: 'smooth' });
            });
        }

        track.addEventListener('click', function(e) {
            if (e.target === thumb) return;
            const trackRect = track.getBoundingClientRect();
            const clickY = e.clientY - trackRect.top;
            const trackH = track.clientHeight;
            const scrollRatio = clickY / trackH;
            viewport.scrollTop = scrollRatio * (viewport.scrollHeight - viewport.clientHeight);
        });

        let isDragging = false;
        let startY = 0;
        let startScrollTop = 0;

        thumb.addEventListener('mousedown', function(e) {
            isDragging = true;
            startY = e.clientY;
            startScrollTop = viewport.scrollTop;
            document.body.style.userSelect = 'none';
        });

        window.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            const deltaY = e.clientY - startY;
            const trackH = track.clientHeight;
            const thumbH = thumb.clientHeight;
            const scrollableTrackHeight = trackH - thumbH;
            if (scrollableTrackHeight <= 0) return;

            const scrollRatio = deltaY / scrollableTrackHeight;
            const scrollDelta = scrollRatio * (viewport.scrollHeight - viewport.clientHeight);
            viewport.scrollTop = startScrollTop + scrollDelta;
        });

        window.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                document.body.style.userSelect = '';
            }
        });

        window.updateAuthorTableScrollpad = updateThumb;
        setTimeout(updateThumb, 100);
    }

    document.addEventListener('DOMContentLoaded', initAuthorTableScrollpad);
    initAuthorTableScrollpad();

    /**
     * Auto generate slug dari title
     */
    document.getElementById('edit-title')?.addEventListener('input', function() {
        const slugInput = document.getElementById('edit-slug');
        if (slugInput) {
            slugInput.value = slugDariJudul();
        }
        terapkanAltDariJudul();
    });

    document.getElementById('mediaAltText')?.addEventListener('input', function () {
        altDitulisTangan = true;
    });

    /**
     * Kotak angka Kapan Terbit diketik manual, jadi hanya digit yang diterima dan
     * jam/menit/tanggal dirapikan ke dua digit (ketik 1 menjadi 01).
     */
    const namaBulanTerbit = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function updateKapanTerbitPreview() {
        const preview = document.getElementById('labelKapanTerbitPreview');
        if (!preview) return;
        const b = Number(document.getElementById('edit-bulan')?.value);
        const t = Number(document.getElementById('edit-tanggal')?.value);
        const y = Number(document.getElementById('edit-tahun')?.value);
        const j = String(document.getElementById('edit-jam')?.value || '00').padStart(2, '0');
        const m = String(document.getElementById('edit-menit')?.value || '00').padStart(2, '0');
        if (b >= 1 && b <= 12 && t >= 1 && t <= 31 && y >= 1900) {
            preview.textContent = `${t} ${namaBulanTerbit[b - 1]} ${y} • ${j}:${m} WITA`;
        } else {
            preview.textContent = '';
        }
    }

    document.getElementById('btnAturTanggalTerbit')?.addEventListener('click', function () {
        if (typeof window.openCustomDatePicker !== 'function') return;
        window.openCustomDatePicker({
            title: 'Atur Tanggal Terbit',
            year: Number(document.getElementById('edit-tahun')?.value) || new Date().getFullYear(),
            month: Number(document.getElementById('edit-bulan')?.value) || (new Date().getMonth() + 1),
            day: Number(document.getElementById('edit-tanggal')?.value) || new Date().getDate(),
            onConfirm: function ({ year, month, day }) {
                document.getElementById('edit-tahun').value = String(year);
                document.getElementById('edit-bulan').value = String(month);
                document.getElementById('edit-tanggal').value = String(day).padStart(2, '0');
                updateKapanTerbitPreview();
            },
        });
    });

    document.getElementById('btnAturWaktuRilis')?.addEventListener('click', function () {
        if (typeof window.openCustomTimePicker !== 'function') return;
        window.openCustomTimePicker({
            title: 'Atur Waktu Rilis',
            hour24: document.getElementById('edit-jam')?.value,
            minute: document.getElementById('edit-menit')?.value,
            onConfirm: function ({ hour24, minute }) {
                document.getElementById('edit-jam').value = String(hour24).padStart(2, '0');
                document.getElementById('edit-menit').value = String(minute).padStart(2, '0');
                updateKapanTerbitPreview();
            },
        });
    });

    function rapikanAngkaTerbit() {
        document.querySelectorAll('#formEditBerita [data-max]').forEach(function (input) {
            input.value = input.value.replace(/\D/g, '').slice(0, input.maxLength);
            if (input.value === '') return;

            const angka = Math.min(Number(input.dataset.max), Math.max(Number(input.dataset.min), Number(input.value)));
            input.value = String(angka).padStart(Number(input.dataset.pad || 0), '0');
        });
        updateKapanTerbitPreview();
    }

    document.querySelectorAll('#formEditBerita [data-max]').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, this.maxLength);
        });

        input.addEventListener('blur', rapikanAngkaTerbit);
    });

    /**
     * Submit Edit Berita via AJAX
     */
    function submitEditBerita(e) {
        e.preventDefault();
        rapikanAngkaTerbit();
        const articleId = document.getElementById('edit-article-id').value;
        const submitBtn = document.getElementById('btn-save-edit');
        submitBtn.disabled = true;
        submitBtn.innerText = 'Menyimpan...';

        const form = document.getElementById('formEditBerita');
        const formData = new FormData(form);

        fetch(`/author/articles/${articleId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Terapkan Perubahan';
            if (data.success) {
                closeEditModal();
                window.location.reload();
            } else {
                alert('Gagal menyimpan perubahan: ' + (data.message || 'Terjadi kesalahan'));
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Terapkan Perubahan';
            console.error(err);
            window.location.reload();
        });
    }

    /**
     * Buka Modal Hapus Berita
     */
    function bukaModalHapusBerita(articleId, articleTitle) {
        const modal = document.getElementById('modalHapusBerita');
        const form = document.getElementById('formHapusBerita');
        const titleEl = document.getElementById('hapus_article_title');
        if (form) form.action = `/author/articles/${articleId}`;
        if (titleEl) titleEl.textContent = articleTitle;
        if (modal) modal.style.display = 'flex';
    }

    /**
     * Buka Modal Duplikasi Berita
     */
    function bukaModalDuplikasi(articleId, articleTitle) {
        const modal = document.getElementById('modalKonfirmasiDuplikasi');
        const form = document.getElementById('formDuplikasiBerita');
        const titleEl = document.getElementById('duplikasi_article_title');
        if (form) form.action = `/author/articles/${articleId}/duplicate`;
        if (titleEl) titleEl.textContent = articleTitle;
        if (modal) modal.style.display = 'flex';
    }

    /**
     * Hapus Gambar Unggulan di dalam Modal Edit (Tampilkan Modal Konfirmasi)
     */
    function removeFeaturedImageInModal() {
        const modal = document.getElementById('modalKonfirmasiHapusGambar');
        if (modal) modal.style.display = 'flex';
    }

    /**
     * Eksekusi Lepas Gambar Unggulan dari Modal Edit
     */
    function eksekusiHapusGambarModal() {
        document.getElementById('edit-featured-image-val').value = '';
        document.getElementById('edit-featured-preview-img').src = '{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}';
        const modal = document.getElementById('modalKonfirmasiHapusGambar');
        if (modal) modal.style.display = 'none';
    }

    /**
     * Hapus Gambar Unggulan Langsung dari Table Row
     */
    function deleteFeaturedImageDirect(articleId) {
        if (!confirm('Apakah Anda yakin ingin menghapus gambar unggulan untuk berita ini?')) return;

        fetch(`/author/articles/${articleId}/image`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const img = document.getElementById(`thumb-img-${articleId}`);
                if (img && img.tagName === 'IMG') img.src = '{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}';
                alert('Gambar unggulan berhasil dihapus.');
            }
        })
        .catch(err => console.error(err));
    }

    /**
     * Buka Modal Pustaka Media dari Modal Edit
     */
    function openMediaModalFromEdit() {
        targetContext = 'edit_modal';
        altDitulisTangan = false;
        selectedMediaId = null;
        sinkronTombolHapusMedia();
        document.getElementById('modalGambarUnggulan').style.display = 'flex';
        loadMediaList(
            document.getElementById('filterMediaTanggal').value,
            document.getElementById('filterMediaBulan').value,
            document.getElementById('filterMediaTahun').value,
            document.getElementById('edit-featured-image-val').value
        );
    }

    /**
     * Buka Modal Pustaka Media langsung dari Table (Atur Ulang Gambar)
     */
    function openMediaModalForArticle(articleId) {
        targetContext = 'direct_article';
        directArticleId = articleId;
        selectedMediaId = null;
        sinkronTombolHapusMedia();
        document.getElementById('modalGambarUnggulan').style.display = 'flex';
        loadMediaList();
    }

    function closeMediaModal() {
        document.getElementById('modalGambarUnggulan').style.display = 'none';
    }

    /**
     * Tombol hapus hanya aktif selama ada berkas yang sedang dipratinjau.
     */
    function sinkronTombolHapusMedia() {
        const tombol = document.getElementById('btnHapusMediaPustaka');
        if (tombol) tombol.disabled = !selectedMediaId;
    }

    /**
     * Buka konfirmasi sebelum membuang berkas yang sedang dipilih dari Pustaka Media.
     */
    function hapusMediaPustaka() {
        if (!selectedMediaId) return;

        const elNama = document.getElementById('hapusPustakaNamaBerkas');
        if (elNama) elNama.innerText =
            (selectedMediaPath || '-').split('/').pop();
        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
    }

    /**
     * Buang berkas yang sedang dipilih dari Pustaka Media. Berkasnya di folder
     * storage sengaja tidak ikut dihapus, jadi berita yang sudah memakai gambar
     * itu tidak rusak.
     */
    function eksekusiHapusMediaPustaka() {
        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'none';

        if (!selectedMediaId) return;

        fetch(`/author/media/${selectedMediaId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) throw new Error(data.message || 'permintaan ditolak');

            selectedMediaId = null;
            selectedMediaPath = null;
            selectedMediaUrl = null;
            sinkronTombolHapusMedia();
            loadMediaList();
        })
        .catch(err => alert('Gagal menghapus dari pustaka media: ' + err.message));
    }

    /**
     * Muat Daftar Pustaka Media (AJAX) - Grid 4 Kolom Persis Mockup
     */
    function loadMediaList(tanggal = null, bulan = null, tahun = null, preSelectPath = null) {
        const grid = document.getElementById('mediaGrid');
        if (!grid) return;

        let skeletonGridHtml = '';
        for (let i = 0; i < 8; i++) {
            skeletonGridHtml += `
                <div class="media-thumb-item media-thumb-skeleton">
                    <div class="media-thumb-skeleton-box media-skeleton-shimmer"></div>
                    <div class="media-thumb-skeleton-bar media-skeleton-shimmer"></div>
                </div>
            `;
        }
        grid.innerHTML = skeletonGridHtml;

        const skel = document.getElementById('mediaPreviewSkeleton');
        const empty = document.getElementById('mediaPreviewEmpty');
        const img = document.getElementById('mediaSidebarPreviewImg');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');
        const secAksi = document.getElementById('sectionAksiMedia');
        const panel = document.querySelector('.media-sidebar-panel');

        if (skel) skel.style.display = 'flex';
        if (empty) empty.style.display = 'none';
        if (img) img.style.display = 'none';
        if (secTambahan) secTambahan.style.display = 'none';
        if (secAksi) secAksi.style.display = 'none';
        if (panel) {
            panel.classList.remove('has-selection');
            panel.style.overflowY = 'hidden';
            panel.scrollTop = 0;
        }

        const tglVal = tanggal ?? document.getElementById('filterMediaTanggal').value;
        const blnVal = bulan ?? document.getElementById('filterMediaBulan').value;
        const thnVal = tahun ?? document.getElementById('filterMediaTahun').value;

        const params = new URLSearchParams({
            tanggal: tglVal,
            bulan: blnVal,
            tahun: thnVal
        });

        fetch(`/author/media?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(res => {
            if (skel) skel.style.display = 'none';
            if (!res.data || res.data.length === 0) {
                grid.innerHTML = '<div class="p-4 small text-muted text-center" style="grid-column: 1 / -1;">Belum ada berkas media. Silakan unggah gambar di tab Unggah Gambar.</div>';
                updateSidebarPreview(null);
                return;
            }

            grid.innerHTML = '';
            let activeItem = null;

            res.data.forEach((item, index) => {
                const isMatch = Boolean(preSelectPath) && (item.file_path === preSelectPath || item.file_url === preSelectPath);
                if (isMatch && !activeItem) {
                    activeItem = item;
                }

                const thumb = document.createElement('div');
                thumb.className = `media-thumb-item ${isMatch ? 'selected' : ''}`;
                thumb.dataset.path = item.file_path;
                thumb.dataset.url = item.file_url;
                thumb.dataset.name = item.file_name;

                let usedBadgeHtml = '';
                if (item.used_in_article) {
                    usedBadgeHtml = `<div class="media-used-overlay">${item.used_in_article}</div>`;
                }

                thumb.innerHTML = `
                    <img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">
                    ${usedBadgeHtml}
                    <div class="media-selected-badge" style="display: ${isMatch ? 'flex' : 'none'};">
                        <i class="fa-solid fa-check"></i>
                    </div>
                `;

                thumb.addEventListener('click', function () {
                    document.querySelectorAll('.media-thumb-item').forEach(el => {
                        el.classList.remove('selected');
                        const b = el.querySelector('.media-selected-badge');
                        if (b) b.style.display = 'none';
                    });

                    this.classList.add('selected');
                    const b = this.querySelector('.media-selected-badge');
                    if (b) b.style.display = 'flex';

                    selectedMediaPath = item.file_path;
                    selectedMediaUrl = item.file_url;
                    selectedMediaId = item.id;
                    sinkronTombolHapusMedia();
                    updateSidebarPreview(item.file_url);
                });

                grid.appendChild(thumb);
            });

            if (activeItem) {
                selectedMediaPath = activeItem.file_path;
                selectedMediaUrl = activeItem.file_url;
                selectedMediaId = activeItem.id;
                sinkronTombolHapusMedia();
                updateSidebarPreview(activeItem.file_url);
            } else {
                selectedMediaPath = null;
                selectedMediaUrl = null;
                selectedMediaId = null;
                sinkronTombolHapusMedia();
                updateSidebarPreview(null);
            }
        })
        .catch(err => {
            console.error(err);
            if (skel) skel.style.display = 'none';
            grid.innerHTML = '<div class="p-4 text-danger small">Gagal memuat pustaka media.</div>';
            updateSidebarPreview(null);
        });
    }

    /**
     * Update Preview Gambar di Sidebar Kanan Modal
     */
    function updateSidebarPreview(imageUrl) {
        const img = document.getElementById('mediaSidebarPreviewImg');
        const empty = document.getElementById('mediaPreviewEmpty');
        const skel = document.getElementById('mediaPreviewSkeleton');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');
        const secAksi = document.getElementById('sectionAksiMedia');
        const panel = document.querySelector('.media-sidebar-panel');

        if (skel) skel.style.display = 'none';

        if (imageUrl) {
            img.src = imageUrl;
            img.style.display = 'block';
            empty.style.display = 'none';
            if (secTambahan) secTambahan.style.display = 'block';
            if (secAksi) secAksi.style.display = 'block';
            if (panel) {
                panel.classList.add('has-selection');
                panel.style.overflowY = 'auto';
            }
        } else {
            img.src = '';
            img.style.display = 'none';
            empty.style.display = 'flex';
            if (secTambahan) secTambahan.style.display = 'none';
            if (secAksi) secAksi.style.display = 'none';
            if (panel) {
                panel.classList.remove('has-selection');
                panel.style.overflowY = 'hidden';
                panel.scrollTop = 0;
            }
        }

        terapkanAltDariJudul();
    }

    /**
     * Slug judul berita: "Penangkapan Pengedar Narkoba" -> "penangkapan-pengedar-narkoba".
     */
    function slugDariJudul() {
        return (document.getElementById('edit-title')?.value || '')
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function terapkanAltDariJudul() {
        const altInput = document.getElementById('mediaAltText');
        if (!altInput || altDitulisTangan) return;
        altInput.value = slugDariJudul();
    }

    /**
     * Terapkan Media Terpilih
     */
    function applySelectedMedia() {
        if (!selectedMediaPath) {
            alert('Silakan pilih salah satu gambar dari pustaka terlebih dahulu.');
            return;
        }

        if (targetContext === 'edit_modal') {
            document.getElementById('edit-featured-image-val').value = selectedMediaPath;
            const previewImg = document.getElementById('edit-featured-preview-img');
            if (previewImg) {
                previewImg.src = selectedMediaUrl || selectedMediaPath;
                previewImg.style.display = 'block';
            }
            closeMediaModal();
        } else if (targetContext === 'direct_article' && directArticleId) {
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('featured_image', selectedMediaPath);

            fetch(`/author/articles/${directArticleId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                closeMediaModal();
                const img = document.getElementById(`thumb-img-${directArticleId}`);
                if (img) img.src = selectedMediaUrl || selectedMediaPath;
                window.location.reload();
            })
            .catch(err => {
                closeMediaModal();
                window.location.reload();
            });
        }
    }

    /**
     * Switch Tabs di Modal Media
     */
    function switchMediaTab(tab) {
        const tabPustaka = document.getElementById('tabBtnPustakaMedia');
        const tabUnggah = document.getElementById('tabBtnUnggahGambar');
        const panePustaka = document.getElementById('tabPustakaMedia');
        const paneUnggah = document.getElementById('tabUnggahGambar');

        if (tab === 'pustaka') {
            tabPustaka.classList.add('active');
            tabUnggah.classList.remove('active');
            panePustaka.style.display = 'flex';
            paneUnggah.style.display = 'none';
            loadMediaList();
        } else {
            tabUnggah.classList.add('active');
            tabPustaka.classList.remove('active');
            panePustaka.style.display = 'none';
            paneUnggah.style.display = 'flex';
        }
    }

    /**
     * Handle Media Upload AJAX (multi-berkas, maks 10, sama seperti modal slider editor)
     */
    function handleMediaUpload(filesList) {
        if (!filesList || filesList.length === 0) return;

        if (filesList.length > 10) {
            alert('Anda hanya dapat mengunggah maksimal 10 berkas sekaligus.');
            return;
        }

        for (let i = 0; i < filesList.length; i++) {
            if (filesList[i].size > 20 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 20 MB per berkas.');
                return;
            }
        }

        const formData = new FormData();
        for (let i = 0; i < filesList.length; i++) {
            formData.append('files[]', filesList[i]);
        }
        formData.append('alt_text', filesList[0].name);

        switchMediaTab('pustaka');

        const skel = document.getElementById('mediaPreviewSkeleton');
        const empty = document.getElementById('mediaPreviewEmpty');
        const img = document.getElementById('mediaSidebarPreviewImg');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');
        const secAksi = document.getElementById('sectionAksiMedia');
        const panel = document.querySelector('.media-sidebar-panel');
        if (skel) skel.style.display = 'flex';
        if (empty) empty.style.display = 'none';
        if (img) img.style.display = 'none';
        if (secTambahan) secTambahan.style.display = 'none';
        if (secAksi) secAksi.style.display = 'none';
        if (panel) {
            panel.classList.remove('has-selection');
            panel.style.overflowY = 'hidden';
            panel.scrollTop = 0;
        }

        const grid = document.getElementById('mediaGrid');
        const existingCard = document.getElementById('mediaUploadingCard');
        if (existingCard) existingCard.remove();
        if (grid) {
            const loadingOrEmpty = grid.querySelector('.text-muted, #mediaLoadingIndicator');
            if (loadingOrEmpty) loadingOrEmpty.remove();
        }

        const firstFile = filesList[0];
        const uploadTitle = filesList.length > 1
            ? `${filesList.length} berkas diunggah...`
            : (firstFile ? firstFile.name : 'Mengunggah...');

        const uploadCard = document.createElement('div');
        uploadCard.id = 'mediaUploadingCard';
        uploadCard.className = 'media-thumb-item media-thumb-uploading';
        uploadCard.innerHTML = `
            <i class="fa-solid fa-cloud-arrow-up fa-bounce media-thumb-upload-spinner"></i>
            <span class="media-thumb-upload-title" title="${uploadTitle}">${uploadTitle}</span>
            <div class="media-thumb-upload-progress">
                <div class="media-thumb-upload-bar" id="thumbUploadBar" style="width: 0%;"></div>
            </div>
            <span class="media-thumb-upload-percent" id="thumbUploadPercent">0%</span>
        `;
        if (grid) grid.prepend(uploadCard);

        const progBar = document.getElementById('uploadProgressBar');
        const fill = document.getElementById('uploadBarFill');
        if (progBar) progBar.style.display = 'block';
        if (fill) fill.style.width = '10%';

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/author/media/upload', true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                const percent = Math.min(98, Math.round((e.loaded / e.total) * 100));
                const thumbBar = document.getElementById('thumbUploadBar');
                const thumbTxt = document.getElementById('thumbUploadPercent');
                if (thumbBar) thumbBar.style.width = percent + '%';
                if (thumbTxt) thumbTxt.textContent = percent + '%';
                if (fill) fill.style.width = percent + '%';
            }
        };

        xhr.onload = function () {
            const thumbBar = document.getElementById('thumbUploadBar');
            const thumbTxt = document.getElementById('thumbUploadPercent');
            if (thumbBar) thumbBar.style.width = '100%';
            if (thumbTxt) thumbTxt.textContent = '100%';
            if (fill) fill.style.width = '100%';

            let data = null;
            try {
                data = JSON.parse(xhr.responseText);
            } catch (err) {}

            setTimeout(() => {
                const card = document.getElementById('mediaUploadingCard');
                if (card) card.remove();
                if (progBar) progBar.style.display = 'none';
                if (fill) fill.style.width = '0%';

                if (xhr.status >= 200 && xhr.status < 300 && data && data.success && data.data && data.data.length > 0) {
                    loadMediaList(null, null, null, data.data[0].file_path);
                } else {
                    if (skel) skel.style.display = 'none';
                    if (empty) empty.style.display = 'flex';
                    alert((data && data.message) || 'Gagal mengunggah gambar.');
                }
            }, 400);
        };

        xhr.onerror = function () {
            const card = document.getElementById('mediaUploadingCard');
            if (card) card.remove();
            if (progBar) progBar.style.display = 'none';
            if (skel) skel.style.display = 'none';
            if (empty) empty.style.display = 'flex';
            alert('Terjadi kesalahan saat mengunggah gambar.');
        };

        xhr.send(formData);
    }

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditModal();
            closeMediaModal();
            const modals = ['modalHapusBerita', 'modalKonfirmasiDuplikasi', 'modalKonfirmasiHapusGambar', 'modalKonfirmasiHapusPustaka'];
            modals.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
        }
    });

    // Close on backdrop click
    document.querySelectorAll('.beranda-modal-backdrop, .author-modal-backdrop, .admin-modal-backdrop').forEach(function(backdrop) {
        backdrop.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
                closeMediaModal();
                this.style.display = 'none';
            }
        });
    });
</script>
@endsection
