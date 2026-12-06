@extends('layouts.author')

@section('title', (isset($report) && $report) ? 'Sunting Postingan LHKPN - Dashboard Author' : 'Tambahkan Postingan LHKPN - Dashboard Author')

@section('content')
@php
    $modeSunting = isset($report) && $report;
    $labelStatus = ['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip'][$report->status ?? 'draft'] ?? 'Draf';
    $statusPrimer = ($report && $report->status === 'archived') ? 'archived' : 'published';
    $labelTombolPrimer = ($report && $report->status === 'published') ? 'Perbarui' : 'Terbitkan';
@endphp
<div class="author-create-wrapper">
    <div class="author-create-scroll-viewport" id="authorCreateScrollViewport">
    <form action="{{ $modeSunting ? route('author.lhkpn.update', $report->id) : route('author.lhkpn.store') }}" method="POST" id="formPostinganLhkpn">
        @csrf
        @if($modeSunting)
            @method('PUT')
            <input type="hidden" name="slug" value="{{ old('slug', $report->slug) }}">
        @endif

        <div class="author-create-layout">
            <!-- Kolom Kiri: Form Utama Konten LHKPN -->
            <div class="author-create-main">
                <div class="author-create-title-row">
                    @if($modeSunting)
                        <a href="{{ route('author.lhkpn.index') }}" class="admin-back-circle-btn" title="Kembali ke Semua Postingan LHKPN">
                            <i class="fa-solid fa-circle-arrow-left"></i>
                        </a>
                    @endif
                    <h1 class="author-create-page-title">{{ $modeSunting ? 'Edit Postingan LHKPN' : 'Tambahkan Postingan LHKPN' }}</h1>
                </div>

                <!-- Notifikasi mengambang: mengikuti sistem alert dashboard -->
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
                    <label for="article-title" class="author-input-heading">{{ $modeSunting ? 'Judul Laporan LHKPN' : 'Tambahkan Judul' }}</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="article-title" 
                        class="author-title-input" 
                        placeholder="" 
                        value="{{ old('title', $report->title ?? '') }}"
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
                    <textarea name="content" id="article-editor">{{ old('content', $report->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- Kolom Kanan: Sidebar Widgets -->
            <div class="author-create-sidebar">
                <!-- WIDGET 1: Gambar Andalan -->
                <div class="author-widget-card" id="widgetGambarAndalan">
                    <div class="author-widget-header" onclick="toggleWidget('widgetGambarAndalan', event)">
                        <span class="author-widget-title" id="labelWidgetGambar">Gambar Andalan</span>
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
                            $gambarAndalanLama = old('featured_image', $report->thumbnail ?? null);
                        @endphp

                        <div id="paneGambarAndalan">
                            <input type="hidden" name="featured_image" id="featured_image_input" value="{{ $gambarAndalanLama }}">

                            <!-- State 1: Belum ada gambar dipilih -->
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

                <!-- WIDGET 2: Jenis Postingan LHKPN (pilihan tunggal) -->
                <div class="author-widget-card" id="widgetJenisPostingan">
                    <div class="author-widget-header" onclick="toggleWidget('widgetJenisPostingan', event)">
                        <span class="author-widget-title">Jenis Postingan</span>
                        <div class="author-widget-toggle-icons">
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetJenisPostingan', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetJenisPostingan', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyJenisPostingan">
                        <div class="author-widget-checklist">
                            @foreach($jenisList as $jenisKey => $jenisLabel)
                                <label class="author-checkbox-item" for="create-jenis-{{ $jenisKey }}">
                                    <input
                                        type="radio"
                                        name="jenis"
                                        value="{{ $jenisKey }}"
                                        id="create-jenis-{{ $jenisKey }}"
                                        class="author-checkbox-input"
                                        @checked(old('jenis', $report->jenis ?? 'pengumuman') === $jenisKey)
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
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetKategori', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetKategori', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyKategori">
                        @php
                            $tagsTersimpan = old('tags', $report->tags ?? 'Pengadaan Barang dan Jasa, Tahap Pemilihan');
                            $tagsArray = array_map('trim', explode(',', $tagsTersimpan));
                        @endphp
                        <div class="author-widget-checklist">
                            @foreach($categories as $cat)
                                <label class="author-checkbox-item" for="create-cat-{{ $cat->id }}">
                                    <input
                                        type="checkbox"
                                        name="category_ids[]"
                                        value="{{ $cat->id }}"
                                        id="create-cat-{{ $cat->id }}"
                                        class="author-checkbox-input"
                                        @checked(in_array($cat->name, $tagsArray, true))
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
                            <button type="submit" name="action" value="draft" class="btn-publish-outline" id="btnSaveDraft">
                                Simpan Draft
                            </button>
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
                                <span class="publish-meta-text">Terbitkan: <strong>{{ $modeSunting && $report->published_at ? \Carbon\Carbon::parse($report->published_at)->translatedFormat('j F Y H:i') : 'Segera' }}</strong></span>
                            </div>
                        </div>

                        <!-- Bottom Primary Action: Terbitkan -->
                        <div class="publish-bottom-row">
                            <button type="submit" name="action" value="publish" class="btn-publish-primary" id="btnPublishMain">
                                {{ $labelTombolPrimer }}
                            </button>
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

<dialog id="authorPreview" class="author-preview" aria-label="Pratinjau LHKPN"></dialog>

<!-- =========================================================================
     MODAL PUSTAKA MEDIA (GAMBAR ANDALAN, SISIPAN MEDIA & POSTER LHKPN)
     ========================================================================= -->
<div id="modalGambarUnggulan" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                <span><i class="fa-solid fa-photo-film me-2 text-primary"></i> <span id="mediaModalTitle">Gambar Unggulan LHKPN</span></span>
                <span id="mediaTargetCellBadge" style="display: none; font-size: 11px; padding: 3px 10px; border-radius: 9999px; background: #e0f2fe; color: #0284c7; font-weight: 600; border: 1px solid #bae6fd;">
                    <i class="fa-solid fa-table-cells me-1"></i> Target: Cell Tabel Terpilih
                </span>
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="closeMediaModal()" aria-label="Tutup">&times;</button>
        </div>

        <!-- Tabs Modal -->
        <div class="slider-modal-tabs">
            <button type="button" class="slider-tab-btn active" id="tabBtnPustakaMedia" onclick="switchMediaTab('pustaka')">Pustaka Media</button>
            <button type="button" class="slider-tab-btn" id="tabBtnUnggahGambar" onclick="switchMediaTab('unggah')">Unggah Berkas</button>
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
                            <select id="filterMediaTipe" class="media-select">
                                <option value="semua">Semua Jenis Berkas</option>
                                <option value="gambar">Gambar (JPG, PNG, WebP)</option>
                                <option value="pdf">Dokumen PDF (.pdf)</option>
                                <option value="doc">Dokumen Word (.docx)</option>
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
                            <select id="filterMediaTahun" class="media-select">
                                <option value="semua">Semua Tahun</option>
                                @foreach($tahunList as $thn)
                                    <option value="{{ $thn }}">{{ $thn }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMedia" onclick="loadMediaList(null, null, null, selectedMediaPath)">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau (scroll native, sama seperti modal berita) -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid -->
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
                            <h4 class="media-sidebar-heading" id="mediaSidebarPreviewHeading">Pratinjau Gambar</h4>
                            <div class="media-preview-box">
                                <img src="" alt="Pratinjau Gambar" id="mediaSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <div id="mediaSidebarPreviewDoc" class="media-doc-preview-card" style="display: none;">
                                    <i id="mediaDocPreviewIcon" class="fa-solid fa-file-pdf media-doc-icon"></i>
                                    <h5 id="mediaDocPreviewTitle" class="media-doc-title"></h5>
                                    <span id="mediaDocPreviewMeta" class="media-doc-meta"></span>
                                    <a id="mediaDocPreviewLink" class="media-doc-link" href="#" target="_blank" rel="noopener noreferrer">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka / Unduh Berkas
                                    </a>
                                </div>
                                <div id="mediaPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <span id="mediaPreviewEmptyText">Pilih berkas dari daftar di sebelah kiri</span>
                                </div>
                            </div>
                        </div>

                        <!-- Buang berkas yang sedang dipilih dari Pustaka Media -->
                        <div class="media-sidebar-section">
                            <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" onclick="hapusMediaPustaka()" disabled>
                                <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Gambar</span>
                            </button>
                        </div>

                        <!-- Pengaturan Tambahan: Judul/Tahun Poster (Hanya untuk Poster LHKPN) -->
                        <div class="media-sidebar-section" id="sectionPosterTitle" style="display: none;">
                            <h4 class="media-sidebar-heading">Judul / Tahun Poster</h4>
                            <div class="media-link-wrapper">
                                <label for="mediaPosterTitle" class="media-input-label">Teks Dropdown Akordeon</label>
                                <input type="text" 
                                       id="mediaPosterTitle" 
                                       class="media-text-input" 
                                       placeholder="Contoh: Dumas 2026 atau Rekap Pengaduan" 
                                       value="Masukkan Judul">
                            </div>
                        </div>

                        <!-- Pengaturan Tambahan: nama link berkas + Text Alt.
                             Radio hanya muncul untuk dokumen: "Atur Nama PDF" membuka kolom
                             nama link bebas, "Tetapkan" memakai nama asli berkas. -->
                        <div class="media-sidebar-section">
                            <h4 class="media-sidebar-heading">Pengaturan Tambahan</h4>

                            <div id="sectionNamaLink" style="display: none;">
                                <label class="media-radio-row" for="namaLinkKustom">
                                    <input type="radio" name="pengaturanNamaLink" id="namaLinkKustom" class="media-radio-input" value="kustom">
                                    <span class="media-radio-label">Atur Nama PDF</span>
                                </label>
                                <label class="media-radio-row" for="namaLinkAsli">
                                    <input type="radio" name="pengaturanNamaLink" id="namaLinkAsli" class="media-radio-input" value="asli" checked>
                                    <span class="media-radio-label">Tetapkan</span>
                                </label>
                            </div>

                            <div class="media-link-wrapper" id="wrapperAltText">
                                <label for="mediaAltText" class="media-input-label" id="labelAltText">Text Alt / Nama Tampilan</label>
                                <input type="text" 
                                       id="mediaAltText" 
                                       class="media-text-input" 
                                       placeholder="Text Alt">
                            </div>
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
                            <p class="slider-dropzone-main-text" id="mediaDropzoneMainText">Klik atau tarik gambar (JPG, PNG, WebP) ke area ini untuk diunggah.</p>
                            <p class="slider-dropzone-sub-text" id="mediaDropzoneSubText">Dapat mengunggah hingga 10 berkas sekaligus (Maksimal 20 MB per berkas).</p>

                            <button type="button" class="admin-modal-btn btn-primary-blue mt-2"
                                    onclick="event.stopPropagation(); document.getElementById('authorFileInput').click();"
                                    style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 22px; font-size: 13px; font-weight: 600; border-radius: 6px; cursor: pointer;">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span>Pilih Berkas dari Komputer</span>
                            </button>

                            <input type="file" id="authorFileInput" multiple
                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                   style="display: none;"
                                   onclick="event.stopPropagation();"
                                   onchange="if(this.files && this.files.length){ handleMediaUpload(this.files); this.value = ''; }">
                        </div>
                    </div>
                    <p class="slider-dropzone-footer-note" id="mediaUploadFootnote">Format yang diterima: JPG, JPEG, PNG, WebP - gambar saja (Maksimal 20 MB per berkas).</p>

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
                Terapkan Perubahan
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

<!-- MODAL KONFIRMASI HAPUS GAMBAR ANDALAN -->
<div id="modalKonfirmasiHapusGambar" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Gambar Andalan
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusGambar">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus gambar andalan dari postingan LHKPN ini?</p>
            <p class="text-muted small mt-2 mb-0">
                Gambar hanya dilepas dari laporan ini; berkas aslinya tetap ada di Pustaka Media.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusGambar">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="hapusGambarAndalan()">Ya, Hapus Gambar</button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA -->
<div id="modalKonfirmasiHapusPustaka" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <span id="hapusPustakaJudulModal">Hapus Berkas</span>
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusPustaka">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-1">
                Apakah Anda yakin ingin menghapus <span id="hapusPustakaJenisText">gambar</span> berikut dari Pustaka Media?
            </p>
            <p class="fw-bold text-dark fs-6 mb-0" id="hapusPustakaNamaBerkas">-</p>
            <p class="text-muted small mt-2 mb-0">
                Data akan dilepas dari pustaka media LHKPN.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusPustaka">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnYaHapusPustaka" onclick="eksekusiHapusMediaPustaka()">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- TinyMCE CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    // State Tracker
    let mediaTargetContext = 'featured_image'; // featured_image | editor | poster
    let targetTableCell = null; // Menyimpan referensi element <td> atau <th> saat author menyisipkan berkas ke cell tabel
    let currentActiveCell = null; // Melacak cell tabel aktif secara real-time
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaItemData = null;
    let selectedMediaUrl = null;
    let selectedMediaTitle = null;
    let altDitulisTangan = false;

    // Nomor laporan yang sedang disunting; kosong untuk postingan baru.
    let lhkpnId = @json($report->id ?? null);

    // Kandidat berita published untuk penyisip "Baca juga" (dikirim controller).
    let bacaJugaArtikel = @json($bacaJugaArtikel);

    function srcAkar(nilai) {
        return (nilai || '').replace(/^https?:\/\/[^/]+/i, '').replace(/^(\.\.\/|\.\/)+/, '/');
    }

    function normalisasiSrcGambar(html) {
        return (html || '').replace(/(<img\b[^>]*?\bsrc=["'])([^"']+)(["'])/gi,
            (seluruh, buka, nilai, tutup) => buka + srcAkar(nilai) + tutup);
    }

    // Inisialisasi TinyMCE Editor
    document.addEventListener('DOMContentLoaded', function () {
        restoreWidgetOrder();

        const areaKonten = document.getElementById('article-editor');
        if (areaKonten) areaKonten.value = normalisasiSrcGambar(areaKonten.value);

        const gayaTema = getComputedStyle(document.documentElement);
        const latarEditor = gayaTema.getPropertyValue('--adm-input-bg').trim() || '#ffffff';
        const teksEditor = gayaTema.getPropertyValue('--adm-input-text').trim() || '#1e293b';

        const BARIS_TEMA = [
            ['FFFFFF', '000000', 'E7E6E6', '44546A', '4472C4', 'ED7D31', 'A5A5A5', 'FFC000', '5B9BD5', '70AD47'],
            ['F2F2F2', '7F7F7F', 'D0CECE', 'D6DCE4', 'D9E2F3', 'FBE4D5', 'EDEDED', 'FFF2CC', 'DEEAF6', 'E2EFD9'],
            ['D9D9D9', '595959', 'AEAAAA', 'ACB9CA', 'B4C6E7', 'F7CBAC', 'DBDBDB', 'FFE599', 'BDD7EE', 'C5E0B3'],
            ['BFBFBF', '3F3F3F', '757070', '8496B0', '8EAADB', 'F4B083', 'C9C9C9', 'FFDB66', '9CC2E5', 'A8D08D'],
            ['808080', '262626', '3B3838', '323F4F', '2F5597', 'C55A11', '7B7B7B', 'BF9000', '2E75B5', '538135'],
            ['404040', '0C0C0C', '171616', '222A35', '1F3864', '833C0B', '525252', '806000', '1F4E78', '375623']
        ];
        const NAMA_TEMA = ['Putih', 'Hitam', 'Abu terang', 'Biru dongker', 'Biru', 'Oranye', 'Abu', 'Kuning emas', 'Biru langit', 'Hijau'];
        const TINGKAT_TEMA = ['', ' lebih terang 80%', ' lebih terang 60%', ' lebih terang 40%', ' lebih gelap 25%', ' lebih gelap 50%'];
        const WARNA_STANDAR = ['C00000', 'FF0000', 'FFC000', 'FFFF00', '92D050', '00B050', '00B0F0', '0070C0', '002060', '7030A0'];
        const NAMA_STANDAR = ['Merah gelap', 'Merah', 'Jingga', 'Kuning', 'Hijau muda', 'Hijau', 'Biru muda', 'Biru', 'Biru tua', 'Ungu'];
        const WARNA_SOROT = ['FFFF00', '00FF00', '00FFFF', 'FF00FF', '0000FF', 'FFA500', 'FF0000', '000080', '008080', '008000', '800080', 'FF69B4', '800000', '808000', '808080', 'C0C0C0', '000000', '00B0F0'];
        const NAMA_SOROT = ['Kuning', 'Hijau', 'Cyan', 'Magenta', 'Biru', 'Oranye', 'Merah', 'Biru dongker', 'Toska', 'Hijau tua', 'Ungu', 'Merah muda', 'Maroon', 'Zaitun', 'Abu-abu', 'Perak', 'Hitam', 'Biru muda'];

        const NAMA_WARNA = {};
        const PALET_WORD = [];
        BARIS_TEMA.forEach(function (barisHex, r) {
            barisHex.forEach(function (hex, c) {
                const nilai = '#' + hex;
                const teks = NAMA_TEMA[c] + TINGKAT_TEMA[r];
                NAMA_WARNA[nilai] = teks;
                PALET_WORD.push(nilai, teks);
            });
        });
        WARNA_STANDAR.forEach(function (hex, i) {
            const nilai = '#' + hex;
            NAMA_WARNA[nilai] = NAMA_STANDAR[i];
            PALET_WORD.push(nilai, NAMA_STANDAR[i]);
        });
        const PALET_SOROT = [];
        WARNA_SOROT.forEach(function (hex, i) {
            const nilai = '#' + hex;
            NAMA_WARNA[nilai] = NAMA_SOROT[i];
            PALET_SOROT.push(nilai, NAMA_SOROT[i]);
        });

        const accordionStyles = `
            .lhkpn-accordion { margin-bottom: 1.5rem; text-align: start; }
            .lhkpn-accordion-item { margin-bottom: 12px; }
            .lhkpn-accordion-toggle { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 14px; border: 0; background-color: #f4f4f6; color: #555555; font-size: 14px; text-align: start; cursor: pointer; border-radius: 4px; user-select: none; }
            .lhkpn-accordion-toggle:hover { background-color: #eceef1; }
            .lhkpn-accordion-icon { display: flex; align-items: center; justify-content: center; flex: 0 0 22px; width: 22px; height: 22px; border-radius: 50%; background-color: #c9ccd1; color: #ffffff; font-size: 11px; }
            .lhkpn-accordion-panel { display: none; margin-top: 0; padding: 8px; border: 1px solid #dfe3e8; border-radius: 0 0 4px 4px; background-color: #ffffff; }
            .lhkpn-accordion-img { display: block; width: 100%; height: auto; }
            .lhkpn-accordion-item.is-open .lhkpn-accordion-panel { display: block !important; }
            .lhkpn-accordion-item:not(.is-open) .lhkpn-accordion-panel { display: none !important; }
            .lhkpn-accordion-item.is-open .lhkpn-accordion-toggle { background-color: #12447f !important; color: #ffffff !important; border-radius: 4px 4px 0 0; }
            .lhkpn-accordion-item.is-open .lhkpn-accordion-icon { background-color: #ffffff !important; color: #12447f !important; }
            .lhkpn-accordion:has(+ .lhkpn-accordion) { margin-bottom: 0; }
            /* Judul poster hanya tampil sebagai kolom isian selama author menyunting; aturan ini hidup di iframe editor saja,
               sehingga pratinjau, terbitan, dan draf membacanya sebagai teks biasa. Warnanya mengikuti state akordeon:
               biru muda selagi poster terbuka, abu-abu selagi tertutup. */
            .lhkpn-accordion-tahun { display: inline-block; min-width: 160px; padding: 4px 12px; border: 1px solid #9fc3ea; border-radius: 6px; background-color: #dce9f7; color: #0f4c81; font-weight: 600; font-size: 14px; line-height: 1.4; text-align: start; cursor: text; outline: none; user-select: text; -webkit-user-select: text; }
            .lhkpn-accordion-item:not(.is-open) .lhkpn-accordion-tahun { border-color: #c9ccd1; background-color: #e5e9ef; color: #4b5563; }
            .lhkpn-accordion-tahun:hover { border-color: #6fa3d8; }
            .lhkpn-accordion-item:not(.is-open) .lhkpn-accordion-tahun:hover { border-color: #9aa1ab; }
            .lhkpn-accordion-tahun:focus { border-color: #ffffff; box-shadow: 0 0 0 3px rgba(255, 255, 255, .35); }
            .lhkpn-accordion-item:not(.is-open) .lhkpn-accordion-tahun:focus { border-color: #6b7280; box-shadow: 0 0 0 3px rgba(107, 114, 128, .25); }
        `;

        tinymce.init({
            selector: '#article-editor',
            height: 560,
            menubar: false,
            extended_valid_elements: 'div[*],span[*],i[*],button[*],img[*],p[*],a[*],table[*],tr[*],td[*],th[*],tbody[*],thead[*]',
            custom_elements: 'div,span',
            valid_children: '+div[div|span|i|button|img|p],+button[span|i|#text],+span[i|span|#text]',
            menu: {
                file: { title: 'Berkas', items: 'newdocument restoredraft | preview | print' },
                edit: { title: 'Sunting', items: 'undo redo | cut copy paste | selectall' },
                view: { title: 'Tampilkan', items: 'code | visualaid visualchars visualblocks | preview fullscreen' },
                insert: { title: 'Masukkan', items: 'image link media inserttable | charmap | pagebreak nonbreaking anchor' },
                format: { title: 'Format', items: 'bold italic underline strikethrough superscript subscript codeformat | styles blocks fontfamily fontsize align lineheight | forecolor backcolor | removeformat' },
                tools: { title: 'Peralatan', items: 'code wordcount' },
                table: { title: 'Tabel', items: 'inserttable | cell row column | tableprops deletetable' }
            },
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'visualchars', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount',
                'pagebreak', 'nonbreaking', 'directionality'
            ],
            toolbar1: 'undo redo selectall | blocks fontfamily fontsize | bold italic underline strikethrough subscript superscript | forecolor backcolor cellwarna | removeformat blockquote | ltr rtl',
            toolbar2: 'lineheight bullist numlist outdent indent | alignleft aligncenter alignright alignjustify | table garistabel | charmap nonbreaking insertdatetime hr | code | searchreplace visualblocks visualchars | help fullscreen',
            block_formats: 'Paragraf=p; Judul 1=h1; Judul 2=h2; Judul 3=h3; Judul 4=h4; Praformat=pre',
            font_family_formats: 'Arial=arial,helvetica,sans-serif;' +
                'Arial Black=arial black,avant garde,sans-serif;' +
                'Calibri=calibri,candara,segoe,segoe ui,optima,arial,sans-serif;' +
                'Cambria=cambria,georgia,serif;' +
                'Candara=candara,calibri,segoe,segoe ui,optima,arial,sans-serif;' +
                'Comic Sans MS=comic sans ms,sans-serif;' +
                'Consolas=consolas,monaco,monospace;' +
                'Courier New=courier new,courier,monospace;' +
                'Franklin Gothic Medium=franklin gothic medium,arial,sans-serif;' +
                'Garamond=garamond,new york,times,serif;' +
                'Georgia=georgia,palatino,serif;' +
                'Impact=impact,chicago,sans-serif;' +
                'Lucida Bright=lucida bright,georgia,serif;' +
                'Lucida Console=lucida console,monaco,monospace;' +
                'Lucida Sans Unicode=lucida sans unicode,lucida grande,sans-serif;' +
                'Palatino Linotype=palatino linotype,book antiqua,palatino,serif;' +
                'Segoe UI=segoe ui,apple-system,blinkmacsystemfont,sans-serif;' +
                'Tahoma=tahoma,arial,helvetica,sans-serif;' +
                'Times New Roman=times new roman,times,serif;' +
                'Trebuchet MS=trebuchet ms,geneva,sans-serif;' +
                'Verdana=verdana,geneva,sans-serif',
            fontsize_formats: '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt 20pt 22pt 24pt 26pt 28pt 36pt 48pt 72pt',
            line_height_formats: '1.0 1.15 1.5 2.0 2.5 3.0',
            color_map: PALET_WORD,
            color_cols: 10,
            color_map_background: PALET_SOROT,
            color_cols_background: 6,
            content_css: [
                'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css'
            ],
            content_style: 'body { font-family: Georgia, serif; font-size: 12pt; color: ' + teksEditor + '; background-color: ' + latarEditor + '; line-height: 1.6; }'
                + {{ Illuminate\Support\Js::from(file_get_contents(resource_path('css/berita/tabel.css'))) }}
                + accordionStyles,
            formats: {
                alignleft: [
                    { selector: 'figure,p,h1,h2,h3,h4,h5,h6,td,th,tr,div,ul,ol,li', styles: { textAlign: 'left' } },
                    { selector: 'img,table', collapsed: false, styles: { float: 'left' } }
                ],
                alignright: [
                    { selector: 'figure,p,h1,h2,h3,h4,h5,h6,td,th,tr,div,ul,ol,li', styles: { textAlign: 'right' } },
                    { selector: 'img,table', collapsed: false, styles: { float: 'right' } }
                ]
            },
            table_default_attributes: { border: '1' },
            table_default_styles: { 'border-collapse': 'collapse', width: '100%' },
            branding: false,
            promotion: false,
            relative_urls: false,
            remove_script_host: false,
            convert_urls: false,
            setup: function (editor) {
                // Sinkronisasi status aktif tombol perataan (Align Left / Align Right) mengikuti arah teks (LTR / RTL)
                const dapatkanBlokTerpilih = function () {
                    const terpilih = editor.selection.getSelectedBlocks();
                    if (terpilih && terpilih.length) return terpilih;
                    const awal = editor.selection.getStart() || editor.getBody();
                    const blok = editor.dom.getParent(awal, editor.dom.isBlock);
                    return blok ? [blok] : (editor.getBody() ? [editor.getBody()] : []);
                };

                const dapatkanArahBlok = function () {
                    if (!editor || !editor.selection) return 'ltr';
                    const tubuh = editor.getBody();
                    if (!tubuh) return 'ltr';
                    const node = editor.selection.getStart() || editor.selection.getNode() || tubuh;
                    const blok = (editor.dom && editor.dom.getParent(node, editor.dom.isBlock)) || node;

                    let el = blok;
                    while (el && el !== editor.getDoc() && el.nodeType === 1) {
                        const dirAttr = el.getAttribute('dir');
                        if (dirAttr) return dirAttr.toLowerCase();
                        const dirStyle = el.style && el.style.direction;
                        if (dirStyle) return dirStyle.toLowerCase();
                        el = el.parentElement;
                    }
                    const tubuhDir = (tubuh.getAttribute('dir') || (tubuh.style && tubuh.style.direction) || 'ltr').toLowerCase();
                    return tubuhDir === 'rtl' ? 'rtl' : 'ltr';
                };

                const dapatkanPerataanBlok = function (blok) {
                    if (!editor || !blok) return 'default';

                    if (editor.formatter) {
                        if (editor.formatter.match('aligncenter')) return 'center';
                        if (editor.formatter.match('alignjustify')) return 'justify';
                    }

                    let el = blok;
                    while (el && el !== editor.getDoc() && el.nodeType === 1) {
                        const ta = (el.style && el.style.textAlign ? el.style.textAlign : '').toLowerCase();
                        if (ta === 'center') return 'center';
                        if (ta === 'justify') return 'justify';
                        if (ta === 'left') return 'left';
                        if (ta === 'right') return 'right';
                        el = el.parentElement;
                    }

                    if (editor.formatter) {
                        if (editor.formatter.match('alignright')) return 'right';
                        if (editor.formatter.match('alignleft')) return 'left';
                    }

                    return 'default';
                };

                const perbaruiStatusPerataan = function () {
                    const wadah = editor.getContainer();
                    if (!wadah) return;

                    const arah = dapatkanArahBlok();
                    const isRtl = (arah === 'rtl');

                    const blok = dapatkanBlokTerpilih();
                    const perataan = blok.length ? dapatkanPerataanBlok(blok[0]) : 'default';

                    let aktifLeft = false;
                    let aktifRight = false;

                    if (perataan === 'center' || perataan === 'justify') {
                        aktifLeft = false;
                        aktifRight = false;
                    } else if (isRtl) {
                        // Pada arah RTL: default aktif adalah Right (kecuali ada style left eksplisit)
                        if (perataan === 'left') {
                            aktifLeft = true;
                            aktifRight = false;
                        } else {
                            aktifLeft = false;
                            aktifRight = true;
                        }
                    } else {
                        // Pada arah LTR: default aktif adalah Left (kecuali ada style right eksplisit)
                        if (perataan === 'right') {
                            aktifLeft = false;
                            aktifRight = true;
                        } else {
                            aktifLeft = true;
                            aktifRight = false;
                        }
                    }

                    const btnLeft = wadah.querySelector(
                        '.tox-toolbar:nth-child(2) .tox-toolbar__group:nth-child(2) .tox-tbtn:nth-child(1), ' +
                        '.tox-tbtn[title*="Align left" i], .tox-tbtn[aria-label*="Align left" i], ' +
                        '.tox-tbtn[title*="Rata kiri" i], .tox-tbtn[aria-label*="Rata kiri" i]'
                    );
                    const btnRight = wadah.querySelector(
                        '.tox-toolbar:nth-child(2) .tox-toolbar__group:nth-child(2) .tox-tbtn:nth-child(3), ' +
                        '.tox-tbtn[title*="Align right" i], .tox-tbtn[aria-label*="Align right" i], ' +
                        '.tox-tbtn[title*="Rata kanan" i], .tox-tbtn[aria-label*="Rata kanan" i]'
                    );

                    if (btnLeft) {
                        btnLeft.classList.toggle('tox-tbtn--enabled', aktifLeft);
                        btnLeft.setAttribute('aria-pressed', aktifLeft ? 'true' : 'false');
                    }
                    if (btnRight) {
                        btnRight.classList.toggle('tox-tbtn--enabled', aktifRight);
                        btnRight.setAttribute('aria-pressed', aktifRight ? 'true' : 'false');
                    }
                };

                editor.on('init', function () {
                    perbaruiStatusPerataan();
                });

                editor.on('NodeChange', function () {
                    perbaruiStatusPerataan();
                    requestAnimationFrame(perbaruiStatusPerataan);
                });

                // Pemantauan cell tabel aktif secara real-time
                const deteksiCellAktif = function () {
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
                    currentActiveCell = deteksiCellAktif();
                });

                editor.on('keyup mouseup', function () {
                    perbaruiStatusPerataan();
                });

                editor.on('change', function () {
                    editor.save();
                });

                let menyisipkanTabel = false;
                editor.on('BeforeExecCommand', function (event) {
                    if (event.command.toLowerCase() === 'mceinserttable') menyisipkanTabel = true;
                });
                editor.on('NewCell', function (event) {
                    if (menyisipkanTabel) editor.dom.setStyle(event.node, 'border', '1px solid #64748b');
                });

                // Manajemen Riwayat Warna
                const KUNCI_WARNA = 'bnn-editor-warna-terakhir';
                const MAKS_WARNA = 10;
                const polaHex = /^#[0-9a-f]{6}$/i;
                let warnaTerakhir = [];
                try {
                    const tersimpan = JSON.parse(localStorage.getItem(KUNCI_WARNA) || '[]');
                    if (Array.isArray(tersimpan)) {
                        warnaTerakhir = tersimpan.filter(function (n) { return typeof n === 'string' && polaHex.test(n); });
                    }
                } catch (error) {
                    warnaTerakhir = [];
                }
                const catatWarna = function (nilai) {
                    if (typeof nilai !== 'string' || !polaHex.test(nilai)) return;
                    const hex = nilai.toUpperCase();
                    warnaTerakhir = [hex].concat(warnaTerakhir.filter(function (n) { return n !== hex; })).slice(0, MAKS_WARNA);
                    try {
                        localStorage.setItem(KUNCI_WARNA, JSON.stringify(warnaTerakhir));
                        localStorage.setItem('tinymce-custom-colors-forecolor', JSON.stringify(warnaTerakhir));
                    } catch (error) {}
                };

                editor.on('ExecCommand', function (event) {
                    const cmd = (event.command || '').toLowerCase();
                    if (event.command === 'mceApplyTextcolor' && event.ui !== 'hilitecolor') catatWarna(event.value);
                    if (cmd === 'mceinserttable') menyisipkanTabel = false;
                    if (cmd === 'mcedirectionrtl') {
                        const blok = dapatkanBlokTerpilih();
                        blok.forEach(function (el) {
                            if (el.style && el.style.textAlign === 'left') {
                                el.style.textAlign = '';
                                if (!el.getAttribute('style')) el.removeAttribute('style');
                            }
                        });
                    } else if (cmd === 'mcedirectionltr') {
                        const blok = dapatkanBlokTerpilih();
                        blok.forEach(function (el) {
                            if (el.style && el.style.textAlign === 'right') {
                                el.style.textAlign = '';
                                if (!el.getAttribute('style')) el.removeAttribute('style');
                            }
                        });
                    }
                    perbaruiStatusPerataan();
                    requestAnimationFrame(perbaruiStatusPerataan);
                });

                // Tools Warna Sel Tabel (cellwarna)
                const kelasBarSel = 'tox-icon-sel-tabel__color';
                const kelasCoretSel = 'tox-icon-sel-tabel__coret';
                const kelasBingkaiSel = 'tox-icon-sel-tabel__bingkai';
                const warnaSel = { nilai: '#ffffff' };
                let apiWarnaSel = null;

                editor.ui.registry.addIcon('sel-tabel-warna',
                    '<svg width="24" height="24">' +
                    '<path d="M5.6 5.6a4.4 4.4 0 0 1 8.8 0H13a2.8 2.8 0 0 0-5.6 0H5.6Z"/>' +
                    '<path d="M3.6 5.6h12.8v2.2H3.6z"/>' +
                    '<path fill-rule="evenodd" d="M4.4 7.8h11.2l-1.4 6.1H5.8l-1.4-6.1ZM6.7 9.6h6.6l-.65 2.8H7.35l-.65-2.8Z"/>' +
                    '<path d="M18.2 8.4c1.5 1.9 2.1 2.9 2.1 3.8a2.1 2.1 0 1 1-4.2 0c0-.9.6-1.9 2.1-3.8Z"/>' +
                    '<path class="' + kelasBarSel + '" d="M3 18h18v3H3z"/>' +
                    '<path class="' + kelasBingkaiSel + '" fill-rule="evenodd" d="M1.8 16.8h20.4v5.4H1.8v-5.4Zm1.2 1.2v3h18v-3H3Z"/>' +
                    '<path class="' + kelasCoretSel + '" d="M3 20.1 20.7 17.7 21 18.8 3.3 21.2z"/></svg>');

                const terapkanWarnaSel = function (nilai) {
                    editor.undoManager.transact(function () {
                        if (!nilai) {
                            editor.formatter.remove('tablecellbackgroundcolor');
                        } else {
                            editor.formatter.apply('tablecellbackgroundcolor', { value: nilai });
                        }
                        editor.nodeChanged();
                    });
                };

                const gambarBarSel = function () {
                    if (!apiWarnaSel) return;
                    const putih = !warnaSel.nilai || warnaSel.nilai.toUpperCase() === '#FFFFFF';
                    apiWarnaSel.setIconFill(kelasBarSel, warnaSel.nilai || '#ffffff');
                    apiWarnaSel.setIconFill(kelasBingkaiSel, putih ? '#334155' : 'transparent');
                    apiWarnaSel.setIconFill(kelasCoretSel, warnaSel.nilai ? 'transparent' : '#e11d48');
                    apiWarnaSel.setTooltip('Warna Sel Tabel' +
                        (warnaSel.nilai ? ' ' + (NAMA_WARNA[warnaSel.nilai.toUpperCase()] || warnaSel.nilai) : ''));
                };

                const dialogWarnaSel = function () {
                    editor.windowManager.open({
                        title: 'Warna Kustom',
                        size: 'normal',
                        body: { type: 'panel', items: [{ type: 'colorpicker', name: 'color' }] },
                        buttons: [
                            { type: 'submit', name: 'save', text: 'Simpan', primary: true },
                            { type: 'cancel', name: 'cancel', text: 'Batal' }
                        ],
                        initialData: { color: warnaSel.nilai || '#334155' },
                        onSubmit: function (api) {
                            warnaSel.nilai = api.getData().color;
                            catatWarna(warnaSel.nilai);
                            terapkanWarnaSel(warnaSel.nilai);
                            gambarBarSel();
                            api.close();
                        }
                    });
                };

                editor.ui.registry.addSplitButton('cellwarna', {
                    presets: 'color',
                    icon: 'sel-tabel-warna',
                    tooltip: 'Warna Sel Tabel',
                    columns: 10,
                    select: function (nilai) {
                        return !!warnaSel.nilai && nilai.toUpperCase() === warnaSel.nilai.toUpperCase();
                    },
                    fetch: function (callback) {
                        const palet = editor.options.get('color_map').map(function (warna) {
                            return {
                                type: 'choiceitem',
                                text: NAMA_WARNA[warna.value.toUpperCase()] || warna.text,
                                value: warna.value,
                                icon: 'checkmark'
                            };
                        });
                        const riwayat = warnaTerakhir.map(function (hex) {
                            return {
                                type: 'choiceitem',
                                text: NAMA_WARNA[hex] || hex,
                                value: hex,
                                icon: 'checkmark'
                            };
                        });
                        callback(palet.concat(riwayat, [
                            { type: 'choiceitem', text: 'No Color', icon: 'color-swatch-remove-color', value: 'remove' },
                            { type: 'choiceitem', text: 'More Colors...', icon: 'color-picker', value: 'custom' }
                        ]));
                    },
                    onAction: function () {
                        catatWarna(warnaSel.nilai);
                        terapkanWarnaSel(warnaSel.nilai);
                    },
                    onItemAction: function (api, nilai) {
                        if (nilai === 'custom') {
                            dialogWarnaSel();
                            return;
                        }
                        warnaSel.nilai = nilai === 'remove' ? '' : nilai;
                        catatWarna(warnaSel.nilai);
                        terapkanWarnaSel(warnaSel.nilai);
                        gambarBarSel();
                    },
                    onSetup: function (api) {
                        apiWarnaSel = api;
                        gambarBarSel();
                        return function () {
                            apiWarnaSel = null;
                        };
                    }
                });

                // Pengatur Garis Tabel ala Word (garistabel)
                const SISI = ['Top', 'Bottom', 'Left', 'Right'];
                const gayaGaris = { tebal: '1px', pola: 'solid', warna: '#64748b' };
                const nilaiGaris = function () {
                    return gayaGaris.tebal + ' ' + gayaGaris.pola + ' ' + gayaGaris.warna;
                };

                const ikonGaris = function (sisi, warna) {
                    const garis = {
                        Top: '<line x1="4" y1="6" x2="20" y2="6"/>',
                        Bottom: '<line x1="4" y1="18" x2="20" y2="18"/>',
                        Left: '<line x1="4" y1="6" x2="4" y2="18"/>',
                        Right: '<line x1="20" y1="6" x2="20" y2="18"/>',
                        TengahH: '<line x1="4" y1="12" x2="20" y2="12"/>',
                        TengahV: '<line x1="12" y1="6" x2="12" y2="18"/>'
                    };
                    let isi = '';
                    sisi.forEach(function (s) { isi += garis[s]; });
                    return '<svg width="24" height="24" viewBox="0 0 24 24" class="author-ikon-garis-tabel">' +
                        '<rect x="4" y="6" width="16" height="12" fill="none" class="author-garis-bingkai" style="fill:none;stroke:var(--adm-table-border, #cbd5e1);stroke-dasharray:2 2"/>' +
                        '<g class="author-garis-baris" style="fill:none;stroke:' + (warna || 'currentColor') + ';stroke-width:1.8">' + isi + '</g></svg>';
                };

                const daftarIkonGaris = {
                    bawah: ikonGaris(['Left', 'Right', 'TengahH', 'Bottom']),
                    atas: ikonGaris(['Left', 'Right', 'TengahH', 'Top']),
                    kiri: ikonGaris(['Top', 'Bottom', 'TengahV', 'Left']),
                    kanan: ikonGaris(['Top', 'Bottom', 'TengahV', 'Right']),
                    tanpa: ikonGaris([]),
                    semua: ikonGaris(['Top', 'Bottom', 'Left', 'Right', 'TengahH', 'TengahV']),
                    luar: ikonGaris(['Top', 'Bottom', 'Left', 'Right']),
                    dalam: ikonGaris(['TengahH', 'TengahV']),
                    hdalam: ikonGaris(['TengahH']),
                    vdalam: ikonGaris(['TengahV'])
                };
                daftarIkonGaris.tanpa = daftarIkonGaris.tanpa.replace('</svg>',
                    '<line x1="5" y1="17" x2="19" y2="7" class="author-garis-coret" style="stroke:#e11d48;stroke-width:2"/></svg>');
                Object.keys(daftarIkonGaris).forEach(function (kunci) {
                    editor.ui.registry.addIcon('garis-' + kunci, daftarIkonGaris[kunci]);
                });

                const paletGaris = [
                    ['Abu gelap', '#334155'], ['Abu sedang', '#64748b'], ['Abu terang', '#94a3b8'],
                    ['Hitam', '#111111'], ['Merah', '#e11d48'], ['Oranye', '#ea580c'],
                    ['Kuning', '#ca8a04'], ['Hijau', '#16a34a'], ['Biru', '#105eb3'],
                    ['Ungu', '#7c3aed'], ['Putih', '#ffffff']
                ];
                paletGaris.forEach(function (warna, i) {
                    editor.ui.registry.addIcon('garis-warna-' + i,
                        '<svg width="24" height="24" viewBox="0 0 24 24">' +
                        '<rect x="3" y="4" width="18" height="16" rx="2" class="author-garis-warna-kotak" style="fill:var(--adm-card-bg, #f1f5f9);stroke:var(--adm-modal-border, #cbd5e1)"/>' +
                        '<line x1="5" y1="12" x2="19" y2="12" style="stroke:' + warna[1] +
                        ';stroke-width:3;stroke-linecap:round"/></svg>');
                });

                const selTabelAktif = function () {
                    const dom = editor.dom;
                    const tubuh = editor.getBody();
                    const terpilih = tubuh.querySelectorAll('td[data-mce-selected], th[data-mce-selected]');
                    if (terpilih.length) return Array.prototype.slice.call(terpilih);
                    const awal = editor.selection.getStart() || tubuh;
                    const sel = dom.getParent(awal, 'td,th');
                    return sel ? [sel] : [];
                };

                const petakanSel = function () {
                    const dom = editor.dom;
                    const info = selTabelAktif().map(function (sel) {
                        const baris = sel.parentNode;
                        const tabel = dom.getParent(sel, 'table');
                        return {
                            sel: sel,
                            r: tabel ? Array.prototype.indexOf.call(tabel.rows, baris) : 0,
                            c: sel.cellIndex
                        };
                    });
                    const baris = info.map(function (i) { return i.r; });
                    const kolom = info.map(function (i) { return i.c; });
                    return {
                        info: info,
                        minR: Math.min.apply(null, baris), maxR: Math.max.apply(null, baris),
                        minC: Math.min.apply(null, kolom), maxC: Math.max.apply(null, kolom)
                    };
                };

                const ubahGaris = function (mode) {
                    editor.undoManager.transact(function () {
                        const dom = editor.dom;
                        const peta = petakanSel();
                        if (!peta.info.length) return;
                        const nilai = mode === 'tanpa' ? 'none' : nilaiGaris();
                        peta.info.forEach(function (i) {
                            let sisi = SISI.slice();
                            if (mode === 'luar') {
                                sisi = [];
                                if (i.r === peta.minR) sisi.push('Top');
                                if (i.r === peta.maxR) sisi.push('Bottom');
                                if (i.c === peta.minC) sisi.push('Left');
                                if (i.c === peta.maxC) sisi.push('Right');
                            } else if (mode === 'dalam') {
                                sisi = [];
                                if (i.c < peta.maxC) sisi.push('Right');
                                if (i.r < peta.maxR) sisi.push('Bottom');
                            } else if (mode === 'hdalam') {
                                sisi = [];
                                if (i.r < peta.maxR) sisi.push('Bottom');
                            } else if (mode === 'vdalam') {
                                sisi = [];
                                if (i.c < peta.maxC) sisi.push('Right');
                            } else if (mode !== 'semua' && mode !== 'tanpa') {
                                sisi = [mode];
                            }
                            sisi.forEach(function (s) {
                                dom.setStyle(i.sel, 'border' + s, nilai);
                            });
                        });
                        if (mode === 'tanpa') {
                            const tabel = dom.getParent(peta.info[0].sel, 'table');
                            if (tabel && dom.select('td, th', tabel).length === peta.info.length) {
                                dom.setStyle(tabel, 'border', 'none');
                                dom.setAttrib(tabel, 'border', '0');
                            }
                        }
                        editor.nodeChanged();
                    });
                };

                const perbaruiGarisTerpasang = function () {
                    editor.undoManager.transact(function () {
                        const dom = editor.dom;
                        const nilai = nilaiGaris();
                        const target = selTabelAktif();
                        const daftar = target.length
                            ? target
                            : dom.select('td, th', editor.getBody());
                        daftar.forEach(function (sel) {
                            SISI.forEach(function (s) {
                                const gaya = sel.style['border' + s];
                                if (gaya && gaya !== 'none') dom.setStyle(sel, 'border' + s, nilai);
                            });
                        });
                        editor.nodeChanged();
                    });
                };

                const cekAktif = function (teks, aktif) {
                    return aktif ? '✓ ' + teks : teks;
                };

                editor.ui.registry.addMenuButton('garistabel', {
                    icon: 'table-cell-select-all',
                    tooltip: 'Garis Tabel',
                    fetch: function (callback) {
                        callback([
                            { type: 'menuitem', text: 'Garis Bawah', icon: 'garis-bawah', onAction: function () { ubahGaris('Bottom'); } },
                            { type: 'menuitem', text: 'Garis Atas', icon: 'garis-atas', onAction: function () { ubahGaris('Top'); } },
                            { type: 'menuitem', text: 'Garis Kiri', icon: 'garis-kiri', onAction: function () { ubahGaris('Left'); } },
                            { type: 'menuitem', text: 'Garis Kanan', icon: 'garis-kanan', onAction: function () { ubahGaris('Right'); } },
                            { type: 'separator' },
                            { type: 'menuitem', text: 'Tanpa Garis', icon: 'garis-tanpa', onAction: function () { ubahGaris('tanpa'); } },
                            { type: 'menuitem', text: 'Semua Garis', icon: 'garis-semua', onAction: function () { ubahGaris('semua'); } },
                            { type: 'menuitem', text: 'Garis Luar', icon: 'garis-luar', onAction: function () { ubahGaris('luar'); } },
                            { type: 'menuitem', text: 'Garis Dalam', icon: 'garis-dalam', onAction: function () { ubahGaris('dalam'); } },
                            { type: 'menuitem', text: 'Garis Horisontal Dalam', icon: 'garis-hdalam', onAction: function () { ubahGaris('hdalam'); } },
                            { type: 'menuitem', text: 'Garis Vertikal Dalam', icon: 'garis-vdalam', onAction: function () { ubahGaris('vdalam'); } },
                            { type: 'separator' },
                            {
                                type: 'nestedmenuitem',
                                text: 'Gaya Garis',
                                getSubmenuItems: function () {
                                    return [
                                        { type: 'menuitem', text: cekAktif('Solid (Biasa)', gayaGaris.pola === 'solid'), onAction: function () { gayaGaris.pola = 'solid'; perbaruiGarisTerpasang(); } },
                                        { type: 'menuitem', text: cekAktif('Titik-titik (Dotted)', gayaGaris.pola === 'dotted'), onAction: function () { gayaGaris.pola = 'dotted'; perbaruiGarisTerpasang(); } },
                                        { type: 'menuitem', text: cekAktif('Garis putus-putus (Dashed)', gayaGaris.pola === 'dashed'), onAction: function () { gayaGaris.pola = 'dashed'; perbaruiGarisTerpasang(); } },
                                        { type: 'menuitem', text: cekAktif('Ganda (Double)', gayaGaris.pola === 'double'), onAction: function () { gayaGaris.pola = 'double'; perbaruiGarisTerpasang(); } }
                                    ];
                                }
                            },
                            {
                                type: 'nestedmenuitem',
                                text: 'Ketebalan Garis',
                                getSubmenuItems: function () {
                                    const daftar = ['0.5px', '1px', '1.5px', '2px', '3px', '4px', '6px'];
                                    return daftar.map(function (t) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(t, gayaGaris.tebal === t),
                                            onAction: function () { gayaGaris.tebal = t; perbaruiGarisTerpasang(); }
                                        };
                                    });
                                }
                            },
                            {
                                type: 'nestedmenuitem',
                                text: 'Warna Garis',
                                getSubmenuItems: function () {
                                    return paletGaris.map(function (item, i) {
                                        return {
                                            type: 'menuitem',
                                            icon: 'garis-warna-' + i,
                                            text: cekAktif(item[0], gayaGaris.warna.toLowerCase() === item[1].toLowerCase()),
                                            onAction: function () { gayaGaris.warna = item[1]; perbaruiGarisTerpasang(); }
                                        };
                                    });
                                }
                            }
                        ]);
                    }
                });

                // Toggle accordion saat diklik di dalam TinyMCE editor
                editor.on('click', function(e) {
                    const toggle = e.target.closest('.lhkpn-accordion-toggle');
                    if (!toggle) return;
                    // Jika klik pada teks judul yang sedang diedit, biarkan author mengetik
                    if (e.target.closest('.lhkpn-accordion-tahun') && e.target === e.target.closest('.lhkpn-accordion-tahun')) {
                        return;
                    }
                    const item = toggle.closest('.lhkpn-accordion-item');
                    if (!item) return;
                    const terbuka = item.classList.toggle('is-open');
                    const icon = toggle.querySelector('.lhkpn-accordion-icon i');
                    if (icon) {
                        icon.className = 'fa-solid fa-' + (terbuka ? 'minus' : 'plus');
                    }
                });
            }
        });
    });

    /**
     * Buka Modal Pustaka Media untuk Gambar Unggulan / Andalan
     */
    function openMediaForFeaturedImage() {
        targetTableCell = null;
        currentActiveCell = null;
        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) targetBadge.style.display = 'none';

        mediaTargetContext = 'featured_image';
        document.getElementById('mediaModalTitle').innerText = 'Gambar Unggulan LHKPN';
        document.getElementById('btnApplyMedia').innerText = 'Tetapkan Sebagai Gambar Andalan';
        const secPoster = document.getElementById('sectionPosterTitle');
        if (secPoster) secPoster.style.display = 'none';
        const filterTipe = document.getElementById('filterMediaTipe');
        if (filterTipe) filterTipe.value = 'gambar';
        aturTabUnggah('featured_image');
        bukaModalMedia(document.getElementById('featured_image_input').value || null);
    }

    /**
     * Buka Modal Pustaka Media untuk Tambahkan Poster LHKPN
     */
    function openMediaForPoster() {
        targetTableCell = null;
        currentActiveCell = null;
        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) targetBadge.style.display = 'none';

        mediaTargetContext = 'poster';
        document.getElementById('mediaModalTitle').innerText = 'Pustaka Media Poster LHKPN';
        document.getElementById('btnApplyMedia').innerText = 'Sisipkan Poster ke Postingan';
        const secPoster = document.getElementById('sectionPosterTitle');
        if (secPoster) secPoster.style.display = 'block';
        const inputPosterTitle = document.getElementById('mediaPosterTitle');
        if (inputPosterTitle && !inputPosterTitle.value) inputPosterTitle.value = 'Masukkan Judul';
        const filterTipe = document.getElementById('filterMediaTipe');
        if (filterTipe) filterTipe.value = 'gambar';
        aturTabUnggah('poster');
        bukaModalMedia();
    }

    /**
     * Buka Modal Pustaka Berkas Khusus LHKPN untuk Tambahkan File (PDF / DOCX / Gambar)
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

        const modalTitle = document.getElementById('mediaModalTitle');
        if (modalTitle) {
            modalTitle.innerText = targetTableCell
                ? 'Pustaka Berkas LHKPN - Sisipkan ke Cell Tabel'
                : 'Pustaka Berkas LHKPN';
        }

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

    function bukaModalMedia(preSelectPath = null) {
        selectedMediaPath = null;
        selectedMediaUrl = null;
        selectedMediaTitle = null;
        selectedMediaId = null;
        selectedMediaItemData = null;

        document.getElementById('modalGambarUnggulan').style.display = 'flex';
        switchMediaTab('pustaka');
        resetSidebarPreview();
        loadMediaList(null, null, null, preSelectPath);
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
        const targetBadge = document.getElementById('mediaTargetCellBadge');
        if (targetBadge) targetBadge.style.display = 'none';
    }

    /**
     * Radio "Atur Nama PDF" / "Tetapkan" sedang aktif?
     */
    function namaLinkDipakaiSendiri() {
        const radio = document.getElementById('namaLinkKustom');
        return !!(radio && radio.checked);
    }

    /**
     * Teks tautan berkas: nama bikinan author bila "Atur Nama PDF" terpilih dan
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
     * Sel tabel terlalu sempit untuk nama dokumen yang panjang, jadi nama asli
     * dipotong dan diberi tanda "...".
     */
    function pangkasNamaTautan(nama) {
        const teks = (nama || '').trim();
        return teks.length > 13 ? teks.slice(0, 13).trimEnd() + '...' : teks;
    }

    /**
     * Blok Pengaturan Tambahan punya dua wajah: dokumen memakai radio nama tautan
     * (kolom nama hanya tampil saat "Atur Nama PDF"), gambar cukup kolom Text Alt.
     */
    function aturBlokPengaturan(isDokumen) {
        const radios = document.getElementById('sectionNamaLink');
        const wrapper = document.getElementById('wrapperAltText');
        const label = document.getElementById('labelAltText');
        const input = document.getElementById('mediaAltText');
        if (!radios || !wrapper) return;

        if (isDokumen) {
            radios.style.display = 'block';
            if (label) label.innerText = 'Nama Tautan Berkas';
            if (input) input.placeholder = 'Contoh: Lihat, Unduh, atau nama bebas lainnya';
            wrapper.style.display = namaLinkDipakaiSendiri() ? 'flex' : 'none';
        } else {
            radios.style.display = 'none';
            if (label) label.innerText = 'Text Alt Gambar';
            if (input) input.placeholder = 'Text Alt';
            wrapper.style.display = 'flex';
        }
    }

    function perbaruiLabelTombolSisip() {
        const btn = document.getElementById('btnApplyMedia');
        if (!btn || !targetTableCell) return;
        const nama = namaLinkTerkini(pangkasNamaTautan(selectedMediaTitle));
        btn.innerText = nama ? 'Sisipkan ke Cell ("' + nama + '")' : 'Sisipkan ke Cell';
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
        const altInput = document.getElementById('mediaAltText');
        const btnHapus = document.getElementById('btnHapusMediaPustaka');

        if (previewImg) {
            previewImg.src = '';
            previewImg.style.display = 'none';
        }
        if (previewDoc) {
            previewDoc.style.display = 'none';
        }
        if (previewEmpty) previewEmpty.style.display = 'flex';
        if (altInput) altInput.value = '';
        if (btnHapus) btnHapus.disabled = true;

        const heading = document.getElementById('mediaSidebarPreviewHeading');
        if (heading) heading.innerText = 'Pratinjau Berkas';
        aturBlokPengaturan(false);
        const labelAlt = document.getElementById('labelAltText');
        if (labelAlt) labelAlt.innerText = 'Keterangan Berkas';
        const labelHapus = document.getElementById('labelHapusMediaPustaka');
        if (labelHapus) labelHapus.innerText = 'Hapus Berkas';
    }

    function selectMediaItem(item, element) {
        document.querySelectorAll('.media-thumb-item').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');

        selectedMediaItemData = item;
        selectedMediaPath = item.file_path;
        selectedMediaUrl = item.file_url;
        selectedMediaTitle = item.file_name;
        selectedMediaId = item.id;

        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        const previewEmpty = document.getElementById('mediaPreviewEmpty');
        const altInput = document.getElementById('mediaAltText');
        const btnHapus = document.getElementById('btnHapusMediaPustaka');
        const heading = document.getElementById('mediaSidebarPreviewHeading');
        const labelHapus = document.getElementById('labelHapusMediaPustaka');

        if (item.is_image) {
            if (previewImg) {
                previewImg.src = item.file_url;
                previewImg.style.display = 'block';
            }
            if (previewDoc) previewDoc.style.display = 'none';
            if (previewEmpty) previewEmpty.style.display = 'none';
            if (heading) heading.innerText = 'Pratinjau Gambar';
            aturBlokPengaturan(false);
            if (labelHapus) labelHapus.innerText = 'Hapus Gambar';
        } else {
            if (previewImg) previewImg.style.display = 'none';
            if (previewEmpty) previewEmpty.style.display = 'none';
            if (previewDoc) {
                previewDoc.style.display = 'flex';
                const docIcon = document.getElementById('mediaDocPreviewIcon');
                const docTitle = document.getElementById('mediaDocPreviewTitle');
                const docMeta = document.getElementById('mediaDocPreviewMeta');
                const docLink = document.getElementById('mediaDocPreviewLink');

                if (docIcon) {
                    docIcon.className = (item.is_pdf ? 'fa-solid fa-file-pdf' : 'fa-solid fa-file-word') + ' media-doc-icon';
                    docIcon.style.color = item.is_pdf ? '#e11d48' : '#2563eb';
                }
                if (docTitle) docTitle.innerText = item.file_name || 'Dokumen LHKPN';
                if (docMeta) docMeta.innerText = `${(item.file_extension || '').toUpperCase()} Dokumen • ${item.file_size_formatted || ''}`;
                if (docLink) docLink.href = item.file_url;
            }
            if (heading) heading.innerText = 'Pratinjau Dokumen';
            aturBlokPengaturan(true);
            if (labelHapus) labelHapus.innerText = 'Hapus Dokumen';
        }

        // Text alt gambar diisi otomatis dari nama berkas; nama tautan dokumen
        // sengaja dimulai kosong supaya author benar-benar menulis sendiri.
        if (altInput && !altDitulisTangan && item.is_image) {
            altInput.value = item.file_name || '';
        }

        if (btnHapus) btnHapus.disabled = false;

        perbaruiLabelTombolSisip();
    }

    /**
     * Nama berkas ikut terbaca sebagai HTML saat disisipkan ke editor, jadi
     * karakter berbahaya dibuang lebih dulu.
     */
    function teksAman(teks) {
        const holder = document.createElement('div');
        holder.textContent = teks == null ? '' : String(teks);
        return holder.innerHTML;
    }

    function applySelectedMedia() {
        if (!selectedMediaPath) {
            alert('Silakan pilih salah satu berkas terlebih dahulu.');
            return;
        }

        const isImage = selectedMediaItemData ? selectedMediaItemData.is_image : /\.(jpg|jpeg|png|webp|avif|gif)$/i.test(selectedMediaPath);
        const isPdf = selectedMediaItemData ? selectedMediaItemData.is_pdf : /\.pdf$/i.test(selectedMediaPath);
        const isDoc = selectedMediaItemData ? selectedMediaItemData.is_doc : /\.(doc|docx)$/i.test(selectedMediaPath);
        const sizeFormatted = selectedMediaItemData?.file_size_formatted || '';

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
            const judulPoster = inputTahun || 'Masukkan Judul';
            const altText = document.getElementById('mediaAltText')?.value.trim() || selectedMediaTitle || (judulPoster === 'Masukkan Judul' ? 'Poster LHKPN' : `Poster ${judulPoster}`);
            
            // Format Accordion LHKPN Dropdown Item sesuai wadah dummy /lhkpn-report
            const accordionHtml = `
<div id="posterSisipTerbaru" class="lhkpn-accordion text-start mb-4">
    <div class="lhkpn-accordion-item is-open">
        <div class="lhkpn-accordion-toggle" role="button" tabindex="0" contenteditable="false">
            <span class="lhkpn-accordion-icon" contenteditable="false"><i class="fa-solid fa-minus"></i></span>
            <span class="lhkpn-accordion-tahun" contenteditable="true">${judulPoster}</span>
        </div>
        <div class="lhkpn-accordion-panel">
            <img src="${srcAkar(selectedMediaUrl)}" alt="${altText}" class="lhkpn-accordion-img" loading="lazy" />
        </div>
    </div>
</div>`;
            if (editor) {
                editor.insertContent(accordionHtml);

                // Kursor dipindah ke luar akordeon; tanpa paragraf pemisah, poster berikutnya
                // akan bersarang di dalam poster sebelumnya.
                const poster = editor.dom.get('posterSisipTerbaru');
                if (poster) {
                    poster.removeAttribute('id');
                    const rng = editor.dom.createRng();
                    rng.setStartAfter(poster);
                    rng.setEndAfter(poster);
                    editor.selection.setRng(rng);
                }
            }
            closeMediaModal();
        } else if (mediaTargetContext === 'editor') {
            const editor = tinymce.activeEditor;

            // SKENARIO 1: Author menargetkan cell tabel terpilih
            if (targetTableCell && editor && editor.dom.isChildOf(targetTableCell, editor.getBody())) {
                editor.undoManager.transact(function () {
                    targetTableCell.removeAttribute('data-mce-selected');
                    targetTableCell.removeAttribute('data-mce-first-selected');
                    targetTableCell.removeAttribute('data-mce-last-selected');

                    const namaTautan = teksAman(namaLinkTerkini(pangkasNamaTautan(selectedMediaTitle)));
                    const ikonTautan = isPdf
                        ? '<i class="fa-regular fa-file-pdf" style="font-size: 15px; color: #e11d48;"></i>'
                        : (isDoc
                            ? '<i class="fa-regular fa-file-word" style="font-size: 15px; color: #2563eb;"></i>'
                            : '<i class="fa-regular fa-file-lines" style="font-size: 15px; color: #64748b;"></i>');
                    const linkHtml = `<a href="${selectedMediaUrl}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; color: #0d6efd; text-decoration: none; font-weight: 500;">${ikonTautan}<span>${namaTautan}</span></a>`;
                    targetTableCell.innerHTML = linkHtml;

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

            // SKENARIO 2: Di luar tabel (paragraf editor), sisipkan kartu berkas atau gambar
            const labelText = teksAman(namaLinkTerkini(selectedMediaTitle || 'Berkas LHKPN'));
            
            if (isPdf) {
                const pdfHtml = `<p><a href="${selectedMediaUrl}" target="_blank" rel="noopener noreferrer" class="lhkpn-document-download lhkpn-doc-pdf" style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 16px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; color: #1e293b; text-decoration: none; font-weight: 500;"><i class="fa-solid fa-file-pdf" style="color: #e11d48; font-size: 22px;"></i> <span><strong>${labelText}</strong> <span style="font-size: 12px; color: #64748b; font-weight: normal;">(Dokumen PDF${sizeFormatted ? ' - ' + sizeFormatted : ''})</span></span></a></p><p>&nbsp;</p>`;
                if (editor) editor.insertContent(pdfHtml);
            } else if (isDoc) {
                const docHtml = `<p><a href="${selectedMediaUrl}" target="_blank" rel="noopener noreferrer" class="lhkpn-document-download lhkpn-doc-word" style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 16px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; color: #1e293b; text-decoration: none; font-weight: 500;"><i class="fa-solid fa-file-word" style="color: #2563eb; font-size: 22px;"></i> <span><strong>${labelText}</strong> <span style="font-size: 12px; color: #64748b; font-weight: normal;">(Dokumen Word${sizeFormatted ? ' - ' + sizeFormatted : ''})</span></span></a></p><p>&nbsp;</p>`;
                if (editor) editor.insertContent(docHtml);
            } else {
                const imgTag = `<p><img src="${srcAkar(selectedMediaUrl)}" alt="${labelText}" style="max-width: 100%; height: auto; border-radius: 4px;" /></p><p>&nbsp;</p>`;
                if (editor) editor.insertContent(imgTag);
            }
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

    function hapusMediaPustaka() {
        if (!selectedMediaId) return;
        document.getElementById('hapusPustakaNamaBerkas').innerText = selectedMediaTitle || 'Berkas terpilih';
        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
    }

    function eksekusiHapusMediaPustaka() {
        if (!selectedMediaId) return;
        const idDihapus = selectedMediaId;

        fetch(`/author/lhkpn-media/${idDihapus}`, {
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

        grid.innerHTML = '<div class="text-muted p-4 small" id="mediaLoadingIndicator"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka media LHKPN...</div>';

        const filterTipe = document.getElementById('filterMediaTipe');
        const filterTanggal = document.getElementById('filterMediaTanggal');
        const filterBulan = document.getElementById('filterMediaBulan');
        const filterTahun = document.getElementById('filterMediaTahun');

        const params = new URLSearchParams();
        // Rak ditentukan konteks modal yang sedang terbuka, jadi poster, dokumen,
        // dan gambar unggulan tidak lagi tampil bercampur di salah satu modal.
        params.set('rak', mediaTargetContext);
        if (filterTipe && filterTipe.value !== 'semua') params.set('tipe', filterTipe.value);
        if (filterTanggal && filterTanggal.value !== 'semua') params.set('tanggal', filterTanggal.value);
        if (filterBulan && filterBulan.value !== 'semua') params.set('bulan', filterBulan.value);
        if (filterTahun && filterTahun.value !== 'semua') params.set('tahun', filterTahun.value);

        fetch(`/author/lhkpn-media?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                const data = Array.isArray(res) ? res : (res && res.data ? res.data : []);
                grid.innerHTML = '';

                if (data.length === 0) {
                    const pesanRak = {
                        featured_image: 'Belum ada gambar unggulan LHKPN. Silakan unggah gambar di tab Unggah Berkas.',
                        poster: 'Belum ada poster LHKPN. Silakan unggah gambar poster di tab Unggah Berkas.',
                    };
                    grid.innerHTML = '<div class="text-muted p-4 small text-center w-100">'
                        + (pesanRak[mediaTargetContext] || 'Belum ada berkas dokumen LHKPN. Silakan unggah dokumen (PDF, DOCX, atau XLSX) di tab Unggah Berkas.')
                        + '</div>';
                    return;
                }

                let autoSelectTarget = null;
                data.forEach(item => {
                    const thumb = document.createElement('div');
                    thumb.className = 'media-thumb-item';
                    thumb.dataset.id = item.id;
                    thumb.dataset.path = item.file_path;
                    thumb.title = item.file_name;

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
                        <div class="media-thumb-caption" title="${item.file_name}">${item.file_name}</div>
                    `;

                    thumb.addEventListener('click', function() {
                        selectMediaItem(item, thumb);
                    });

                    thumb.addEventListener('dblclick', function() {
                        selectMediaItem(item, thumb);
                        applySelectedMedia();
                    });

                    grid.appendChild(thumb);

                    if (targetPreSelectPath && item.file_path === targetPreSelectPath) {
                        autoSelectTarget = { item, thumb };
                    }
                });

                if (autoSelectTarget) {
                    selectMediaItem(autoSelectTarget.item, autoSelectTarget.thumb);
                }
            })
            .catch(err => {
                console.error(err);
                grid.innerHTML = '<div class="text-danger p-4 small text-center w-100">Gagal memuat pustaka media LHKPN.</div>';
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

        const progressContainer = document.getElementById('uploadProgressContainer');
        const progressBar = document.getElementById('uploadProgressBar');
        const progressText = document.getElementById('uploadProgressText');
        if (progressContainer) progressContainer.style.display = 'block';
        if (progressBar) progressBar.style.width = '35%';
        if (progressText) progressText.innerText = 'Mengunggah ' + files.length + ' berkas...';

        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const tokenVal = tokenMeta ? tokenMeta.getAttribute('content') : '';

        fetch('{{ route('author.lhkpn.media.upload') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': tokenVal
            },
            body: formData
        })
        .then(async res => {
            if (progressBar) progressBar.style.width = '100%';
            const data = await res.json().catch(() => null);
            if (!res.ok) {
                let msg = 'Gagal mengunggah berkas.';
                if (data) {
                    if (data.errors) {
                        msg = Object.values(data.errors).flat().join('\n');
                    } else if (data.message) {
                        msg = data.message;
                    }
                }
                throw new Error(msg);
            }
            return data;
        })
        .then(data => {
            setTimeout(() => {
                if (progressContainer) progressContainer.style.display = 'none';
                if (progressBar) progressBar.style.width = '0%';
            }, 500);

            if (data && data.success && data.data && data.data.length > 0) {
                switchMediaTab('pustaka');
                loadMediaList(null, null, null, data.data[0].file_path);
            } else {
                alert((data && data.message) || 'Gagal mengunggah berkas.');
            }
        })
        .catch(err => {
            console.error(err);
            if (progressContainer) progressContainer.style.display = 'none';
            alert(err.message || 'Terjadi kesalahan saat mengunggah berkas.');
        });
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

        const hasil = bacaJugaArtikel.filter(function (a) {
            return a.title.toLowerCase().includes(kata);
        });

        if (hasil.length === 0) {
            const kosong = document.createElement('p');
            kosong.style.cssText = 'text-align:center; color:#6b7280; font-size:13px; padding:24px 0; margin:0;';
            kosong.textContent = bacaJugaArtikel.length === 0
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
            tinymce.activeEditor.insertContent('<p>[baca-juga slug="' + slug + '"]</p>');
        }
        closeBacaJugaPicker();
    }

    /**
     * Pratinjau Laporan LHKPN
     */
    const pratinjauDialog = document.getElementById('authorPreview');
    const tombolPratinjau = document.getElementById('btnPreviewArticle');
    let permintaanPratinjau = null;

    async function previewArticle(tambahRiwayat = true) {
        if (pratinjauDialog.open || permintaanPratinjau) return;

        const form = document.getElementById('formPostinganLhkpn');
        if (!form) return;

        if (tinymce.activeEditor) {
            tinymce.activeEditor.save();
        }

        const data = new FormData(form);
        const status = document.getElementById('authorPreviewStatus');
        status.hidden = true;
        status.textContent = '';
        tombolPratinjau.disabled = true;
        tombolPratinjau.setAttribute('aria-busy', 'true');

        if (tambahRiwayat) history.pushState({ ...history.state, authorPreview: true }, '');
        const permintaan = new AbortController();
        permintaanPratinjau = permintaan;

        function tampilkanGagal() {
            closeArticlePreview();
            status.textContent = 'Pratinjau tidak dapat dimuat. Silakan coba lagi.';
            status.hidden = false;
        }

        try {
            const response = await fetch('{{ route('author.lhkpn.preview') }}', {
                method: 'POST',
                body: data,
                signal: permintaan.signal,
                headers: { 'Accept': 'text/html' }
            });
            if (!response.ok || response.redirected) throw new Error('Pratinjau tidak tersedia');
            const html = await response.text();
            if (permintaan.signal.aborted) return;

            const frame = document.createElement('iframe');
            frame.title = 'Tampilan publik LHKPN';
            frame.className = 'author-preview-frame';
            frame.addEventListener('load', function () {
                if (permintaan.signal.aborted) return;

                // "Kembali" di bar staf hanya menutup pratinjau. Kalau dibiarkan sebagai
                // tautan, ia mengarah ke halaman form yang baru dimuat ulang sehingga
                // seluruh draf di editor dan poster yang sudah disisip hilang dari layar.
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

                // Akordeon tidak diikat di sini: halaman pratinjau yang dimuat ke iframe
                // sudah menjalankan bundelnya sendiri, dan listener keduanya yang ikut
                // menyimak klik di dokumen iframe.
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
        } finally {
            tombolPratinjau.disabled = false;
            tombolPratinjau.removeAttribute('aria-busy');
            permintaanPratinjau = null;
        }
    }

    function resetArticlePreview() {
        permintaanPratinjau?.abort();
        permintaanPratinjau = null;
        pratinjauDialog.querySelector('iframe')?.remove();
        if (pratinjauDialog.open) pratinjauDialog.close();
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

    window.addEventListener('popstate', function () {
        if (!history.state?.authorPreview) resetArticlePreview();
    });

    /**
     * Sidebar Widget Collapsible & Reorder
     */
    function toggleWidget(widgetId, event) {
        if (event) {
            if (event.target.closest('.btn-widget-order')) return;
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
            parent.appendChild(card);
        }

        card.classList.add('widget-moved-active');
        setTimeout(function() {
            card.classList.remove('widget-moved-active');
        }, 500);

        saveWidgetOrder();
    }

    function saveWidgetOrder() {
        const sidebar = document.querySelector('.author-create-sidebar');
        if (!sidebar) return;
        const ids = Array.from(sidebar.children).map(c => c.id).filter(Boolean);
        try {
            localStorage.setItem('author_lhkpn_widget_order', JSON.stringify(ids));
        } catch (e) {}
    }

    function restoreWidgetOrder() {
        try {
            const saved = localStorage.getItem('author_lhkpn_widget_order');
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

    /**
     * Inisialisasi Dropzone tab Unggah Berkas LHKPN
     */
    function initLhkpnDropzone() {
        const sliderDropzone = document.getElementById('sliderDropzone');
        const authorFileInput = document.getElementById('authorFileInput');

        if (!sliderDropzone || !authorFileInput) return;

        authorFileInput.addEventListener('click', (e) => e.stopPropagation());

        sliderDropzone.addEventListener('click', (e) => {
            if (e.target === authorFileInput) return;
            authorFileInput.click();
        });

        sliderDropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            sliderDropzone.classList.add('drag-over');
        });

        sliderDropzone.addEventListener('dragleave', () => {
            sliderDropzone.classList.remove('drag-over');
        });

        sliderDropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            sliderDropzone.classList.remove('drag-over');
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                handleMediaUpload(e.dataTransfer.files);
            }
        });

        authorFileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                handleMediaUpload(this.files);
                this.value = '';
            }
        });

        // Close backdrop & buttons
        document.querySelectorAll('[data-modal-close]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const targetId = this.dataset.modalClose;
                const m = document.getElementById(targetId);
                if (m) m.style.display = 'none';
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLhkpnDropzone);
    } else {
        initLhkpnDropzone();
    }

    /**
     * Inisialisasi Custom Vertical Scrollpad (Mentok di Ujung Kanan Layar)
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
</script>
@endsection