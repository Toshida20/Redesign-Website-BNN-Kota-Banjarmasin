@extends('layouts.author')

@section('title', (isset($laporan) && $laporan) ? 'Sunting Laporan - Dashboard Author' : 'Tambahkan Laporan - Dashboard Author')

@section('content')
@php
    $modeSunting = isset($laporan) && $laporan;
    $labelStatus = ['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip'][$laporan->status ?? 'draft'] ?? 'Draf';
    $statusPrimer = ($laporan && $laporan->status === 'archived') ? 'archived' : 'published';
    $labelTombolPrimer = ($laporan && $laporan->status === 'published') ? 'Perbarui' : 'Terbitkan';
@endphp
<div class="author-create-wrapper">
    <div class="author-create-scroll-viewport" id="authorCreateScrollViewport">
    <form action="{{ $modeSunting ? route('author.birokrasi.update', $laporan->id) : route('author.birokrasi.store') }}" method="POST" id="formBirokrasi">
        @csrf
        @if($modeSunting)
            @method('PUT')
            <input type="hidden" name="slug" value="{{ old('slug', $laporan->slug) }}">
        @endif

        <div class="author-create-layout">
            <!-- Kolom Kiri: Form Utama Konten Laporan -->
            <div class="author-create-main">
                <div class="author-create-title-row">
                    @if($modeSunting)
                        <a href="{{ route('author.birokrasi.index') }}" class="admin-back-circle-btn" title="Kembali ke Semua Laporan">
                            <i class="fa-solid fa-circle-arrow-left"></i>
                        </a>
                    @endif
                    <h1 class="author-create-page-title">{{ $modeSunting ? 'Edit Laporan' : 'Tambahkan Laporan' }}</h1>
                </div>

                <!-- Notifikasi mengambang: mengikuti sistem alert tanggapan berita -->
                @if($errors->any() || session('success'))
                    <div class="notif-flash-layer" id="notifFlashLayer">
                        <div class="notif-flash-stack">
                            @if(session('success'))
                                <div class="notif-flash notif-sukses" role="status">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif
                            @if($errors->any())
                                <div class="notif-flash notif-gagal" role="alert">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $errors->first() }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Tambahkan Judul -->
                <div class="author-title-group">
                    <label for="article-title" class="author-input-heading">{{ $modeSunting ? 'Judul Laporan' : 'Tambahkan Judul' }}</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="article-title" 
                        class="author-title-input" 
                        placeholder="" 
                        value="{{ old('title', $laporan->title ?? '') }}"
                        required 
                        autocomplete="off"
                    >
                </div>

                <!-- Action Toolbar di atas Editor (Tambahkan File, Tambahkan Poster, Baca juga) -->
                <div class="author-editor-toolbar-top">
                    <button type="button" class="btn-editor-addon" onclick="openMediaForEditor()">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Tambahkan File</span>
                    </button>
                    <button type="button" class="btn-editor-addon" onclick="openMediaForPoster()">
                        <i class="fa-regular fa-image"></i>
                        <span>Tambahkan Poster</span>
                    </button>
                    <button type="button" class="btn-editor-addon" onclick="openBacaJugaPicker()">
                        <i class="fa-solid fa-link"></i>
                        <span>Baca juga</span>
                    </button>
                </div>

                <!-- Rich Text Editor TinyMCE Wrapper -->
                <div class="author-editor-wrapper">
                    <textarea name="content" id="article-editor">{{ old('content', $laporan->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- Kolom Kanan: Sidebar Widgets -->
            <div class="author-create-sidebar">
                <!-- WIDGET 1: Gambar Andalan -->
                <div class="author-widget-card" id="widgetGambarAndalan">
                    <div class="author-widget-header" onclick="toggleWidget('widgetGambarAndalan', event)">
                        <span class="author-widget-title">Gambar Andalan</span>
                        <div class="author-widget-toggle-icons">
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetGambarAndalan', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetGambarAndalan', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyGambarAndalan">
                        @php
                            $gambarAndalanLama = old('featured_image', $laporan->featured_image ?? null);
                        @endphp

                        <div id="paneGambarAndalan">
                            <input type="hidden" name="featured_image" id="featured_image_input" value="{{ $gambarAndalanLama }}">

                            <!-- State 1: Belum ada gambar dipilih — gambar unggulan bawaan yang terpakai -->
                            <div id="featuredImageEmptyState" class="featured-image-empty-state" @if($gambarAndalanLama) style="display: none;" @endif>
                                <div class="featured-image-preview-box">
                                    <img src="{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}" alt="Gambar unggulan bawaan">
                                </div>
                                <p class="author-galeri-hint">
                                    Belum ada gambar dipilih. Gambar unggulan bawaan otomatis dipakai sampai Anda memilih gambar sendiri.
                                </p>
                                <div class="featured-image-action-links">
                                    <button type="button" class="author-featured-btn" onclick="openMediaForFeaturedImage()">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>Tambahkan Gambar Andalan</span>
                                    </button>
                                </div>
                            </div>

                            <!-- State 2: Gambar telah dipilih -->
                            <div id="featuredImageSelectedState" class="featured-image-selected-state" @if(!$gambarAndalanLama) style="display: none;" @endif>
                                <div class="featured-image-preview-box">
                                    <img id="featuredPreviewImg" src="{{ $gambarAndalanLama ? asset(ltrim($gambarAndalanLama, '/')) : '' }}" alt="Pratinjau Gambar Andalan">
                                </div>
                                <div class="featured-image-action-links">
                                    <button type="button" class="author-featured-btn" onclick="openMediaForFeaturedImage()">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                        <span>Ganti Gambar</span>
                                    </button>
                                    <button type="button" class="author-featured-btn author-featured-btn-danger" onclick="removeFeaturedImage()">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus Gambar</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WIDGET 2: Jenis Laporan (pilihan tunggal, default Laporan) -->
                <div class="author-widget-card" id="widgetJenisLaporan">
                    <div class="author-widget-header" onclick="toggleWidget('widgetJenisLaporan', event)">
                        <span class="author-widget-title">Jenis Laporan</span>
                        <div class="author-widget-toggle-icons">
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetJenisLaporan', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetJenisLaporan', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyJenisLaporan">
                        <div class="author-widget-checklist">
                            @foreach($jenisList as $jenisKey => $jenisLabel)
                                <label class="author-checkbox-item" for="create-jenis-{{ $jenisKey }}">
                                    <input
                                        type="radio"
                                        name="jenis"
                                        value="{{ $jenisKey }}"
                                        id="create-jenis-{{ $jenisKey }}"
                                        class="author-checkbox-input js-jenis-laporan"
                                        @checked(old('jenis', $laporan->jenis ?? 'laporan') === $jenisKey)
                                    >
                                    <span class="author-checkbox-box author-radio-box">
                                        <span class="author-radio-dot"></span>
                                    </span>
                                    <span class="author-checkbox-text">{{ $jenisLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- WIDGET 3: Kategori -->
                <div class="author-widget-card" id="widgetKategori">
                    <div class="author-widget-header" onclick="toggleWidget('widgetKategori', event)">
                        <span class="author-widget-title">Kategori</span>
                        <div class="author-widget-toggle-icons">
                            <button type="button" class="btn-widget-action btn-widget-add" onclick="bukaModalKategori(event)" title="Tambah Kategori Baru">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetKategori', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetKategori', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyKategori">
                        <div class="author-widget-checklist">
                            @foreach($kategoris as $cat)
                                <label class="author-checkbox-item" for="create-cat-{{ $cat->id }}">
                                    <input
                                        type="checkbox"
                                        name="kategori[]"
                                        value="{{ $cat->id }}"
                                        id="create-cat-{{ $cat->id }}"
                                        class="author-checkbox-input"
                                        @checked(in_array((string) $cat->id, array_map('strval', (array) old('kategori', $laporan?->kategoris->pluck('kategori')->all() ?? [])), true))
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

                <!-- WIDGET 4: Terbitkan -->
                <div class="author-widget-card" id="widgetTerbitkan">
                    <div class="author-widget-header" onclick="toggleWidget('widgetTerbitkan', event)">
                        <span class="author-widget-title">Terbitkan</span>
                        <div class="author-widget-toggle-icons">
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetTerbitkan', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetTerbitkan', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyTerbitkan">
                        <!-- Top Action Buttons: Simpan Draft & Pratinjau -->
                        <div class="publish-top-buttons-row">
                            @if($modeSunting)
                                <button type="submit" name="status" value="draft" class="btn-publish-outline" id="btnSaveDraft">
                                    Simpan Draft
                                </button>
                            @else
                                <button type="submit" name="action" value="draft" class="btn-publish-outline" id="btnSaveDraft">
                                    Simpan Draft
                                </button>
                            @endif
                            <button type="button" class="btn-publish-outline" id="btnPreviewArticle" onclick="previewArticle()">
                                Pratinjau
                            </button>
                        </div>
                        <p id="authorPreviewStatus" class="author-preview-error" role="alert" hidden></p>

                        <!-- Meta Info List -->
                        <div class="publish-meta-list">
                            <div class="publish-meta-row">
                                <i class="fa-solid fa-key publish-meta-icon"></i>
                                <span class="publish-meta-text">Status: <strong>{{ $labelStatus }}</strong></span>
                            </div>
                            <div class="publish-meta-row">
                                <i class="fa-regular fa-eye publish-meta-icon"></i>
                                <span class="publish-meta-text">Visibilitas: <strong>Publik</strong></span>
                            </div>
                            <div class="publish-meta-row">
                                <i class="fa-solid fa-paper-plane publish-meta-icon"></i>
                                <span class="publish-meta-text">Terbitkan: <strong>{{ $modeSunting && $laporan->published_at ? $laporan->published_at->translatedFormat('j F Y H:i') : 'Segera' }}</strong></span>
                            </div>
                        </div>

                        <!-- Bottom Primary Action: Terbitkan -->
                        <div class="publish-bottom-row">
                            @if($modeSunting)
                                <button type="submit" name="status" value="{{ $statusPrimer }}" class="btn-publish-primary" id="btnPublishMain">
                                    {{ $labelTombolPrimer }}
                                </button>
                            @else
                                <button type="submit" name="action" value="publish" class="btn-publish-primary" id="btnPublishMain">
                                    Terbitkan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    </div>

    <!-- Custom Vertical Scrollpad (Mentok di Ujung Kanan Layar) -->
    <div class="author-table-scrollpad author-create-scrollpad" id="authorCreateScrollpad">
        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="authorCreateScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
        <div class="scrollpad-track" id="authorCreateScrollpadTrack">
            <div class="scrollpad-thumb" id="authorCreateScrollpadThumb"></div>
        </div>
        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="authorCreateScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
    </div>
</div>

<dialog id="authorPreview" class="author-preview" aria-label="Pratinjau laporan"></dialog>

<!-- =========================================================================
     MODAL PUSTAKA MEDIA (GAMBAR ANDALAN, POSTER & BERKAS DOKUMEN)
     ========================================================================= -->
<div id="modalGambarUnggulan" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                <span><i id="mediaModalIcon" class="fa-solid fa-file-lines me-2 text-primary"></i> <span id="mediaModalTitle">Pustaka Berkas Laporan</span></span>
                <span id="mediaTargetCellBadge" style="display: none; font-size: 11px; padding: 3px 10px; border-radius: 9999px; background: #e0f2fe; color: #0284c7; font-weight: 600; border: 1px solid #bae6fd;">
                    <i class="fa-solid fa-table-cells me-1"></i> Target: Cell Tabel Terpilih
                </span>
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="closeMediaModal()" aria-label="Tutup">&times;</button>
        </div>

        <!-- Tabs Modal -->
        <div class="slider-modal-tabs">
            <button type="button" class="slider-tab-btn active" id="tabBtnPustakaMedia" onclick="switchMediaTab('pustaka')">Pustaka Berkas</button>
            <button type="button" class="slider-tab-btn" id="tabBtnUnggahGambar" onclick="switchMediaTab('unggah')">Unggah Berkas</button>
        </div>

        <!-- Body Modal -->
        <div class="slider-modal-body">
            <!-- TAB 1: PUSTAKA MEDIA / BERKAS -->
            <div class="slider-tab-pane active" id="tabPustakaMedia">
                <!-- Filter Bar: Saring Media / Berkas -->
                <div class="media-filter-bar">
                    <span class="media-filter-label" id="mediaFilterLabel">Saring Berkas</span>
                    <div class="media-filter-controls">
                        <div class="media-select-wrap">
                            <select id="filterMediaTipe" class="media-select">
                                <option value="semua">Semua Jenis Berkas</option>
                                <option value="gambar" id="optFilterGambar" style="display: none;">Gambar (JPG, PNG, WebP)</option>
                                <option value="pdf" id="optFilterPdf">Dokumen PDF (.pdf)</option>
                                <option value="doc" id="optFilterDoc">Dokumen Word (.docx)</option>
                            </select>
                        </div>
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
                            <select id="filterMediaUrutan" class="media-select">
                                <option value="desc" selected>Terbaru</option>
                                <option value="asc">Terlama</option>
                            </select>
                        </div>
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMedia" onclick="loadMediaList(null, null, null, selectedMediaPath)">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid Card dengan Scrollpad di dalamnya -->
                    <div class="media-gallery-card">
                        <div class="media-gallery-scroll" id="mediaGalleryContainer">
                            <div class="media-gallery-grid" id="mediaGrid">
                                <div class="text-muted p-4 small" id="mediaLoadingIndicator">
                                    <i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka berkas...
                                </div>
                            </div>
                        </div>

                        <div class="author-modal-scrollpad media-gallery-scrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track"><div class="scrollpad-thumb"></div></div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Card Pratinjau & Pengaturan Tambahan -->
                    <div class="media-sidebar-card">
                        <div class="media-sidebar-panel">
                        <!-- Pratinjau Berkas -->
                        <div class="media-sidebar-section">
                            <h4 class="media-sidebar-heading" id="mediaSidebarPreviewHeading">Pratinjau Berkas</h4>
                            <div class="media-preview-box">
                                <div id="mediaPreviewSkeleton" class="media-preview-skeleton" style="display: none;">
                                    <div class="media-skeleton-thumb media-skeleton-shimmer"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 75%;"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 50%;"></div>
                                </div>
                                <img src="" alt="Pratinjau Gambar" id="mediaSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <div id="mediaSidebarPreviewDoc" class="media-doc-preview-card" style="display: none;">
                                    <i id="mediaDocPreviewIcon" class="fa-solid fa-file-pdf media-doc-icon"></i>
                                    <h5 id="mediaDocPreviewTitle" class="media-doc-title"></h5>
                                    <span id="mediaDocPreviewMeta" class="media-doc-meta"></span>
                                </div>
                                <div id="mediaPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <span id="mediaPreviewEmptyText">Pilih berkas dari daftar di sebelah kiri</span>
                                </div>
                            </div>
                        </div>

                        <!-- Aksi berkas terpilih: Buka, Unduh, lalu Hapus -->
                        <div class="media-sidebar-section" id="sectionAksiBerkas" style="display: none;">
                            <div class="media-sidebar-actions">
                                <button type="button" class="media-sidebar-delete-link media-sidebar-open-link" id="btnBukaMediaPustaka" onclick="bukaMediaPustaka()" disabled>
                                    <i class="fa-solid fa-eye"></i><span>Buka</span>
                                </button>
                                <button type="button" class="media-sidebar-delete-link media-sidebar-download-link" id="btnUnduhMediaPustaka" onclick="unduhMediaPustaka()" disabled>
                                    <i class="fa-solid fa-download"></i><span id="labelUnduhMediaPustaka">Unduh Berkas</span>
                                </button>
                                <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" onclick="hapusMediaPustaka()" disabled>
                                    <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Dokumen</span>
                                </button>
                            </div>
                        </div>

                        <!-- Pengaturan Tambahan: Judul/Tahun Poster (Hanya untuk Poster) -->
                        <div class="media-sidebar-section" id="sectionPosterTitle" style="display: none;">
                            <h4 class="media-sidebar-heading">Judul / Tahun Poster</h4>
                            <div class="media-link-wrapper">
                                <label for="mediaPosterTitle" class="media-input-label">Teks Dropdown Akordeon</label>
                                <input type="text" 
                                       id="mediaPosterTitle" 
                                       class="media-text-input" 
                                       placeholder="Masukkan Judul" 
                                       value="">
                            </div>
                        </div>

                        <!-- Pengaturan Dokumen (Tautan & Icon - persis seperti di PPID) -->
                        <div class="media-sidebar-section" id="sectionPengaturanDokumen" style="display: none;">
                            <div id="sectionNamaLink" style="display: none;">
                                <h4 class="media-sidebar-heading">Pengaturan Tautan</h4>

                                <label class="media-radio-row" for="namaLinkKustom">
                                    <input type="radio" name="pengaturanNamaLink" id="namaLinkKustom" class="media-radio-input" value="kustom">
                                    <span class="media-radio-label">Gunakan Teks Tautan Kustom</span>
                                </label>

                                <div class="media-link-wrapper media-link-subfield" id="wrapperAltText" style="display: none;">
                                    <label for="mediaAltText" class="media-input-label" id="labelAltText">Nama Tautan Berkas</label>
                                    <input type="text" 
                                           id="mediaAltText" 
                                           class="media-text-input" 
                                           placeholder="Masukkan Nama Tautan Berkas">
                                </div>

                                <label class="media-radio-row" for="namaLinkAsli">
                                    <input type="radio" name="pengaturanNamaLink" id="namaLinkAsli" class="media-radio-input" value="asli" checked>
                                    <span class="media-radio-label">Gunakan Nama File Asli</span>
                                </label>
                            </div>

                            <div id="sectionPengaturanIcon">
                                <h4 class="media-sidebar-heading media-setting-group-heading">Pengaturan Icon</h4>
                                <label class="media-radio-row" for="ikonGunakan">
                                    <input type="radio" name="pengaturanIkon" id="ikonGunakan" class="media-radio-input" value="ya" checked>
                                    <span class="media-radio-label">Gunakan Icon</span>
                                </label>
                                <div class="media-link-wrapper media-link-subfield" id="wrapperJenisIcon">
                                    <select id="pilihanJenisIcon" class="media-select" style="width: 100%; height: 36px; font-size: 13px;">
                                        <option value="jenis_file">Icon jenis file</option>
                                        <option value="download">Icon download</option>
                                    </select>
                                </div>
                                <label class="media-radio-row" for="ikonTanpa">
                                    <input type="radio" name="pengaturanIkon" id="ikonTanpa" class="media-radio-input" value="tidak">
                                    <span class="media-radio-label">Jangan Gunakan Icon</span>
                                </label>
                            </div>
                        </div>

                        <!-- Pengaturan Gambar (Hanya untuk featured_image / poster) -->
                        <div class="media-sidebar-section" id="sectionPengaturanGambar" style="display: none;">
                            <h4 class="media-sidebar-heading">Pengaturan Tambahan</h4>
                            <div class="media-link-wrapper">
                                <label for="mediaAltTextGambar" class="media-input-label">Text Alt Gambar</label>
                                <input type="text" 
                                       id="mediaAltTextGambar" 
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

            <!-- TAB 2: UNGGAH GAMBAR / BERKAS -->
            <div class="slider-tab-pane" id="tabUnggahGambar" style="display: none;">
                <div class="slider-dropzone-wrapper">
                    <div class="slider-dropzone-box" id="sliderDropzone"
                         onclick="if(event.target !== document.getElementById('authorFileInput')) document.getElementById('authorFileInput').click();"
                         ondragover="event.preventDefault(); this.classList.add('drag-over');"
                         ondragleave="this.classList.remove('drag-over');"
                         ondrop="event.preventDefault(); this.classList.remove('drag-over'); if(event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length) handleMediaUpload(event.dataTransfer.files);">
                        <div class="slider-dropzone-inner" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;">
                            <svg class="slider-dropzone-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 32V38C8 39.1 8.9 40 10 40H38C39.1 40 40 39.1 40 38V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <path d="M14 22L24 12L34 22" stroke="#9ca3af" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 12V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <rect x="8" y="8" width="32" height="32" rx="6" stroke="#9ca3af" stroke-width="2.5" stroke-dasharray="4 4" fill="none"/>
                            </svg>
                            <p class="slider-dropzone-main-text" id="mediaDropzoneMainText">Klik atau tarik dokumen (PDF, Word DOCX, XLSX, PPTX, CSV, TXT) ke area ini untuk diunggah.</p>
                            <p class="slider-dropzone-sub-text" id="mediaDropzoneSubText">Dapat mengunggah hingga 10 berkas sekaligus (Maksimal 20 MB per berkas).</p>

                            <button type="button" class="admin-modal-btn btn-primary-blue mt-2"
                                    onclick="event.stopPropagation(); document.getElementById('authorFileInput').click();"
                                    style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 22px; font-size: 13px; font-weight: 600; border-radius: 6px; cursor: pointer;">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span>Pilih Berkas dari Komputer</span>
                            </button>

                            <input type="file" id="authorFileInput" multiple
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                   style="display: none;"
                                   onclick="event.stopPropagation();"
                                   onchange="if(this.files && this.files.length){ handleMediaUpload(this.files); this.value = ''; }">
                        </div>
                    </div>
                    <p class="slider-dropzone-footer-note" id="mediaUploadFootnote">Format yang diterima: PDF, DOCX, DOC, XLSX, PPTX, CSV, TXT - dokumen saja, bukan gambar (Maksimal 20 MB per berkas).</p>

                    <div id="uploadProgressContainer" style="display: none; width: 100%; max-width: 600px; margin: 16px auto 0;">
                        <div style="background: #e5e7eb; border-radius: 9999px; height: 8px; overflow: hidden;">
                            <div id="uploadProgressBar" style="background: #0084ff; height: 100%; width: 0%; transition: width 0.2s ease;"></div>
                        </div>
                        <p id="uploadProgressText" style="text-align: center; font-size: 12px; color: #6b7280; margin-top: 6px;">Mengunggah berkas...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" onclick="closeMediaModal()">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnUploadFooterTrigger" style="display: none;"
                    onclick="document.getElementById('authorFileInput').click();">
                <i class="fa-solid fa-cloud-arrow-up me-1"></i> Pilih Berkas
            </button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnApplyMedia" onclick="applySelectedMedia()">
                Sisipkan ke Postingan
            </button>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL PENYISIP "BACA JUGA"
     ========================================================================= -->
<div id="modalBacaJuga" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-md admin-modal-card-flex">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-link me-2 text-primary"></i> Sisipkan "Baca juga"
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="closeBacaJugaPicker()" aria-label="Tutup">&times;</button>
        </div>

        <div class="admin-modal-body admin-modal-body-fill">
            <input type="search" id="bacaJugaCari" class="admin-form-input mb-3"
                   placeholder="Cari judul berita..." oninput="renderBacaJugaList()">
            <div class="media-gallery-scroll">
                <div id="bacaJugaList" class="list-group list-group-flush"></div>
            </div>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" onclick="closeBacaJugaPicker()">Batal</button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS GAMBAR ANDALAN (desain sama dengan modal hapus admin) -->
<div id="modalKonfirmasiHapusGambar" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Gambar Andalan
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusGambar">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus gambar andalan dari laporan ini?</p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusGambar">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="hapusGambarAndalan()">Ya</button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA (label Gambar/Dokumen diisi lewat JS) -->
<div id="modalKonfirmasiHapusPustaka" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <span id="hapusPustakaJudulModal">Hapus Dokumen</span>
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusPustaka">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-0">
                Apakah Anda yakin ingin menghapus <span id="hapusPustakaJenisText">dokumen</span> berikut dari <span id="hapusPustakaWadahText">Pustaka Berkas</span>?
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusPustaka">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnYaHapusPustaka" onclick="eksekusiHapusMediaPustaka()">Ya</button>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KATEGORI (dibuka dari tombol + di header widget Kategori) -->
<div id="modalTambahKategori" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-tag me-2"></i> Tambah Kategori
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalTambahKategori">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <div class="admin-form-group">
                <label for="namaKategoriBaru" class="admin-form-label">Nama Kategori</label>
                <input
                    type="text"
                    id="namaKategoriBaru"
                    class="admin-form-input"
                    maxlength="100"
                    placeholder="Masukkan Nama Kategori"
                    onkeydown="if (event.key === 'Enter') { event.preventDefault(); simpanKategoriBaru(); }"
                >
            </div>

            <p id="kategoriError" class="text-danger small mt-2 mb-0" style="display: none;"></p>

            <p class="text-muted small mt-2 mb-0">
                Alamat halaman kategorinya dibuat otomatis dari nama. Kategori baru sudah bisa dipakai
                untuk laporan ini, tetapi belum masuk menu navbar sampai editor menyalakannya.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalTambahKategori">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnSimpanKategori" onclick="simpanKategoriBaru()">Tambahkan Kategori</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- TinyMCE CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    // State Tracker
    let mediaTargetContext = 'featured_image'; // featured_image | poster | editor
    let currentActiveCell = null;
    let targetTableCell = null;
    let tautanDiedit = null;
    let keadaanTautanDiedit = null;
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaUrl = null;
    let selectedMediaTitle = null;
    let selectedMediaItemData = null;
    let altDitulisTangan = false;

    // Nomor laporan yang sedang disunting; kosong untuk postingan baru.
    let birokrasiId = @json($laporan->id ?? null);

    // Kandidat berita published untuk penyisip "Baca juga" (dikirim controller).
    let bacaJugaArtikel = @json($bacaJugaArtikel);

    // Perilaku khusus wadah Reformasi Birokrasi: sel tabel aktif dilacak supaya berkas bisa disisip ke
    // dalam sel, akordeon poster ikut membuka/menutup saat diklik di editor, dan tautan berkas
    // memiliki menu klik kanan (Lihat, Edit Hyperlink, Hapus) persis seperti sistem PPID.
    function penyetelanEditorEkstra(editor) {
        const lacakCellTabelAktif = function () {
            if (!editor || !editor.selection) return null;
            try {
                const terpilih = editor.dom.select('td[data-mce-selected], th[data-mce-selected]', editor.getBody());
                if (terpilih && terpilih.length) return terpilih[0];
                const node = editor.selection.getStart() || editor.selection.getNode();
                if (node) {
                    return editor.dom.getParent(node, 'td,th');
                }
            } catch (e) {}
            return null;
        };

        editor.on('click keyup NodeChange selectionchange', function () {
            currentActiveCell = lacakCellTabelAktif();
        });

        // Tautan berkas diperlakukan sebagai satu kesatuan: kursor di ujung
        // judul + Backspace (atau di awal judul + Delete) menghapus seluruh tautan
        // beserta ikonnya, bukan satu per satu karakter.
        const tautanBerkasDiUjung = function (mundur) {
            const dom = editor.dom;
            const rentang = editor.selection.getRng();
            if (!rentang.collapsed) return null;
            const awal = rentang.startContainer;

            if (awal.nodeType === 3) {
                const tautan = dom.getParent(awal, 'a.ppid-doc-link');
                if (!tautan) return null;
                const sisa = dom.createRng();
                if (mundur) {
                    sisa.setStart(awal, rentang.startOffset);
                    sisa.setEndAfter(tautan);
                } else {
                    sisa.setStartBefore(tautan);
                    sisa.setEnd(awal, rentang.startOffset);
                }
                const teks = (sisa.cloneContents().textContent || '').replace(/\u00a0/g, ' ').trim();
                return teks === '' ? tautan : null;
            }

            // Kursor berada di antara dua anak, mis. tepat sesudah tautan.
            const indeks = awal.childNodes[mundur ? rentang.startOffset - 1 : rentang.startOffset];
            return indeks && indeks.nodeType === 1 && dom.is(indeks, 'a.ppid-doc-link') ? indeks : null;
        };

        editor.on('keydown', function (event) {
            const spasi = event.key === ' ' || event.keyCode === 32;
            const enter = event.key === 'Enter' || event.keyCode === 13;
            if ((spasi || enter) && !event.ctrlKey && !event.metaKey && !event.altKey) {
                const tautanUjung = tautanBerkasDiUjung(true);
                if (tautanUjung) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    editor.undoManager.transact(function () {
                        const dom = editor.dom;
                        if (spasi) {
                            const nodeSpasi = editor.getDoc().createTextNode('\u00a0');
                            dom.insertAfter(nodeSpasi, tautanUjung);
                            editor.selection.setCursorLocation(nodeSpasi, 1);
                        } else {
                            const blok = dom.getParent(tautanUjung, dom.isBlock) || tautanUjung.parentNode;
                            const tagBaru = dom.is(blok, 'li') ? 'li' : 'p';
                            const pBaru = dom.create(tagBaru,
                                tagBaru === 'li' ? {} : { style: 'line-height: 1.15; margin: 0' },
                                '<br data-mce-bogus="1">');
                            dom.insertAfter(pBaru, blok || tautanUjung);
                            editor.selection.setCursorLocation(pBaru, 0);
                        }
                    });
                    editor.nodeChanged();
                    return;
                }
            }

            const mundur = event.key === 'Backspace' || event.keyCode === 8;
            const maju = event.key === 'Delete' || event.keyCode === 46;
            if ((!mundur && !maju) || event.ctrlKey || event.metaKey || event.altKey) return;

            const tautan = tautanBerkasDiUjung(mundur);
            if (!tautan) return;

            event.preventDefault();
            event.stopImmediatePropagation();
            editor.undoManager.transact(function () {
                buangTautanBerkas(tautan);
            });
            editor.nodeChanged();
        });

        function buangTautanBerkas(tautan) {
            const induk = tautan.parentNode;
            if (!induk) return;
            const posisi = Array.prototype.indexOf.call(induk.childNodes, tautan);
            tautan.remove();
            editor.selection.setCursorLocation(induk, Math.min(posisi, induk.childNodes.length));
        }

        // Menu klik kanan: berkas menawarkan Lihat / Edit Hyperlink / Hapus,
        // seleksi teks biasa hanya Hapus. Item "Link..." bawaan plugin link
        // dibuang lewat opsi `contextmenu` di bawah.
        let tautanMenu = null;

        const tautanBerkasTerdekat = function (simpul) {
            return simpul ? editor.dom.getParent(simpul, 'a.ppid-doc-link') : null;
        };

        /**
         * Semua tautan berkas yang ikut tersapu seleksi, supaya "Hapus" pada
         * seleksi yang melebar tidak menyisakan separuh judul berkas.
         */
        const tautanTerseleksi = function () {
            const rentang = editor.selection.getRng();
            return Array.prototype.filter.call(
                editor.getBody().querySelectorAll('a.ppid-doc-link'),
                function (tautan) {
                    try { return rentang.intersectsNode(tautan); } catch (e) { return false; }
                }
            );
        };

        const tandaiMenuKlikKanan = function () {
            setTimeout(function () {
                const menu = document.querySelector('.tox-tinymce-aux .tox-menu');
                if (!menu) return;
                menu.classList.add('ppid-menu-klik-kanan');
                Array.prototype.forEach.call(menu.querySelectorAll('.tox-collection__item-label'), function (label) {
                    if (label.textContent.trim() === 'Hapus') {
                        const item = label.closest('.tox-collection__item');
                        if (item) item.classList.add('ppid-menu-hapus');
                    }
                });
            }, 0);
        };

        editor.ui.registry.addIcon('ppidSampah',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"' +
            ' stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">' +
            '<path fill="none" d="M4.5 7h15"/>' +
            '<path fill="none" d="M18 7v11.2c0 .9-.7 1.6-1.6 1.6H7.6C6.7 19.8 6 19.1 6 18.2V7"/>' +
            '<path fill="none" d="M9.2 7V5.4c0-.8.6-1.4 1.4-1.4h2.8c.8 0 1.4.6 1.4 1.4V7"/>' +
            '<path fill="none" d="M10.4 10.6v6"/>' +
            '<path fill="none" d="M13.6 10.6v6"/></svg>');

        editor.ui.registry.addMenuItem('ppidLihat', {
            text: 'Lihat',
            icon: 'preview',
            onAction: function () {
                if (!tautanMenu) return;
                const href = editor.dom.getAttrib(tautanMenu, 'href');
                if (href) window.open(href, '_blank', 'noopener');
            }
        });

        editor.ui.registry.addMenuItem('ppidSuntingTautan', {
            text: 'Edit Hyperlink',
            icon: 'edit-block',
            onAction: function () {
                if (tautanMenu) suntingTautanBerkas(tautanMenu);
            }
        });

        let posterMenuTarget = null;

        editor.ui.registry.addIcon('birokrasiGantiIkon',
            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"' +
            ' stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>' +
            '<path d="M3 3v5h5"/>' +
            '<path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>' +
            '<path d="M16 16h5v5"/></svg>');

        editor.ui.registry.addMenuItem('birokrasiGantiPoster', {
            text: 'Ganti Gambar',
            icon: 'birokrasiGantiIkon',
            onAction: function () {
                if (!posterMenuTarget) return;
                window.posterDiedit = posterMenuTarget;
                const btnPoster = document.querySelector('[onclick*="accordion_poster"], [onclick*="Poster"]');
                if (typeof openMediaForPoster === 'function') {
                    openMediaForPoster();
                } else if (typeof bukaModalMedia === 'function') {
                    mediaTargetContext = 'accordion_poster';
                    document.getElementById('mediaModalTitle').innerText = 'Tambahkan Poster Akordeon';
                    document.getElementById('btnApplyMedia').innerText = 'Sisipkan Poster ke Postingan';
                    bukaModalMedia(null);
                } else if (btnPoster) {
                    btnPoster.click();
                }
            }
        });

        editor.ui.registry.addMenuItem('ppidHapus', {
            text: 'Hapus',
            icon: 'ppidSampah',
            onAction: function () {
                if (posterMenuTarget && editor.dom.isChildOf(posterMenuTarget, editor.getBody())) {
                    const target = posterMenuTarget;
                    posterMenuTarget = null;
                    editor.undoManager.transact(function () {
                        editor.dom.remove(target);
                    });
                    editor.nodeChanged();
                    editor.save();
                    return;
                }

                const daftar = tautanTerseleksi();
                if (!daftar.length && tautanMenu) daftar.push(tautanMenu);

                if (daftar.length) {
                    editor.undoManager.transact(function () {
                        daftar.forEach(buangTautanBerkas);
                    });
                    editor.nodeChanged();
                    editor.save();
                    return;
                }

                if (!editor.selection.isCollapsed()) editor.execCommand('Delete');
            }
        });

        editor.ui.registry.addContextMenu('ppidberkas', {
            update: function (target) {
                const accordion = target && target.closest ? target.closest('.birokrasi-accordion') : null;
                if (accordion) {
                    posterMenuTarget = accordion;
                    tautanMenu = null;
                    tandaiMenuKlikKanan();
                    return 'birokrasiGantiPoster ppidHapus';
                }
                posterMenuTarget = null;
                tautanMenu = tautanBerkasTerdekat(target) || tautanBerkasTerdekat(editor.selection.getStart(true));
                tandaiMenuKlikKanan();

                if (tautanMenu) return 'ppidLihat ppidSuntingTautan ppidHapus';
                return editor.selection.isCollapsed() ? '' : 'ppidHapus';
            }
        });

        editor.on('click', function (e) {
            const accordion = e.target.closest ? e.target.closest('.birokrasi-accordion') : null;
            if (!accordion) return;

            // Jika klik pada teks judul yang sedang diedit, biarkan author mengetik
            if (e.target.closest('.birokrasi-accordion-tahun') && e.target === e.target.closest('.birokrasi-accordion-tahun')) {
                return;
            }

            const toggle = e.target.closest('.birokrasi-accordion-toggle');
            if (toggle && e.target.closest('.birokrasi-accordion-icon')) {
                const item = toggle.closest('.birokrasi-accordion-item');
                if (item) {
                    const terbuka = item.classList.toggle('is-open');
                    const icon = toggle.querySelector('.birokrasi-accordion-icon i');
                    if (icon) {
                        icon.className = 'fa-solid fa-' + (terbuka ? 'minus' : 'plus');
                    }
                }
            }

            // Pilih seluruh blok poster agar mudah dihapus/diganti sekaligus
            editor.selection.select(accordion);
        });

        // Lindungi kotak judul poster (.birokrasi-accordion-tahun) agar tidak ikut terhapus saat tekan Backspace/Delete berlebih
        editor.on('keydown', function (e) {
            const node = editor.selection.getNode();
            const tahunEl = node && node.closest ? node.closest('.birokrasi-accordion-tahun') : null;
            if (!tahunEl) return;

            if (e.key === 'Enter') {
                e.preventDefault();
                return;
            }

            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'a') {
                e.preventDefault();
                editor.selection.select(tahunEl, true);
                return;
            }

            const rng = editor.selection.getRng();
            const textLen = (tahunEl.textContent || '').replace(/\u200b/g, '').length;

            if (e.key === 'Backspace') {
                let atStart = textLen === 0;
                if (!atStart && rng.collapsed) {
                    const pre = editor.getDoc().createRange();
                    pre.setStart(tahunEl, 0);
                    pre.setEnd(rng.startContainer, rng.startOffset);
                    atStart = pre.toString().length === 0;
                }
                if (atStart) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    return false;
                }
            } else if (e.key === 'Delete') {
                let atEnd = textLen === 0;
                if (!atEnd && rng.collapsed) {
                    const post = editor.getDoc().createRange();
                    post.setStart(rng.startContainer, rng.startOffset);
                    post.setEnd(tahunEl, tahunEl.childNodes.length);
                    atEnd = post.toString().length === 0;
                }
                if (atEnd) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    return false;
                }
            }
        });

        // Pastikan copy-paste di dalam kotak judul poster (.birokrasi-accordion-tahun)
        // hanya menempelkan teks polos agar kotak/elemen kolom tidak ikut tergandakan.
        editor.on('paste', function (e) {
            const node = editor.selection.getNode();
            const tahunEl = node && node.closest ? node.closest('.birokrasi-accordion-tahun') : null;
            if (!tahunEl) return;

            const clipboard = e.clipboardData || window.clipboardData;
            const plainText = clipboard ? (clipboard.getData('text/plain') || '') : '';
            e.preventDefault();
            e.stopPropagation();
            const cleanText = plainText.replace(/[\r\n]+/g, ' ');
            editor.insertContent(editor.dom.encode(cleanText));
        });

        // Klik dua kali pada tautan dokumen membuka modal pustaka untuk menyuntingnya
        editor.on('dblclick', function (e) {
            const tautan = e.target.closest ? e.target.closest('a.ppid-doc-link') : null;
            if (!tautan) return;
            e.preventDefault();
            e.stopPropagation();
            suntingTautanBerkas(tautan);
        });
    }

    @include('author.partials.editor-tinymce', [
        'gayaKontenEkstra' => file_exists(resource_path('css/birokrasi/akordeon-editor.css')) ? file_get_contents(resource_path('css/birokrasi/akordeon-editor.css')) : '',
        'opsiEditorEkstra' => [
            // Akordeon poster adalah div/span/button bersarang yang harus lolos filter HTML TinyMCE.
            'extended_valid_elements' => 'div[*],span[*],i[*],button[*],img[*],p[*],a[*],table[*],tr[*],td[*],th[*],tbody[*],thead[*]',
            'valid_children' => '+div[div|span|i|button|img|p],+button[span|i|#text],+span[i|span|#text]',
            // Ikon Font Awesome pada tombol akordeon & berkas hanya mau tampil jika CSS-nya ikut ke iframe.
            'content_css' => ['https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css'],
            // Menu klik kanan: berkas dokumen menawarkan Lihat / Edit Hyperlink / Hapus persis seperti PPID.
            'contextmenu' => 'ppidberkas',
        ],
    ])

    /**
     * Buka Modal Pustaka Media untuk Gambar Unggulan / Andalan
     */
    function openMediaForFeaturedImage() {
        targetTableCell = null;
        currentActiveCell = null;
        tautanDiedit = null;
        keadaanTautanDiedit = null;
        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) targetBadge.style.display = 'none';

        mediaTargetContext = 'featured_image';
        const modalIcon = document.getElementById('mediaModalIcon');
        if (modalIcon) modalIcon.className = 'fa-solid fa-photo-film me-2 text-primary';

        const modalTitle = document.getElementById('mediaModalTitle');
        if (modalTitle) modalTitle.innerText = 'Gambar Andalan Laporan';

        const tabBtn = document.getElementById('tabBtnPustakaMedia');
        if (tabBtn) tabBtn.innerText = 'Pustaka Media';

        const filterLabel = document.getElementById('mediaFilterLabel');
        if (filterLabel) filterLabel.innerText = 'Saring Media';

        const optGambar = document.getElementById('optFilterGambar');
        if (optGambar) optGambar.style.display = '';
        const optPdf = document.getElementById('optFilterPdf');
        if (optPdf) optPdf.style.display = 'none';
        const optDoc = document.getElementById('optFilterDoc');
        if (optDoc) optDoc.style.display = 'none';

        const btnApply = document.getElementById('btnApplyMedia');
        if (btnApply) btnApply.innerText = 'Tetapkan Sebagai Gambar Andalan';

        const secPoster = document.getElementById('sectionPosterTitle');
        if (secPoster) secPoster.style.display = 'none';

        const filterTipe = document.getElementById('filterMediaTipe');
        if (filterTipe) filterTipe.value = 'gambar';

        aturTabUnggah('featured_image');
        bukaModalMedia(document.getElementById('featured_image_input').value || null);
    }

    /**
     * Buka Modal Pustaka Media untuk Tambahkan Poster
     */
    function openMediaForPoster() {
        targetTableCell = null;
        currentActiveCell = null;
        tautanDiedit = null;
        keadaanTautanDiedit = null;
        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) targetBadge.style.display = 'none';

        mediaTargetContext = 'poster';
        const modalIcon = document.getElementById('mediaModalIcon');
        if (modalIcon) modalIcon.className = 'fa-solid fa-image me-2 text-primary';

        const modalTitle = document.getElementById('mediaModalTitle');
        if (modalTitle) modalTitle.innerText = 'Tambahkan Poster Akordeon';

        const tabBtn = document.getElementById('tabBtnPustakaMedia');
        if (tabBtn) tabBtn.innerText = 'Pustaka Media';

        const filterLabel = document.getElementById('mediaFilterLabel');
        if (filterLabel) filterLabel.innerText = 'Saring Media';

        const optGambar = document.getElementById('optFilterGambar');
        if (optGambar) optGambar.style.display = '';
        const optPdf = document.getElementById('optFilterPdf');
        if (optPdf) optPdf.style.display = 'none';
        const optDoc = document.getElementById('optFilterDoc');
        if (optDoc) optDoc.style.display = 'none';

        const btnApply = document.getElementById('btnApplyMedia');
        if (btnApply) btnApply.innerText = 'Sisipkan Poster ke Postingan';

        const secPoster = document.getElementById('sectionPosterTitle');
        if (secPoster) secPoster.style.display = 'block';

        const inputPosterTitle = document.getElementById('mediaPosterTitle');
        if (inputPosterTitle && !window.posterDiedit) inputPosterTitle.value = '';

        const filterTipe = document.getElementById('filterMediaTipe');
        if (filterTipe) filterTipe.value = 'gambar';

        aturTabUnggah('poster');
        bukaModalMedia();
    }

    /**
     * Buka Modal Pustaka Berkas untuk Tambahkan File (PDF / DOCX) - Mengikuti Sistem PPID
     */
    function openMediaForEditor() {
        mediaTargetContext = 'editor';
        const editor = tinymce.activeEditor;
        
        let cell = null;
        if (editor) {
            try {
                const terpilih = editor.dom.select('td[data-mce-selected], th[data-mce-selected]', editor.getBody());
                if (terpilih && terpilih.length) {
                    cell = terpilih[0];
                } else {
                    const node = editor.selection.getStart() || editor.selection.getNode();
                    if (node) cell = editor.dom.getParent(node, 'td,th');
                }
            } catch (e) {}
        }
        targetTableCell = (cell || currentActiveCell) && editor && editor.dom.isChildOf((cell || currentActiveCell), editor.getBody())
            ? (cell || currentActiveCell)
            : null;

        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) {
            targetBadge.style.display = targetTableCell ? 'inline-flex' : 'none';
        }

        const modalIcon = document.getElementById('mediaModalIcon');
        if (modalIcon) modalIcon.className = 'fa-solid fa-file-lines me-2 text-primary';

        const modalTitle = document.getElementById('mediaModalTitle');
        if (modalTitle) {
            modalTitle.innerText = targetTableCell
                ? 'Pustaka Berkas Laporan - Sisipkan ke Cell Tabel'
                : 'Pustaka Berkas Laporan';
        }

        const tabBtn = document.getElementById('tabBtnPustakaMedia');
        if (tabBtn) tabBtn.innerText = 'Pustaka Berkas';

        const filterLabel = document.getElementById('mediaFilterLabel');
        if (filterLabel) filterLabel.innerText = 'Saring Berkas';

        const optGambar = document.getElementById('optFilterGambar');
        if (optGambar) optGambar.style.display = 'none';
        const optPdf = document.getElementById('optFilterPdf');
        if (optPdf) optPdf.style.display = '';
        const optDoc = document.getElementById('optFilterDoc');
        if (optDoc) optDoc.style.display = '';

        const btnApply = document.getElementById('btnApplyMedia');
        if (btnApply) {
            btnApply.innerText = targetTableCell ? 'Sisipkan ke Cell' : 'Sisipkan ke Postingan';
        }

        const secPoster = document.getElementById('sectionPosterTitle');
        if (secPoster) secPoster.style.display = 'none';

        const filterTipe = document.getElementById('filterMediaTipe');
        if (filterTipe) filterTipe.value = 'semua';

        aturTabUnggah('editor');
        bukaModalMedia();
    }

    /**
     * Buka modal pustaka. `keadaanTautan` diisi saat author menyunting tautan dokumen:
     * tautan lama diperbarui di tempat, bukan disisip baru.
     */
    function bukaModalMedia(preSelectPath = null, keadaanTautan = null) {
        tautanDiedit = keadaanTautan ? keadaanTautan.tautan : null;
        keadaanTautanDiedit = keadaanTautan;

        selectedMediaPath = null;
        selectedMediaUrl = null;
        selectedMediaTitle = null;
        selectedMediaId = null;
        selectedMediaItemData = null;

        document.getElementById('modalGambarUnggulan').style.display = 'flex';
        switchMediaTab('pustaka');
        resetSidebarPreview();
        loadMediaList(null, null, null, preSelectPath);

        if (keadaanTautan) {
            const modalTitle = document.getElementById('mediaModalTitle');
            const btnApply = document.getElementById('btnApplyMedia');
            if (modalTitle) modalTitle.innerText = 'Pustaka Berkas Laporan - Sunting Tautan Berkas';
            if (btnApply) btnApply.innerText = 'Simpan Perubahan';
        }
    }

    /**
     * Panggilan "Edit Hyperlink" dibatalkan: berkas tautannya sudah tidak ada di
     * rak, jadi tombol kembali ke label menyisip dan author diberi tahu.
     */
    function batalSuntingTautan() {
        keadaanTautanDiedit = null;
        const btnApply = document.getElementById('btnApplyMedia');
        if (btnApply) btnApply.innerText = 'Sisipkan ke Postingan';
        if (window.tampilkanNotifikasi)
            tampilkanNotifikasi('Berkas tautan ini tidak ada di daftar pustaka, silakan pilih berkasnya terlebih dahulu.', 'gagal');
    }

    /**
     * href tautan boleh absolute sedangkan rak menyimpan "storage/...", disamakan sebelum dicocokkan.
     */
    function jalurAkar(nilai) {
        const akar = typeof srcAkar === 'function' ? srcAkar(nilai) : String(nilai || '');
        return akar.replace(/^\/+/, '').toLowerCase();
    }

    /**
     * Buka modal pustaka dengan dokumen dari tautan terpilih.
     */
    function suntingTautanBerkas(tautan) {
        const editor = tinymce.activeEditor;
        if (!editor) return;

        const href = editor.dom.getAttrib(tautan, 'href');
        const iEl = tautan.querySelector('i');
        const isDownloadIcon = iEl && (iEl.classList.contains('icon-default-style') || iEl.classList.contains('fa-arrow-circle-o-down') || iEl.classList.contains('fa-circle-down'));
        const keadaan = {
            tautan: tautan,
            href: href,
            nama: (tautan.textContent || '').replace(/\u00a0/g, ' ').trim(),
            pakaiIkon: !!iEl,
            jenisIkon: isDownloadIcon ? 'download' : 'jenis_file'
        };

        mediaTargetContext = 'editor';
        aturTabUnggah('editor');
        bukaModalMedia(href, keadaan);
    }

    /**
     * Kembalikan kondisi radio tautan & ikon sesuai data tautan yang sedang diedit.
     */
    function terapkanKeadaanTautan(item, keadaan) {
        const namaAsli = (item.file_name || '').trim();
        const kustom = keadaan.nama !== '' && keadaan.nama !== namaAsli;

        const radioNama = document.getElementById(kustom ? 'namaLinkKustom' : 'namaLinkAsli');
        if (radioNama) radioNama.checked = true;

        const input = document.getElementById('mediaAltText');
        if (input) input.value = kustom ? keadaan.nama : '';

        const radioIkon = document.getElementById(keadaan.pakaiIkon ? 'ikonGunakan' : 'ikonTanpa');
        if (radioIkon) radioIkon.checked = true;

        const selJenis = document.getElementById('pilihanJenisIcon');
        if (selJenis) selJenis.value = keadaan.jenisIkon || 'jenis_file';

        const wrapperJenis = document.getElementById('wrapperJenisIcon');
        if (wrapperJenis) wrapperJenis.style.display = keadaan.pakaiIkon ? 'block' : 'none';

        aturBlokPengaturan(true);
        perbaruiLabelTombolSisip();
    }

    /**
     * Atur tab "Unggah Berkas" sesuai konteks modal:
     * - editor (Pustaka Berkas)  -> dokumen saja (PDF/DOCX/XLSX/PPTX/CSV/TXT)
     * - poster / featured_image  -> gambar saja (JPG/PNG/WebP)
     */
    function aturTabUnggah(usage) {
        const fileInput = document.getElementById('authorFileInput');
        const mainText = document.getElementById('mediaDropzoneMainText');
        const footnote = document.getElementById('mediaUploadFootnote');

        if (usage === 'editor') {
            if (fileInput) fileInput.setAttribute('accept', '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document');
            if (mainText) mainText.innerText = 'Klik atau tarik dokumen (PDF, Word DOCX, XLSX, PPTX, CSV, TXT) ke area ini untuk diunggah.';
            if (footnote) footnote.innerText = 'Format yang diterima: PDF, DOCX, DOC, XLSX, PPTX, CSV, TXT - dokumen saja, bukan gambar (Maksimal 20 MB per berkas).';
        } else {
            if (fileInput) fileInput.setAttribute('accept', '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp');
            if (mainText) mainText.innerText = 'Klik atau tarik gambar (JPG, PNG, WebP) ke area ini untuk diunggah.';
            if (footnote) footnote.innerText = 'Format yang diterima: JPG, JPEG, PNG, WebP - gambar saja (Maksimal 20 MB per berkas).';
        }
    }

    function closeMediaModal() {
        document.getElementById('modalGambarUnggulan').style.display = 'none';
        resetSidebarPreview();
        targetTableCell = null;
        tautanDiedit = null;
        keadaanTautanDiedit = null;
        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) targetBadge.style.display = 'none';
    }

    /**
     * Radio "Gunakan Teks Tautan Kustom" sedang aktif?
     */
    function namaLinkDipakaiSendiri() {
        const radio = document.getElementById('namaLinkKustom');
        return !!(radio && radio.checked);
    }

    /**
     * Radio "Gunakan Icon" sedang aktif?
     */
    function pakaiIconTerkini() {
        const dipilih = document.querySelector('input[name="pengaturanIkon"]:checked');
        return !dipilih || dipilih.value === 'ya';
    }

    function jenisIconTerkini() {
        const sel = document.getElementById('pilihanJenisIcon');
        return sel ? sel.value : 'jenis_file';
    }

    /**
     * Teks tautan berkas: nama kustom bila "Gunakan Teks Tautan Kustom" terpilih dan
     * kolomnya terisi, selain itu nama asli berkas (fallback).
     */
    function namaLinkTerkini(fallback) {
        if (namaLinkDipakaiSendiri()) {
            const input = document.getElementById('mediaAltText');
            const kustom = input ? input.value.trim() : '';
            if (kustom !== '') return kustom;
        }
        return fallback || '';
    }

    /**
     * Sel tabel sempit untuk nama dokumen panjang, nama dipotong dan diberi "...".
     */
    function pangkasNamaTautan(nama) {
        const teks = (nama || '').trim();
        return teks.length > 13 ? teks.slice(0, 13).trimEnd() + '...' : teks;
    }

    /**
     * Atur panel pengaturan di sidebar kanan sesuai jenis berkas dan konteks modal.
     */
    function aturBlokPengaturan(isDokumen, adaPilihan = true) {
        const secDokumen = document.getElementById('sectionPengaturanDokumen');
        const secGambar = document.getElementById('sectionPengaturanGambar');
        const secPosterTitle = document.getElementById('sectionPosterTitle');
        const secAksi = document.getElementById('sectionAksiBerkas');
        const radios = document.getElementById('sectionNamaLink');
        const wrapper = document.getElementById('wrapperAltText');
        const panel = document.querySelector('.media-sidebar-panel');

        if (!adaPilihan) {
            if (secDokumen) secDokumen.style.display = 'none';
            if (secGambar) secGambar.style.display = 'none';
            if (secPosterTitle) secPosterTitle.style.display = 'none';
            if (secAksi) secAksi.style.display = 'none';
            if (panel) {
                panel.classList.remove('has-selection');
                panel.style.overflowY = 'hidden';
                panel.scrollTop = 0;
            }
            return;
        }

        if (panel) {
            panel.classList.add('has-selection');
            panel.style.overflowY = 'auto';
        }

        if (secAksi) secAksi.style.display = 'block';

        if (mediaTargetContext === 'editor') {
            if (secDokumen) secDokumen.style.display = 'block';
            if (secGambar) secGambar.style.display = 'none';
            if (secPosterTitle) secPosterTitle.style.display = 'none';
            if (radios) radios.style.display = isDokumen ? 'block' : 'none';
            if (wrapper) wrapper.style.display = isDokumen && namaLinkDipakaiSendiri() ? 'flex' : 'none';
            const wrapperJenis = document.getElementById('wrapperJenisIcon');
            if (wrapperJenis) wrapperJenis.style.display = isDokumen && pakaiIconTerkini() ? 'flex' : 'none';
        } else {
            if (secDokumen) secDokumen.style.display = 'none';
            if (secGambar) secGambar.style.display = 'block';
            if (secPosterTitle) secPosterTitle.style.display = (mediaTargetContext === 'poster') ? 'block' : 'none';
        }
    }

    function perbaruiLabelTombolSisip() {
        const btn = document.getElementById('btnApplyMedia');
        if (!btn) return;
        if (mediaTargetContext === 'editor') {
            if (targetTableCell) {
                const nama = namaLinkTerkini(pangkasNamaTautan(selectedMediaTitle));
                btn.innerText = nama ? 'Sisipkan ke Cell ("' + nama + '")' : 'Sisipkan ke Cell';
            } else if (tautanDiedit) {
                btn.innerText = 'Simpan Perubahan';
            } else {
                btn.innerText = 'Sisipkan ke Postingan';
            }
        } else if (mediaTargetContext === 'featured_image') {
            btn.innerText = 'Tetapkan Sebagai Gambar Andalan';
        } else if (mediaTargetContext === 'poster') {
            btn.innerText = 'Sisipkan Poster ke Postingan';
        }
    }

    ['namaLinkKustom', 'namaLinkAsli'].forEach(id => {
        const radio = document.getElementById(id);
        if (!radio) return;
        radio.addEventListener('change', function () {
            const wrapper = document.getElementById('wrapperAltText');
            if (wrapper) wrapper.style.display = namaLinkDipakaiSendiri() ? 'flex' : 'none';
            if (namaLinkDipakaiSendiri()) {
                const input = document.getElementById('mediaAltText');
                if (input) input.focus();
            }
            perbaruiLabelTombolSisip();
        });
    });

    ['ikonGunakan', 'ikonTanpa'].forEach(id => {
        const radio = document.getElementById(id);
        if (!radio) return;
        radio.addEventListener('change', function () {
            const wrapperJenis = document.getElementById('wrapperJenisIcon');
            if (wrapperJenis) wrapperJenis.style.display = pakaiIconTerkini() ? 'flex' : 'none';
        });
    });

    const inputNamaLink = document.getElementById('mediaAltText');
    if (inputNamaLink) inputNamaLink.addEventListener('input', perbaruiLabelTombolSisip);

    function resetSidebarPreview() {
        selectedMediaPath = null;
        selectedMediaUrl = null;
        selectedMediaTitle = null;
        selectedMediaId = null;
        selectedMediaItemData = null;

        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        const previewEmpty = document.getElementById('mediaPreviewEmpty');
        const skel = document.getElementById('mediaPreviewSkeleton');
        const altInput = document.getElementById('mediaAltText');
        const altGambarInput = document.getElementById('mediaAltTextGambar');
        const posterTitleInput = document.getElementById('mediaPosterTitle');
        const btnHapus = document.getElementById('btnHapusMediaPustaka');

        if (skel) skel.style.display = 'none';
        if (previewImg) {
            previewImg.src = '';
            previewImg.style.display = 'none';
        }
        if (previewDoc) {
            previewDoc.style.display = 'none';
        }
        if (previewEmpty) previewEmpty.style.display = 'flex';
        if (altInput) altInput.value = '';
        if (altGambarInput) altGambarInput.value = '';
        if (posterTitleInput && !window.posterDiedit) posterTitleInput.value = '';
        if (btnHapus) btnHapus.disabled = true;
        const btnBuka = document.getElementById('btnBukaMediaPustaka');
        const btnUnduh = document.getElementById('btnUnduhMediaPustaka');
        if (btnBuka) btnBuka.disabled = true;
        if (btnUnduh) btnUnduh.disabled = true;

        const radioAsli = document.getElementById('namaLinkAsli');
        if (radioAsli) radioAsli.checked = true;
        const radioIkon = document.getElementById('ikonGunakan');
        if (radioIkon) radioIkon.checked = true;
        const selJenis = document.getElementById('pilihanJenisIcon');
        if (selJenis) selJenis.value = 'jenis_file';
        const wrapperJenis = document.getElementById('wrapperJenisIcon');
        if (wrapperJenis) wrapperJenis.style.display = 'flex';

        const heading = document.getElementById('mediaSidebarPreviewHeading');
        if (heading) heading.innerText = 'Pratinjau Berkas';
        aturBlokPengaturan(false, false);
        const labelHapus = document.getElementById('labelHapusMediaPustaka');
        if (labelHapus) labelHapus.innerText = 'Hapus Dokumen';
        const labelUnduhReset = document.getElementById('labelUnduhMediaPustaka');
        if (labelUnduhReset) labelUnduhReset.innerText = 'Unduh Berkas';
    }

    function selectMediaItem(item, element) {
        document.querySelectorAll('.media-thumb-item, .media-file-row').forEach(el => {
            el.classList.remove('selected');
            const badge = el.querySelector('.media-selected-badge');
            if (badge) badge.style.display = 'none';
        });
        element.classList.add('selected');
        const activeBadge = element.querySelector('.media-selected-badge');
        if (activeBadge) activeBadge.style.display = 'flex';

        selectedMediaItemData = item;
        selectedMediaPath = item.file_path;
        selectedMediaUrl = item.file_url;
        selectedMediaTitle = item.file_name;
        selectedMediaId = item.id;

        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        const previewEmpty = document.getElementById('mediaPreviewEmpty');
        const skel = document.getElementById('mediaPreviewSkeleton');
        const altGambarInput = document.getElementById('mediaAltTextGambar');
        const btnHapus = document.getElementById('btnHapusMediaPustaka');
        const heading = document.getElementById('mediaSidebarPreviewHeading');
        const labelHapus = document.getElementById('labelHapusMediaPustaka');

        if (skel) skel.style.display = 'none';

        if (item.is_image) {
            if (previewImg) {
                previewImg.src = item.file_url;
                previewImg.style.display = 'block';
            }
            if (previewDoc) previewDoc.style.display = 'none';
            if (previewEmpty) previewEmpty.style.display = 'none';
            if (heading) heading.innerText = 'Pratinjau Gambar';
            aturBlokPengaturan(false, true);
            if (labelHapus) labelHapus.innerText = 'Hapus Gambar';
            const labelUnduhImg = document.getElementById('labelUnduhMediaPustaka');
            if (labelUnduhImg) labelUnduhImg.innerText = 'Unduh Gambar';
            if (altGambarInput && !altDitulisTangan) {
                altGambarInput.value = item.file_name || '';
            }
        } else {
            if (previewImg) previewImg.style.display = 'none';
            if (previewEmpty) previewEmpty.style.display = 'none';
            if (previewDoc) {
                previewDoc.style.display = 'flex';
                const docIcon = document.getElementById('mediaDocPreviewIcon');
                const docTitle = document.getElementById('mediaDocPreviewTitle');
                const docMeta = document.getElementById('mediaDocPreviewMeta');

                if (docIcon) {
                    docIcon.className = (item.is_pdf ? 'fa-solid fa-file-pdf' : 'fa-solid fa-file-word') + ' media-doc-icon';
                    docIcon.style.color = item.is_pdf ? '#e11d48' : '#2563eb';
                }
                if (docTitle) docTitle.innerText = item.file_name || 'Dokumen Laporan';
                if (docMeta) docMeta.innerText = `${(item.file_extension || '').toUpperCase()} Dokumen • ${item.file_size_formatted || ''}`;
            }
            if (heading) heading.innerText = 'Pratinjau Dokumen';
            aturBlokPengaturan(true, true);
            if (labelHapus) labelHapus.innerText = 'Hapus Dokumen';
            const labelUnduhDoc = document.getElementById('labelUnduhMediaPustaka');
            if (labelUnduhDoc) labelUnduhDoc.innerText = 'Unduh Berkas';
        }

        if (btnHapus) btnHapus.disabled = false;
        const btnBukaSel = document.getElementById('btnBukaMediaPustaka');
        const btnUnduhSel = document.getElementById('btnUnduhMediaPustaka');
        if (btnBukaSel) btnBukaSel.disabled = false;
        if (btnUnduhSel) btnUnduhSel.disabled = false;

        perbaruiLabelTombolSisip();
    }

    function teksAman(teks) {
        const holder = document.createElement('div');
        holder.textContent = teks == null ? '' : String(teks);
        return holder.innerHTML;
    }

    /**
     * Ikon berkas dokumen laporan, meniru icon PPID.
     */
    function ikonBerkasLaporan(isPdf, isDoc) {
        if (!pakaiIconTerkini()) return '';
        const jenis = jenisIconTerkini();
        if (jenis === 'download') {
            return '<i class="icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down"></i>';
        }
        if (isPdf) return '<i class="fa-regular fa-file-pdf"></i>';
        if (isDoc) return '<i class="fa-regular fa-file-word"></i>';
        return '<i class="fa-regular fa-file-lines"></i>';
    }

    /**
     * Format tautan berkas dokumen laporan.
     */
    function tautanBerkasLaporan(namaTautan, ikon) {
        return `<a href="${selectedMediaUrl}" target="_blank" rel="noopener noreferrer" class="ppid-doc-link">${ikon}${namaTautan}</a>`;
    }

    function applySelectedMedia() {
        if (!selectedMediaPath) {
            alert('Silakan pilih salah satu berkas terlebih dahulu.');
            return;
        }

        const isImage = selectedMediaItemData ? selectedMediaItemData.is_image : /\.(jpg|jpeg|png|webp|avif|gif)$/i.test(selectedMediaPath);
        const isPdf = selectedMediaItemData ? selectedMediaItemData.is_pdf : /\.pdf$/i.test(selectedMediaPath);
        const isDoc = selectedMediaItemData ? selectedMediaItemData.is_doc : /\.(doc|docx|xls|xlsx|ppt|pptx|csv|txt)$/i.test(selectedMediaPath);

        if (mediaTargetContext === 'featured_image') {
            if (!isImage) {
                alert('Gambar andalan harus berupa berkas gambar (JPG, PNG, WebP, AVIF).');
                return;
            }
            document.getElementById('featured_image_input').value = selectedMediaPath;
            document.getElementById('featuredPreviewImg').src = selectedMediaUrl;
            document.getElementById('featuredImageEmptyState').style.display = 'none';
            document.getElementById('featuredImageSelectedState').style.display = 'block';
            closeMediaModal();
        } else if (mediaTargetContext === 'poster') {
            if (!isImage) {
                alert('Poster akordeon harus berupa berkas gambar (JPG, PNG, WebP, AVIF).');
                return;
            }
            const editor = tinymce.activeEditor;
            const inputTahun = document.getElementById('mediaPosterTitle')?.value.trim();
            const judulPoster = inputTahun || '';
            const altText = document.getElementById('mediaAltTextGambar')?.value.trim() || selectedMediaTitle || (judulPoster === '' ? 'Poster Laporan' : `Poster ${judulPoster}`);
            
            if (editor && window.posterDiedit && editor.dom.isChildOf(window.posterDiedit, editor.getBody())) {
                const img = window.posterDiedit.querySelector('.birokrasi-accordion-img');
                if (img) {
                    const newSrc = srcAkar(selectedMediaUrl);
                    editor.dom.setAttrib(img, 'src', newSrc);
                    editor.dom.setAttrib(img, 'data-mce-src', newSrc);
                    editor.dom.setAttrib(img, 'alt', altText);
                }
                if (inputTahun) {
                    const titleEl = window.posterDiedit.querySelector('.birokrasi-accordion-tahun');
                    if (titleEl) titleEl.textContent = judulPoster;
                }
                window.posterDiedit = null;
                editor.undoManager.add();
                editor.nodeChanged();
                editor.save();
                closeMediaModal();
                return;
            }
            window.posterDiedit = null;

            // Format Accordion Dropdown Item (tertutup secara default saat baru ditambahkan)
            const accordionHtml = `
<div id="posterSisipTerbaru" class="birokrasi-accordion text-start mb-4" contenteditable="false">
    <div class="birokrasi-accordion-item">
        <div class="birokrasi-accordion-toggle" role="button" tabindex="0" contenteditable="false">
            <span class="birokrasi-accordion-icon" contenteditable="false"><i class="fa-solid fa-plus"></i></span>
            <span class="birokrasi-accordion-tahun" contenteditable="true" data-placeholder="Masukkan Judul">${judulPoster}</span>
        </div>
        <div class="birokrasi-accordion-panel">
            <img src="${srcAkar(selectedMediaUrl)}" alt="${altText}" class="birokrasi-accordion-img" loading="lazy" />
        </div>
    </div>
</div>`;
            let afterP = null;
            if (editor) {
                editor.insertContent(accordionHtml);

                const poster = editor.dom.get('posterSisipTerbaru');
                if (poster) {
                    poster.removeAttribute('id');

                    // Buat paragraf baru langsung di bawah poster via DOM agar tidak dipangkas parser insertContent
                    let nextEl = poster.nextElementSibling;
                    if (!nextEl || nextEl.tagName !== 'P' || nextEl.hasAttribute('data-mce-caret')) {
                        afterP = editor.dom.create('p', {}, '<br>');
                        if (poster.parentNode) {
                            poster.parentNode.insertBefore(afterP, poster.nextSibling);
                        }
                    } else {
                        afterP = nextEl;
                    }
                }
            }
            closeMediaModal();
            if (editor && afterP) {
                setTimeout(() => {
                    if (!afterP.isConnected) return;
                    editor.focus();
                    const rng = editor.dom.createRng();
                    rng.setStart(afterP, 0);
                    rng.collapse(true);
                    editor.selection.setRng(rng);
                    editor.nodeChanged();
                    afterP.scrollIntoView({ block: 'nearest' });
                }, 80);
            }
        } else if (mediaTargetContext === 'editor') {
            const editor = tinymce.activeEditor;
            if (!editor) return;

            const ikon = pakaiIconTerkini() ? ikonBerkasLaporan(isPdf, isDoc) : '';

            // SKENARIO 0: Tautan dibuka lewat sunting dokumen
            if (tautanDiedit && editor.dom.isChildOf(tautanDiedit, editor.getBody())) {
                const tautan = tautanDiedit;
                const namaTautan = teksAman(namaLinkTerkini(selectedMediaTitle || 'Dokumen'));
                tautanDiedit = null;
                editor.undoManager.transact(function () {
                    tautan.setAttribute('href', selectedMediaUrl);
                    tautan.innerHTML = ikon + namaTautan;
                    try {
                        editor.selection.select(tautan, true);
                        editor.selection.collapse(false);
                    } catch (e) {}
                    editor.nodeChanged();
                    editor.save();
                });
                closeMediaModal();
                return;
            }

            // SKENARIO 1: Author menargetkan cell tabel terpilih
            if (targetTableCell && editor.dom.isChildOf(targetTableCell, editor.getBody())) {
                editor.undoManager.transact(function () {
                    targetTableCell.removeAttribute('data-mce-selected');
                    targetTableCell.removeAttribute('data-mce-first-selected');
                    targetTableCell.removeAttribute('data-mce-last-selected');

                    const namaTautan = teksAman(namaLinkTerkini(pangkasNamaTautan(selectedMediaTitle)));
                    targetTableCell.innerHTML = tautanBerkasLaporan(namaTautan, ikon);

                    try {
                        editor.selection.select(targetTableCell, true);
                        editor.selection.collapse(false);
                    } catch (e) {}

                    editor.nodeChanged();
                    editor.save();
                });

                targetTableCell = null;
                currentActiveCell = null;
                closeMediaModal();
                return;
            }

            // SKENARIO 2: Di luar tabel (paragraf editor), sisipkan tautan berkas langsung di posisi kursor
            const namaTautan = teksAman(namaLinkTerkini(selectedMediaTitle || 'Dokumen'));
            editor.insertContent(tautanBerkasLaporan(namaTautan, ikon));
            editor.save();
            closeMediaModal();
        }
    }

    function removeFeaturedImage() {
        const modal = document.getElementById('modalKonfirmasiHapusGambar');
        if (modal) modal.style.display = 'flex';
    }

    function hapusGambarAndalan() {
        document.getElementById('featured_image_input').value = '';
        document.getElementById('featuredPreviewImg').src = '';
        document.getElementById('featuredImageSelectedState').style.display = 'none';
        document.getElementById('featuredImageEmptyState').style.display = 'block';

        const modal = document.getElementById('modalKonfirmasiHapusGambar');
        if (modal) modal.style.display = 'none';
    }

    function bukaMediaPustaka() {
        if (!selectedMediaUrl) return;
        window.open(selectedMediaUrl, '_blank', 'noopener');
    }

    function unduhMediaPustaka() {
        if (!selectedMediaUrl) return;
        const nama = selectedMediaTitle || selectedMediaUrl.split('/').pop() || 'berkas-laporan';
        const tautan = document.createElement('a');
        tautan.href = selectedMediaUrl;
        tautan.download = nama;
        document.body.appendChild(tautan);
        tautan.click();
        tautan.remove();
    }

    function hapusMediaPustaka() {
        if (!selectedMediaId) return;
        const adalahDokumen = mediaTargetContext === 'editor' || (selectedMediaItemData && !selectedMediaItemData.is_image);
        const judulModal = document.getElementById('hapusPustakaJudulModal');
        if (judulModal) judulModal.innerText = adalahDokumen ? 'Hapus Dokumen' : 'Hapus Gambar';
        const jenisText = document.getElementById('hapusPustakaJenisText');
        if (jenisText) jenisText.innerText = adalahDokumen ? 'dokumen' : 'gambar';
        const wadahText = document.getElementById('hapusPustakaWadahText');
        if (wadahText) wadahText.innerText = adalahDokumen ? 'Pustaka Berkas' : 'Pustaka Media';
        const wadahFootnote = document.getElementById('hapusPustakaWadahFootnote');
        if (wadahFootnote) wadahFootnote.innerText = adalahDokumen ? 'Pustaka Berkas' : 'Pustaka Media';
        const btnYa = document.getElementById('btnYaHapusPustaka');
        if (btnYa) btnYa.innerText = 'Ya';
        const elNama = document.getElementById('hapusPustakaNamaBerkas');
        if (elNama) elNama.innerText = selectedMediaTitle || 'Berkas terpilih';
        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
    }

    function eksekusiHapusMediaPustaka() {
        if (!selectedMediaId) return;
        const idDihapus = selectedMediaId;

        fetch(`/author/birokrasi-media/${idDihapus}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'none';
            if (data.success) {
                resetSidebarPreview();
                loadMediaList();
            } else {
                alert(data.message || 'Gagal menghapus berkas.');
            }
        })
        .catch(err => {
            console.error(err);
            document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'none';
            alert('Terjadi kesalahan saat menghapus berkas.');
        });
    }

    function loadMediaList(tanggal = null, bulan = null, tahun = null, targetPreSelectPath = null) {
        const grid = document.getElementById('mediaGrid');
        if (!grid) return;

        const isFileList = mediaTargetContext === 'editor';
        grid.classList.toggle('is-file-list', isFileList);

        // Tampilkan skeleton card/row di dalam grid saat memuat pustaka
        let skeletonGridHtml = '';
        if (isFileList) {
            for (let i = 0; i < 5; i++) {
                skeletonGridHtml += `
                    <div class="media-file-skeleton-row">
                        <div class="media-file-skeleton-badge media-skeleton-shimmer"></div>
                        <div class="media-file-skeleton-lines">
                            <div class="media-thumb-skeleton-bar media-skeleton-shimmer" style="width: 65%; height: 14px;"></div>
                            <div class="media-thumb-skeleton-bar media-skeleton-shimmer" style="width: 24%; height: 11px;"></div>
                            <div class="media-thumb-skeleton-bar media-skeleton-shimmer" style="width: 30%; height: 11px;"></div>
                        </div>
                    </div>
                `;
            }
        } else {
            for (let i = 0; i < 8; i++) {
                skeletonGridHtml += `
                    <div class="media-thumb-item media-thumb-skeleton">
                        <div class="media-thumb-skeleton-box media-skeleton-shimmer"></div>
                        <div class="media-thumb-skeleton-bar media-skeleton-shimmer"></div>
                    </div>
                `;
            }
        }
        grid.innerHTML = skeletonGridHtml;

        // Tampilkan skeleton di sidebar pratinjau saat memuat
        const skel = document.getElementById('mediaPreviewSkeleton');
        const empty = document.getElementById('mediaPreviewEmpty');
        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        if (skel) skel.style.display = 'flex';
        if (empty) empty.style.display = 'none';
        if (previewImg) previewImg.style.display = 'none';
        if (previewDoc) previewDoc.style.display = 'none';
        aturBlokPengaturan(false, false);

        const filterTipe = document.getElementById('filterMediaTipe');
        const filterTanggal = document.getElementById('filterMediaTanggal');
        const filterBulan = document.getElementById('filterMediaBulan');
        const filterUrutan = document.getElementById('filterMediaUrutan');

        const params = new URLSearchParams();
        params.set('rak', mediaTargetContext);
        if (filterTipe && filterTipe.value !== 'semua') params.set('tipe', filterTipe.value);
        if (filterTanggal && filterTanggal.value !== 'semua') params.set('tanggal', filterTanggal.value);
        if (filterBulan && filterBulan.value !== 'semua') params.set('bulan', filterBulan.value);
        if (filterUrutan && filterUrutan.value) params.set('urutan', filterUrutan.value);

        fetch(`/author/birokrasi-media?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                if (skel) skel.style.display = 'none';
                const data = Array.isArray(res) ? res : (res && res.data ? res.data : []);
                grid.innerHTML = '';

                if (data.length === 0) {
                    const pesanRak = {
                        featured_image: 'Belum ada gambar unggulan laporan. Silakan unggah gambar di tab Unggah Berkas.',
                        poster: 'Belum ada poster laporan. Silakan unggah gambar poster di tab Unggah Berkas.',
                    };
                    grid.innerHTML = '<div class="text-muted p-4 small text-center w-100">'
                        + (pesanRak[mediaTargetContext] || 'Belum ada berkas dokumen laporan. Silakan unggah dokumen (PDF, DOCX, atau XLSX) di tab Unggah Berkas.')
                        + '</div>';
                    if (empty) empty.style.display = 'flex';
                    aturBlokPengaturan(false, false);
                    if (keadaanTautanDiedit) batalSuntingTautan();
                    return;
                }

                let autoSelectTarget = null;
                data.forEach(item => {
                    const thumb = document.createElement('div');
                    thumb.dataset.id = item.id;
                    thumb.dataset.path = item.file_path;
                    thumb.title = item.file_name;

                    const displayFileName = item.original_name || item.file_name || '';

                    if (isFileList) {
                        thumb.className = 'media-file-row';
                        const ext = (item.file_extension || '').toLowerCase();
                        let badgeClass = '';
                        let badgeLabel = ext ? ext.toUpperCase().slice(0, 4) : 'FILE';
                        if (item.is_pdf || ext === 'pdf') {
                            badgeClass = 'is-pdf';
                            badgeLabel = 'PDF';
                        } else if (item.is_doc || ext === 'doc' || ext === 'docx') {
                            badgeClass = 'is-doc';
                            badgeLabel = 'DOC';
                        } else if (ext === 'xls' || ext === 'xlsx' || ext === 'csv') {
                            badgeClass = 'is-xls';
                            badgeLabel = 'XLS';
                        } else if (ext === 'ppt' || ext === 'pptx') {
                            badgeClass = 'is-ppt';
                            badgeLabel = 'PPT';
                        }

                        thumb.innerHTML = `
                            <div class="media-file-badge ${badgeClass}">${badgeLabel}</div>
                            <div class="media-file-info">
                                <div class="media-file-name">${displayFileName}</div>
                                <div class="media-file-size">${item.file_size_formatted || '-'}</div>
                                <div class="media-file-time">${item.uploaded_ago || '-'}</div>
                            </div>
                        `;
                    } else {
                        thumb.className = 'media-thumb-item';
                        let previewHtml = '';
                        if (item.is_pdf) {
                            previewHtml = `
                                <div class="media-thumb-box" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: #fef2f2; color: #e11d48; padding: 6px; box-sizing: border-box;">
                                    <i class="fa-solid fa-file-pdf" style="font-size: 34px;"></i>
                                    <span style="font-size: 10px; font-weight: 700; margin-top: 4px; padding: 1px 5px; background: #fee2e2; border-radius: 3px; letter-spacing: 0.5px;">PDF</span>
                                </div>
                            `;
                        } else if (item.is_doc) {
                            previewHtml = `
                                <div class="media-thumb-box" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: #eff6ff; color: #2563eb; padding: 6px; box-sizing: border-box;">
                                    <i class="fa-solid fa-file-word" style="font-size: 34px;"></i>
                                    <span style="font-size: 10px; font-weight: 700; margin-top: 4px; padding: 1px 5px; background: #dbeafe; border-radius: 3px; letter-spacing: 0.5px;">DOCX</span>
                                </div>
                            `;
                        } else {
                            previewHtml = `
                                <div class="media-thumb-box">
                                    <img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">
                                </div>
                            `;
                        }

                        thumb.innerHTML = `
                            ${previewHtml}
                            <div class="media-thumb-caption" title="${displayFileName}">${displayFileName}</div>
                            <div class="media-selected-badge" style="display: none;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        `;
                    }

                    thumb.addEventListener('click', function() {
                        selectMediaItem(item, thumb);
                    });

                    thumb.addEventListener('dblclick', function() {
                        selectMediaItem(item, thumb);
                        applySelectedMedia();
                    });

                    grid.appendChild(thumb);

                    if (targetPreSelectPath && (item.file_path === targetPreSelectPath || jalurAkar(item.file_path) === jalurAkar(targetPreSelectPath) || jalurAkar(item.file_url) === jalurAkar(targetPreSelectPath))) {
                        autoSelectTarget = { item, thumb };
                    }
                });

                if (autoSelectTarget) {
                    selectMediaItem(autoSelectTarget.item, autoSelectTarget.thumb);
                    if (keadaanTautanDiedit) {
                        terapkanKeadaanTautan(autoSelectTarget.item, keadaanTautanDiedit);
                    }
                    autoSelectTarget.thumb.scrollIntoView({ block: 'nearest' });
                } else {
                    if (empty) empty.style.display = 'flex';
                    aturBlokPengaturan(false, false);
                    if (keadaanTautanDiedit) {
                        batalSuntingTautan();
                    }
                }
            })
            .catch(err => {
                console.error(err);
                if (skel) skel.style.display = 'none';
                if (empty) empty.style.display = 'flex';
                aturBlokPengaturan(false, false);
                grid.innerHTML = '<div class="text-danger p-4 small text-center w-100">'
                    + (mediaTargetContext === 'editor' ? 'Gagal memuat pustaka berkas laporan.' : 'Gagal memuat pustaka media laporan.') + '</div>';
            });
    }

    function switchMediaTab(tabName) {
        const tabPustaka = document.getElementById('tabPustakaMedia');
        const tabUnggah = document.getElementById('tabUnggahGambar');
        const btnPustaka = document.getElementById('tabBtnPustakaMedia');
        const btnUnggah = document.getElementById('tabBtnUnggahGambar');
        const btnApply = document.getElementById('btnApplyMedia');
        const btnUploadFooter = document.getElementById('btnUploadFooterTrigger');

        if (tabName === 'pustaka') {
            if (tabPustaka) tabPustaka.style.display = 'flex';
            if (tabUnggah) tabUnggah.style.display = 'none';
            if (btnPustaka) btnPustaka.classList.add('active');
            if (btnUnggah) btnUnggah.classList.remove('active');
            if (btnApply) btnApply.style.display = 'inline-flex';
            if (btnUploadFooter) btnUploadFooter.style.display = 'none';
        } else {
            if (tabPustaka) tabPustaka.style.display = 'none';
            if (tabUnggah) tabUnggah.style.display = 'flex';
            if (btnPustaka) btnPustaka.classList.remove('active');
            if (btnUnggah) btnUnggah.classList.add('active');
            if (btnApply) btnApply.style.display = 'none';
            if (btnUploadFooter) btnUploadFooter.style.display = 'inline-flex';
        }
    }

    function handleMediaUpload(files) {
        if (!files || files.length === 0) return;

        const formData = new FormData();
        Array.from(files).forEach(file => {
            formData.append('files[]', file);
        });
        formData.append('usage', mediaTargetContext);

        const altInput = document.getElementById('mediaAltText');
        const altVal = (altInput && altInput.value) ? altInput.value.trim() : '';
        if (altVal) {
            formData.append('alt_text', altVal);
        }

        // Beralih ke tab pustaka agar progress upload terlihat langsung di dalam grid
        switchMediaTab('pustaka');

        // Tampilkan Skeleton di sidebar preview selama proses unggah
        const skel = document.getElementById('mediaPreviewSkeleton');
        const empty = document.getElementById('mediaPreviewEmpty');
        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        if (skel) skel.style.display = 'flex';
        if (empty) empty.style.display = 'none';
        if (previewImg) previewImg.style.display = 'none';
        if (previewDoc) previewDoc.style.display = 'none';
        aturBlokPengaturan(false, false);

        // Buat box uploading dengan progress bar di awal mediaGrid
        const grid = document.getElementById('mediaGrid');
        const existingCard = document.getElementById('mediaUploadingCard');
        if (existingCard) existingCard.remove();
        if (grid) {
            const loadingOrEmpty = grid.querySelector('.text-muted, #mediaLoadingIndicator');
            if (loadingOrEmpty) loadingOrEmpty.remove();
        }

        const firstFile = files[0];
        const uploadTitle = files.length > 1
            ? `${files.length} berkas diunggah...`
            : (firstFile ? firstFile.name : 'Mengunggah...');

        const uploadCard = document.createElement('div');
        uploadCard.id = 'mediaUploadingCard';
        if (mediaTargetContext === 'editor' || (grid && grid.classList.contains('is-file-list'))) {
            uploadCard.className = 'media-file-uploading-row';
            uploadCard.innerHTML = `
                <div class="media-file-uploading-icon">
                    <i class="fa-solid fa-cloud-arrow-up fa-bounce"></i>
                </div>
                <div class="media-file-info">
                    <div class="media-file-name" title="${uploadTitle}">${uploadTitle}</div>
                    <div class="media-file-upload-meta">
                        <div class="media-thumb-upload-progress">
                            <div class="media-thumb-upload-bar" id="thumbUploadBar" style="width: 0%;"></div>
                        </div>
                        <span class="media-thumb-upload-percent" id="thumbUploadPercent">0%</span>
                    </div>
                </div>
            `;
        } else {
            uploadCard.className = 'media-thumb-item media-thumb-uploading';
            uploadCard.innerHTML = `
                <i class="fa-solid fa-cloud-arrow-up fa-bounce media-thumb-upload-spinner"></i>
                <span class="media-thumb-upload-title" title="${uploadTitle}">${uploadTitle}</span>
                <div class="media-thumb-upload-progress">
                    <div class="media-thumb-upload-bar" id="thumbUploadBar" style="width: 0%;"></div>
                </div>
                <span class="media-thumb-upload-percent" id="thumbUploadPercent">0%</span>
            `;
        }
        if (grid) grid.prepend(uploadCard);

        const progressContainer = document.getElementById('uploadProgressContainer');
        const progressBar = document.getElementById('uploadProgressBar');
        const progressText = document.getElementById('uploadProgressText');
        if (progressContainer) progressContainer.style.display = 'block';
        if (progressBar) progressBar.style.width = '10%';
        if (progressText) progressText.innerText = 'Mengunggah ' + files.length + ' berkas...';

        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const tokenVal = tokenMeta ? tokenMeta.getAttribute('content') : '';

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '{{ route('author.birokrasi.media.upload') }}', true);
        xhr.setRequestHeader('Accept', 'application/json');
        if (tokenVal) xhr.setRequestHeader('X-CSRF-TOKEN', tokenVal);

        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                const percent = Math.min(98, Math.round((e.loaded / e.total) * 100));
                const thumbBar = document.getElementById('thumbUploadBar');
                const thumbTxt = document.getElementById('thumbUploadPercent');
                if (thumbBar) thumbBar.style.width = percent + '%';
                if (thumbTxt) thumbTxt.textContent = percent + '%';
                if (progressBar) progressBar.style.width = percent + '%';
            }
        };

        xhr.onload = function () {
            const thumbBar = document.getElementById('thumbUploadBar');
            const thumbTxt = document.getElementById('thumbUploadPercent');
            if (thumbBar) thumbBar.style.width = '100%';
            if (thumbTxt) thumbTxt.textContent = '100%';
            if (progressBar) progressBar.style.width = '100%';

            let data = null;
            try {
                data = JSON.parse(xhr.responseText);
            } catch (err) {}

            setTimeout(() => {
                const card = document.getElementById('mediaUploadingCard');
                if (card) card.remove();
                if (progressContainer) progressContainer.style.display = 'none';
                if (progressBar) progressBar.style.width = '0%';

                if (xhr.status >= 200 && xhr.status < 300 && data && data.success && data.data && data.data.length > 0) {
                    loadMediaList(null, null, null, data.data[0].file_path);
                } else {
                    if (skel) skel.style.display = 'none';
                    if (empty) empty.style.display = 'flex';
                    aturBlokPengaturan(false, false);
                    let msg = 'Gagal mengunggah berkas.';
                    if (data) {
                        if (data.errors) msg = Object.values(data.errors).flat().join('\n');
                        else if (data.message) msg = data.message;
                    }
                    alert(msg);
                }
            }, 400);
        };

        xhr.onerror = function () {
            const card = document.getElementById('mediaUploadingCard');
            if (card) card.remove();
            if (progressContainer) progressContainer.style.display = 'none';
            if (skel) skel.style.display = 'none';
            if (empty) empty.style.display = 'flex';
            aturBlokPengaturan(false, false);
            alert('Terjadi kesalahan saat mengunggah berkas.');
        };

        xhr.send(formData);
    }

    /**
     * Penyisip "Baca juga"
     */
    function openBacaJugaPicker() {
        document.getElementById('bacaJugaCari').value = '';
        renderBacaJugaList();
        document.getElementById('modalBacaJuga').style.display = 'flex';
        document.getElementById('bacaJugaCari').focus();
    }

    function closeBacaJugaPicker() {
        document.getElementById('modalBacaJuga').style.display = 'none';
    }

    function renderBacaJugaList() {
        const kata = document.getElementById('bacaJugaCari').value.toLowerCase();
        const daftar = document.getElementById('bacaJugaList');
        daftar.innerHTML = '';

        const hasil = (bacaJugaArtikel || []).filter(function (a) {
            return (a.title || '').toLowerCase().includes(kata);
        });

        if (hasil.length === 0) {
            const kosong = document.createElement('p');
            kosong.style.cssText = 'text-align:center; color:#6b7280; font-size:13px; padding:24px 0; margin:0;';
            kosong.textContent = (bacaJugaArtikel || []).length === 0
                ? 'Belum ada berita published untuk ditautkan.'
                : 'Tidak ada judul yang cocok.';
            daftar.appendChild(kosong);
            return;
        }

        hasil.forEach(function (a) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action';
            btn.textContent = a.title;
            btn.onclick = function () { sisipBacaJuga(a.slug); };
            daftar.appendChild(btn);
        });
    }

    function sisipBacaJuga(slug) {
        if (tinymce.activeEditor) {
            const item = Array.isArray(bacaJugaArtikel)
                ? bacaJugaArtikel.find(a => a.slug === slug)
                : null;
            const judul = item ? item.title : slug;
            const safeSlug = String(slug).replace(/"/g, '&quot;');
            const safeJudul = String(judul).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            const html = `<div class="baca-juga" data-baca-juga-slug="${safeSlug}" contenteditable="false">`
                + `<span class="baca-juga-label">Baca juga: </span>`
                + `<a href="/berita/${safeSlug}" class="baca-juga-link">${safeJudul}</a>`
                + `</div><p style="line-height: 1.15; margin: 0;"><br data-mce-bogus="1"></p>`;
            tinymce.activeEditor.insertContent(html);
        }
        closeBacaJugaPicker();
    }

    const pratinjauDialog = document.getElementById('authorPreview');
    const tombolPratinjau = document.getElementById('btnPreviewArticle');
    let permintaanPratinjau = null;

    // Form dan instance editor tetap hidup, termasuk pilihan media, posisi gulir, dan Undo.
    async function previewArticle(tambahRiwayat = true) {
        if (pratinjauDialog.open || permintaanPratinjau) return;
        const form = document.getElementById('formBirokrasi');
        const status = document.getElementById('authorPreviewStatus');
        if (tinymce.activeEditor) tinymce.activeEditor.save();
        const data = new FormData(form);
        data.delete('_method');

        status.hidden = true;
        tombolPratinjau.disabled = true;
        tombolPratinjau.setAttribute('aria-busy', 'true');
        if (tambahRiwayat) history.pushState({ ...history.state, authorPreview: true }, '');
        const permintaan = new AbortController();
        permintaanPratinjau = permintaan;

        function tampilkanGagal() {
            closeArticlePreview();
            status.textContent = 'Pratinjau tidak dapat dimuat. Silakan coba lagi; perubahan Anda tetap ada.';
            status.hidden = false;
        }

        try {
            const response = await fetch('{{ route('author.birokrasi.preview') }}', {
                method: 'POST',
                body: data,
                signal: permintaan.signal,
                headers: { 'Accept': 'text/html' }
            });
            if (!response.ok || response.redirected) throw new Error('Pratinjau tidak tersedia');
            const html = await response.text();
            if (permintaan.signal.aborted) return;

            const frame = document.createElement('iframe');
            frame.title = 'Tampilan publik laporan';
            frame.className = 'author-preview-frame';
            frame.addEventListener('load', function () {
                if (permintaan.signal.aborted) return;
                const kembali = frame.contentDocument.querySelector('.catatan-bar-link-kembali');
                if (!kembali) {
                    tampilkanGagal();
                    return;
                }
                kembali.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    closeArticlePreview();
                });
                frame.contentDocument.querySelectorAll('a[href]:not([href^="#"])').forEach(function (link) {
                    if (link === kembali) return;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                });
                frame.contentDocument.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') closeArticlePreview();
                });
                frame.classList.add('is-ready');
                pratinjauDialog.showModal();
                frame.focus();
            }, { once: true });
            frame.srcdoc = html;
            pratinjauDialog.appendChild(frame);
        } catch (error) {
            if (!permintaan.signal.aborted) tampilkanGagal();
        }
    }

    function resetArticlePreview() {
        permintaanPratinjau?.abort();
        permintaanPratinjau = null;
        pratinjauDialog.querySelector('iframe')?.remove();
        pratinjauDialog.close();
        tombolPratinjau.disabled = false;
        tombolPratinjau.removeAttribute('aria-busy');
    }

    function closeArticlePreview() {
        if (!pratinjauDialog.open && !permintaanPratinjau) return;
        const kembali = history.state?.authorPreview;
        resetArticlePreview();
        if (kembali) history.back();
    }

    pratinjauDialog.addEventListener('cancel', function (event) {
        event.preventDefault();
        closeArticlePreview();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !pratinjauDialog.open) closeArticlePreview();
    });
    window.addEventListener('popstate', function (event) {
        if (event.state?.authorPreview) previewArticle(false);
        else resetArticlePreview();
    });

    /**
     * Toggle Collapse/Expand Widget Sidebar
     */
    function toggleWidget(widgetId, event) {
        if (event) {
            // Jika klik terjadi pada tombol order (segitiga), cegah toggle collapse
            if (event.target.closest('.btn-widget-order')) {
                return;
            }
            event.stopPropagation();
        }
        const widget = document.getElementById(widgetId);
        if (widget) {
            widget.classList.toggle('collapsed');
            const collapseIcon = widget.querySelector('.btn-widget-collapse i');
            if (collapseIcon) {
                if (widget.classList.contains('collapsed')) {
                    collapseIcon.className = 'fa-solid fa-angle-down';
                } else {
                    collapseIcon.className = 'fa-solid fa-angle-up';
                }
            }
        }
    }

    /**
     * Pindahkan Widget ke Posisi Atas (Pengaturan Urutan / Order)
     */
    function moveWidgetUp(widgetId, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const card = document.getElementById(widgetId);
        if (!card) return;
        const parent = card.parentNode;
        const prev = card.previousElementSibling;

        if (prev) {
            parent.insertBefore(card, prev);
        } else {
            // Jika sudah di paling atas, pindah ke paling bawah (cycle urutan)
            parent.appendChild(card);
        }

        // Animasi visual feedback saat berpindah
        card.classList.add('widget-moved-active');
        setTimeout(function() {
            card.classList.remove('widget-moved-active');
        }, 500);

        saveWidgetOrder();
    }

    /**
     * Simpan Urutan Widget ke LocalStorage
     */
    function saveWidgetOrder() {
        const sidebar = document.querySelector('.author-create-sidebar');
        if (!sidebar) return;
        const ids = Array.from(sidebar.children).map(c => c.id).filter(Boolean);
        try {
            localStorage.setItem('author_birokrasi_widget_order_v2', JSON.stringify(ids));
        } catch (e) {}
    }

    /**
     * Pulihkan Urutan Widget dari LocalStorage
     */
    function restoreWidgetOrder() {
        try {
            const saved = localStorage.getItem('author_birokrasi_widget_order_v2');
            if (!saved) return;
            const ids = JSON.parse(saved);
            const sidebar = document.querySelector('.author-create-sidebar');
            if (!sidebar || !Array.isArray(ids)) return;
            ids.forEach(id => {
                const el = document.getElementById(id);
                if (el && el.parentNode === sidebar) {
                    sidebar.appendChild(el);
                }
            });
        } catch (e) {}
    }

    // Close on backdrop click
    document.querySelectorAll('.beranda-modal-backdrop').forEach(function(backdrop) {
        backdrop.addEventListener('click', function(e) {
            if (e.target === this) {
                closeMediaModal();
            }
        });
    });

    // Close on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMediaModal();
        }
    });

    /**
     * Inisialisasi Custom Vertical Scrollpad untuk Halaman Tambahkan Postingan Author
     * (Mentok di ujung paling kanan layar)
     */
    function initAuthorCreateScrollpad() {
        const viewport = document.getElementById('authorCreateScrollViewport');
        const track = document.getElementById('authorCreateScrollpadTrack');
        const thumb = document.getElementById('authorCreateScrollpadThumb');
        const upBtn = document.getElementById('authorCreateScrollUpBtn');
        const downBtn = document.getElementById('authorCreateScrollDownBtn');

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

        // Observer untuk menyesuaikan thumb saat form/widget berubah tinggi
        if (window.MutationObserver) {
            const observer = new MutationObserver(updateThumb);
            observer.observe(viewport, { childList: true, subtree: true, attributes: true });
        }

        if (upBtn) {
            upBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: -120, behavior: 'smooth' });
            });
        }

        if (downBtn) {
            downBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: 120, behavior: 'smooth' });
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

        window.updateAuthorCreateScrollpad = updateThumb;
        setTimeout(updateThumb, 250);
        setTimeout(updateThumb, 800);
    }

    document.addEventListener('DOMContentLoaded', initAuthorCreateScrollpad);
    initAuthorCreateScrollpad();

    /**
     * Tambah submenu langsung dari header widget Kategori. Author hanya mengisi nama; slug dan
     * halaman daftarnya dibuat server, dan submenu baru langsung terpilih untuk laporan ini.
     */
    const URL_TAMBAH_KATEGORI = @json(route('author.birokrasi.kategori.store'));

    function bukaModalKategori(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const modal = document.getElementById('modalTambahKategori');
        const input = document.getElementById('namaKategoriBaru');
        if (!modal) return;

        if (input) input.value = '';
        tampilkanKategoriError('');
        modal.style.display = 'flex';
        if (input) input.focus();
    }

    function tampilkanKategoriError(pesan) {
        const kotak = document.getElementById('kategoriError');
        if (!kotak) return;

        kotak.textContent = pesan;
        kotak.style.display = pesan ? 'block' : 'none';
    }

    function simpanKategoriBaru() {
        const input = document.getElementById('namaKategoriBaru');
        const tombol = document.getElementById('btnSimpanKategori');
        const nama = input.value.trim();

        if (!nama) {
            tampilkanKategoriError('Nama kategori wajib diisi.');
            return;
        }

        tombol.disabled = true;
        tampilkanKategoriError('');

        fetch(URL_TAMBAH_KATEGORI, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ nama: nama })
        })
            .then(function(response) {
                return response.json().then(function(data) {
                    return { status: response.status, data: data };
                });
            })
            .then(function(hasil) {
                if (hasil.status !== 200 || !hasil.data.success) {
                    tampilkanKategoriError(hasil.data.message || 'Kategori gagal disimpan.');
                    return;
                }

                tambahkanKategoriKeChecklist(hasil.data.kategori);
                input.value = '';
                document.getElementById('modalTambahKategori').style.display = 'none';
            })
            .catch(function() {
                tampilkanKategoriError('Kategori gagal disimpan. Periksa koneksi, lalu coba lagi.');
            })
            .finally(function() {
                tombol.disabled = false;
            });
    }

    function tambahkanKategoriKeChecklist(kategori) {
        const wadah = document.querySelector('#bodyKategori .author-widget-checklist');
        if (!wadah) return;

        const idChecklist = 'create-cat-' + kategori.nilai;
        const yangAda = document.getElementById(idChecklist);
        if (yangAda) {
            yangAda.checked = true;
        } else {
            const label = document.createElement('label');
            label.className = 'author-checkbox-item';
            label.htmlFor = idChecklist;

            const input = document.createElement('input');
            input.type = 'checkbox';
            input.name = 'kategori[]';
            input.value = kategori.nilai;
            input.id = idChecklist;
            input.className = 'author-checkbox-input';
            input.checked = true;

            const kotak = document.createElement('span');
            kotak.className = 'author-checkbox-box';
            const ikon = document.createElement('i');
            ikon.className = 'fa-solid fa-check';
            kotak.appendChild(ikon);

            const teks = document.createElement('span');
            teks.className = 'author-checkbox-text';
            teks.textContent = kategori.nama;

            label.appendChild(input);
            label.appendChild(kotak);
            label.appendChild(teks);
            wadah.appendChild(label);
        }

        // Kategori baru harus terlihat, jadi widget yang sedang ciut dibuka kembali.
        const kartu = document.getElementById('widgetKategori');
        if (kartu && kartu.classList.contains('collapsed')) {
            toggleWidget('widgetKategori');
        }
    }

</script>
@endsection
