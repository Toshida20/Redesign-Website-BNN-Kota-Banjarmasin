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

            <!-- Dropdown Kategori -->
            <div class="author-select-wrapper">
                <select name="kategori" class="author-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$selectedKategori === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Tanggal -->
            <div class="author-select-wrapper">
                <select name="tanggal" class="author-select">
                    <option value="">Semua Tanggal</option>
                    @foreach($tanggalList as $tgl)
                        <option value="{{ $tgl }}" {{ (string)$selectedTanggal === (string)$tgl ? 'selected' : '' }}>
                            {{ $tgl }}
                        </option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Bulan -->
            <div class="author-select-wrapper">
                <select name="bulan" class="author-select">
                    <option value="">Semua Bulan</option>
                    @foreach($bulanList as $num => $namaBulan)
                        <option value="{{ $num }}" {{ (string)$selectedBulan === (string)$num ? 'selected' : '' }}>
                            {{ $namaBulan }}
                        </option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <!-- Dropdown Tahun -->
            <div class="author-select-wrapper">
                <select name="tahun" class="author-select">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $thn)
                        <option value="{{ $thn }}" {{ (string)$selectedTahun === (string)$thn ? 'selected' : '' }}>
                            {{ $thn }}
                        </option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down author-select-icon"></i>
            </div>

            <button type="submit" class="author-btn-saring">
                Saring
            </button>
        </form>

        <!-- Pagination Controls -->
        <div class="author-pagination-wrapper">
            <span class="author-page-count">{{ $articles->total() }} Berita</span>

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
                            $publishedDate = $article->published_at ? \Carbon\Carbon::parse($article->published_at) : \Carbon\Carbon::parse($article->created_at);
                            $isPublished = $article->status === 'published';
                            $statusText = $isPublished ? 'Terbit' : ($article->status === 'draft' ? 'Draf' : 'Arsip');
                            $pillStatus = $isPublished ? 'is-terbit' : ($article->status === 'draft' ? 'is-draf' : 'is-arsip');
                            $catId = $article->categories->first()->id ?? '';
                            $featuredImg = \App\Http\Controllers\BeritaController::gambarUtama($article);
                            // Thumbnail berita video = bingkai pertama videonya.
                            $thumbVideo = $article->featured_video
                                ? \App\Http\Controllers\BeritaController::videoUtama($article)
                                : null;
                            $labelJenis = $jenisList[$article->jenis] ?? 'Berita';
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
                        @endphp
                        <tr id="article-row-{{ $article->id }}">
                            <!-- Judul Berita + Aksi dropdown (muncul saat kursor menyentuh baris) -->
                            <td class="col-judul">
                                <div class="author-title-block">
                                    <div class="author-title-row">
                                        <a href="{{ route('author.articles.edit', $article->id) }}" class="author-article-title">
                                            {{ $article->title }}
                                        </a>
                                        @if(($article->notes_count ?? 0) > 0)
                                            <span class="catatan-baru-badge" title="{{ $article->notes_count }} catatan belum selesai direvisi">
                                                <span class="catatan-baru-angka">{{ $article->notes_count }}</span>
                                                <span class="catatan-baru-teks">Catatan Baru</span>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="author-row-actions">
                                        <a href="{{ route('author.articles.edit', $article->id) }}">Edit Berita</a>
                                        <span class="author-row-action-sep">|</span>
                                        <a href="javascript:void(0)" onclick="openEditModal({{ $editPayload }})">Edit Cepat Berita</a>
                                        <span class="author-row-action-sep">|</span>
                                        <a href="{{ \App\Http\Controllers\BeritaController::detailUrl($article) }}?lihat=1">Lihat</a>
                                        <span class="author-row-action-sep">|</span>
                                        <form action="{{ route('author.articles.duplicate', $article->id) }}" method="POST" class="author-row-action-form" onsubmit="return confirm('Apakah Anda ingin menduplikasi artikel berita ini?')">
                                            @csrf
                                            <button type="submit">Duplikasi</button>
                                        </form>
                                        <span class="author-row-action-sep">|</span>
                                        <form action="{{ route('author.articles.destroy', $article->id) }}" method="POST" class="author-row-action-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-danger">Hapus Berita</button>
                                        </form>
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
                                    @forelse($article->categories as $cat)
                                        <span class="author-category-badge cat-{{ (($cat->id - 1) % 10) + 1 }}">{{ $cat->name }}</span>
                                    @empty
                                        <span class="author-category-badge cat-1">Bidang Umum</span>
                                    @endforelse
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
                                <div class="author-thumb-wrapper" id="thumb-container-{{ $article->id }}">
                                    @if($thumbVideo)
                                        {{-- #t=0.1: bingkai pertama, bukan kotak kosong --}}
                                        <video src="{{ $thumbVideo }}#t=0.1" muted playsinline preload="metadata"
                                               class="author-thumb-img author-thumb-video"
                                               id="thumb-img-{{ $article->id }}"
                                               aria-label="Cuplikan video {{ $article->title }}"></video>
                                    @else
                                        <img src="{{ $featuredImg }}" alt="{{ $article->title }}" class="author-thumb-img" id="thumb-img-{{ $article->id }}">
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
    <div class="author-modal-container modal-edit-container">
        <!-- Header -->
        <div class="author-modal-header">
            <h2 class="author-modal-title">Edit Cepat Berita</h2>
            <button type="button" class="author-modal-close-btn" onclick="closeEditModal()">&times;</button>
        </div>

        <!-- Form Body -->
        <form id="formEditBerita" onsubmit="submitEditBerita(event)" class="author-modal-form">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-article-id">
            <input type="hidden" id="edit-featured-image-val" name="featured_image">

            <!-- Middle Row: Scrollable Viewport + Scrollpad -->
            <div class="modal-edit-middle-row">
                <div class="author-modal-body" id="modalEditScrollViewport">
                    <!-- Judul Berita -->
                    <div class="author-form-group">
                        <label class="author-form-label" for="edit-title">Judul Berita</label>
                        <input type="text" id="edit-title" name="title" class="author-form-control" required>
                    </div>

                    <!-- Slug -->
                    <div class="author-form-group">
                        <label class="author-form-label" for="edit-slug">Slug</label>
                        <input type="text" id="edit-slug" name="slug" class="author-form-control" required>
                    </div>

                    <!-- Kapan Terbit -->
                    <div class="author-form-group">
                        <label class="author-form-label">Kapan Terbit</label>
                        <div class="author-publish-datetime-row">
                            <!-- Dropdown Bulan -->
                            <div class="author-inline-select-wrapper">
                                <select id="edit-bulan" name="bulan" class="author-inline-select">
                                    @foreach($bulanList as $num => $namaBulan)
                                        <option value="{{ $num }}">{{ $namaBulan }}</option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down author-select-icon"></i>
                            </div>

                            <!-- Input Tanggal -->
                            <input type="text" id="edit-tanggal" name="tanggal" inputmode="numeric" autocomplete="off" maxlength="2" data-min="1" data-max="31" data-pad="2" class="author-inline-input input-day" placeholder="Tgl">

                            <!-- Input Tahun -->
                            <input type="text" id="edit-tahun" name="tahun" inputmode="numeric" autocomplete="off" maxlength="4" data-min="2000" data-max="2107" class="author-inline-input input-year" placeholder="Tahun">

                            <span class="author-time-label">Pada Pukul</span>

                            <!-- Jam : Menit -->
                            <input type="text" id="edit-jam" name="jam" inputmode="numeric" autocomplete="off" maxlength="2" data-min="0" data-max="23" data-pad="2" class="author-inline-input input-time" placeholder="00">
                            <span class="author-time-separator">:</span>
                            <input type="text" id="edit-menit" name="menit" inputmode="numeric" autocomplete="off" maxlength="2" data-min="0" data-max="59" data-pad="2" class="author-inline-input input-time" placeholder="00">

                            <!-- Zona Waktu -->
                            <div class="author-inline-select-wrapper input-tz-wrapper">
                                <select class="author-inline-select" disabled>
                                    <option selected>WITA</option>
                                </select>
                                <i class="fa-solid fa-chevron-down author-select-icon"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="author-form-group">
                        <label class="author-form-label" for="edit-status">Status</label>
                        <div class="author-select-wrapper author-status-wrapper">
                            <select id="edit-status" name="status" class="author-select">
                                <option value="terbit">Terbit</option>
                                <option value="draft">Draft</option>
                                <option value="arsip">Arsip</option>
                            </select>
                            <i class="fa-solid fa-chevron-down author-select-icon"></i>
                        </div>
                    </div>

                    <!-- Gambar Unggulan Row -->
                    <div class="author-featured-section-row">
                        <!-- Left: Preview -->
                        <div class="author-featured-col-left">
                            <label class="author-form-label">Gambar Unggulan</label>
                            <div class="author-featured-preview-box">
                                <img id="edit-featured-preview-img" src="{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}" alt="Preview">
                            </div>
                        </div>

                        <!-- Right: Actions -->
                        <div class="author-featured-col-right">
                            <label class="author-form-label">Aksi Gambar Unggulan</label>
                            <div class="author-featured-actions-list">
                                <a href="javascript:void(0)" class="author-action-link" onclick="openMediaModalFromEdit()">Ganti Gambar Unggulan</a>
                                <a href="javascript:void(0)" class="author-action-link link-remove" onclick="removeFeaturedImageInModal()">Hapus Gambar Unggulan</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pengaturan Jenis Postingan (pilihan tunggal, default Berita) -->
                    <div class="author-form-group author-category-section">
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
                    <div class="author-form-group author-category-section">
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
            <div class="author-modal-footer">
                <button type="submit" class="author-btn-apply" id="btn-save-edit">
                    Terapkan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL 2: GAMBAR UNGGULAN BERITA (PERSIS SEPERTI GAMBAR SLIDER HIGHLIGHT)
     ========================================================================= -->
<div id="modalGambarUnggulan" class="beranda-modal-backdrop" style="display: none;">
    <div class="slider-modal-container">
        <!-- Header Modal -->
        <div class="slider-modal-header">
            <h2 class="slider-modal-title">Gambar Unggulan Berita</h2>
            <button type="button" class="slider-modal-close" onclick="closeMediaModal()" aria-label="Tutup">&times;</button>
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
                        <button type="button" class="media-filter-btn" id="btnApplyFilterMedia" onclick="loadMediaList()">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid (4 Kolom Sesuai Mockup) -->
                    <div class="media-gallery-scroll" id="mediaGalleryContainer">
                        <div class="media-gallery-grid" id="mediaGrid">
                            <div class="text-muted p-4 small" id="mediaLoadingIndicator">
                                <i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka media...
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Pratinjau Gambar & Pengaturan Tambahan -->
                    <div class="media-sidebar-panel">
                        <!-- Pratinjau Gambar -->
                        <div class="media-sidebar-section">
                            <h4 class="media-sidebar-heading">Pratinjau Gambar</h4>
                            <div class="media-preview-box">
                                <img src="" alt="Pratinjau Gambar" id="mediaSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <div id="mediaPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-image"></i>
                                    <span>Pilih gambar dari daftar di sebelah kiri</span>
                                </div>
                            </div>
                        </div>

                        <!-- Buang berkas yang sedang dipilih dari Pustaka Media -->
                        <div class="media-sidebar-section">
                            <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" onclick="hapusMediaPustaka()" disabled>
                                <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Gambar</span>
                            </button>
                        </div>

                        <!-- Pengaturan Tambahan: Text Alt -->
                        <div class="media-sidebar-section">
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
                            <span class="slider-dropzone-footer-note">Ukuran berkas maksimal: 5 MB (JPG, PNG, WEBP, AVIF)</span>
                        </div>
                    </div>
                    <div id="uploadProgressBar" class="author-upload-progress" style="display: none; max-width: 860px; margin: 12px auto 0;">
                        <div class="author-progress-bar-fill" id="uploadBarFill" style="width: 0%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="slider-modal-footer">
            <button type="button" class="slider-btn-apply" id="btnApplyMedia" onclick="applySelectedMedia()">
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
            <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus gambar berikut dari Pustaka Media?</p>
            <p class="fw-bold text-dark fs-6 mb-0" id="hapusPustakaNamaBerkas">-</p>
            <p class="text-muted small mt-2 mb-0">
                Hanya datanya yang dilepas dari Pustaka Media; berkas aslinya tetap ada di folder proyek.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusPustaka">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="eksekusiHapusMediaPustaka()">Ya, Hapus Gambar</button>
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
    function rapikanAngkaTerbit() {
        document.querySelectorAll('#formEditBerita [data-max]').forEach(function (input) {
            input.value = input.value.replace(/\D/g, '').slice(0, input.maxLength);
            if (input.value === '') return;

            const angka = Math.min(Number(input.dataset.max), Math.max(Number(input.dataset.min), Number(input.value)));
            input.value = String(angka).padStart(Number(input.dataset.pad || 0), '0');
        });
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
     * Hapus Gambar Unggulan di dalam Modal Edit
     */
    function removeFeaturedImageInModal() {
        if (!confirm('Apakah Anda yakin ingin melepas gambar unggulan ini?')) return;
        document.getElementById('edit-featured-image-val').value = '';
        document.getElementById('edit-featured-preview-img').src = '{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}';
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

        document.getElementById('hapusPustakaNamaBerkas').innerText =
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

        grid.innerHTML = '<div class="p-4 small text-muted"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat berkas media...</div>';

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
            if (!res.data || res.data.length === 0) {
                grid.innerHTML = '<div class="p-4 small text-muted text-center" style="grid-column: 1 / -1;">Belum ada berkas media. Silakan unggah gambar di tab Unggah Gambar.</div>';
                updateSidebarPreview(null);
                return;
            }

            grid.innerHTML = '';
            let activeItem = null;

            res.data.forEach((item, index) => {
                const isMatch = (preSelectPath && (item.file_path === preSelectPath || item.file_url === preSelectPath)) || 
                                (!preSelectPath && index === 0);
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
            }
        })
        .catch(err => {
            console.error(err);
            grid.innerHTML = '<div class="p-4 text-danger small">Gagal memuat pustaka media.</div>';
        });
    }

    /**
     * Update Preview Gambar di Sidebar Kanan Modal
     */
    function updateSidebarPreview(imageUrl) {
        const img = document.getElementById('mediaSidebarPreviewImg');
        const empty = document.getElementById('mediaPreviewEmpty');

        if (imageUrl) {
            img.src = imageUrl;
            img.style.display = 'block';
            empty.style.display = 'none';
        } else {
            img.src = '';
            img.style.display = 'none';
            empty.style.display = 'flex';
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
            if (filesList[i].size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 5 MB per berkas.');
                return;
            }
        }

        const formData = new FormData();
        for (let i = 0; i < filesList.length; i++) {
            formData.append('files[]', filesList[i]);
        }
        formData.append('alt_text', filesList[0].name);

        const progBar = document.getElementById('uploadProgressBar');
        const fill = document.getElementById('uploadBarFill');
        progBar.style.display = 'block';
        fill.style.width = '45%';

        fetch('/author/media/upload', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            fill.style.width = '100%';
            setTimeout(() => {
                progBar.style.display = 'none';
                fill.style.width = '0%';
                if (res.success) {
                    switchMediaTab('pustaka');
                } else {
                    alert(res.message || 'Gagal mengunggah gambar.');
                }
            }, 400);
        })
        .catch(err => {
            progBar.style.display = 'none';
            alert('Terjadi kesalahan saat mengunggah gambar.');
            console.error(err);
        });
    }

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditModal();
            closeMediaModal();
        }
    });

    // Close on backdrop click
    document.querySelectorAll('.beranda-modal-backdrop, .author-modal-backdrop').forEach(function(backdrop) {
        backdrop.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
                closeMediaModal();
            }
        });
    });
</script>
@endsection
