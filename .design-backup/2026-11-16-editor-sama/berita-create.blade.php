@extends('layouts.author')

@section('title', (isset($article) && $article) ? 'Sunting Postingan Berita - Dashboard Author' : 'Tambahkan Postingan Berita - Dashboard Author')

@section('content')
@php
    $modeSunting = isset($article) && $article;
    $labelStatus = ['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip'][$article->status ?? 'draft'] ?? 'Draf';
    $statusPrimer = ($article && $article->status === 'archived') ? 'archived' : 'published';
    $labelTombolPrimer = ($article && $article->status === 'published') ? 'Perbarui' : 'Terbitkan';
@endphp
<div class="author-create-wrapper">
    <div class="author-create-scroll-viewport" id="authorCreateScrollViewport">
    <form action="{{ $modeSunting ? route('author.articles.update', $article->id) : route('author.articles.store') }}" method="POST" id="formCreateArticle">
        @csrf
        @if($modeSunting)
            @method('PUT')
            <input type="hidden" name="slug" value="{{ old('slug', $article->slug) }}">
        @endif

        <div class="author-create-layout">
            <!-- Kolom Kiri: Form Utama Konten Berita -->
            <div class="author-create-main">
                <div class="author-create-title-row">
                    @if($modeSunting)
                        <a href="{{ route('author.dashboard') }}" class="admin-back-circle-btn" title="Kembali ke Semua Postingan">
                            <i class="fa-solid fa-circle-arrow-left"></i>
                        </a>
                    @endif
                    <h1 class="author-create-page-title">{{ $modeSunting ? 'Edit Postingan Berita' : 'Tambahkan Postingan Berita' }}</h1>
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
                    <label for="article-title" class="author-input-heading">{{ $modeSunting ? 'Judul Berita' : 'Tambahkan Judul' }}</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="article-title" 
                        class="author-title-input" 
                        placeholder="" 
                        value="{{ old('title', $article->title ?? '') }}"
                        required 
                        autocomplete="off"
                    >
                </div>

                <!-- Action Toolbar di atas Editor -->
                <div class="author-editor-toolbar-top">
                    <button type="button" class="btn-editor-addon" onclick="openMediaForEditor()">
                        <i class="fa-regular fa-image"></i>
                        <span>Tambahkan Media</span>
                    </button>
                    <button type="button" class="btn-editor-addon" onclick="openBacaJugaPicker()">
                        <i class="fa-solid fa-link"></i>
                        <span>Baca juga</span>
                    </button>
                </div>

                <!-- Rich Text Editor TinyMCE Wrapper -->
                <div class="author-editor-wrapper">
                    <textarea name="content" id="article-editor">{{ old('content', $article->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- Kolom Kanan: Sidebar Widgets -->
            <div class="author-create-sidebar">
                <!-- WIDGET 1: Gambar Andalan / Gambar Galeri (berubah saat jenis Foto dipilih) -->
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
                            $gambarAndalanLama = old('featured_image', $article->featured_image ?? null);
                            $videoAndalanLama = old('featured_video', $article->featured_video ?? null);
                            $galeriLama = collect(old('gallery_images', $article?->images->pluck('file_path')->all() ?? []))
                                ->map(fn ($path) => ['path' => $path, 'url' => asset(ltrim($path, '/'))])
                                ->values()
                                ->all();
                        @endphp

                        <!-- Panel Gambar Andalan: dipakai semua kategori kecuali Foto -->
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

                        <!-- Panel Video Andalan: tampil hanya untuk jenis Video -->
                        <div id="paneVideoAndalan" style="display: none;">
                            <input type="hidden" name="featured_video" id="featured_video_input" value="{{ $videoAndalanLama }}">

                            <!-- State 1: Belum ada video — poster bawaan yang tampil di halaman berita -->
                            <div id="featuredVideoEmptyState" class="featured-image-empty-state" @if($videoAndalanLama) style="display: none;" @endif>
                                <div class="featured-image-preview-box">
                                    <img src="{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}" alt="Poster video bawaan">
                                </div>
                                <p class="author-galeri-hint">
                                    Belum ada video dipilih. Gambar unggulan berita yang tampil sebagai poster sampai Anda menambahkan video andalan.
                                </p>
                                <div class="featured-image-action-links">
                                    <button type="button" class="author-featured-btn" onclick="openMediaForFeaturedVideo()">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>Tambahkan Video Andalan</span>
                                    </button>
                                </div>
                            </div>

                            <!-- State 2: Video telah dipilih -->
                            <div id="featuredVideoSelectedState" class="featured-image-selected-state" @if(!$videoAndalanLama) style="display: none;" @endif>
                                <div class="featured-image-preview-box author-video-preview-box">
                                    <video id="featuredVideoPreview" controls preload="metadata"
                                           src="{{ $videoAndalanLama ? asset(ltrim($videoAndalanLama, '/')) : '' }}"></video>
                                </div>
                                <div class="featured-image-action-links">
                                    <button type="button" class="author-featured-btn" onclick="openMediaForFeaturedVideo()">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                        <span>Ganti Video</span>
                                    </button>
                                    <button type="button" class="author-featured-btn author-featured-btn-danger" onclick="removeFeaturedVideo()">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus Video</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Gambar Galeri: tampil hanya untuk jenis Foto -->
                        <div id="paneGambarGaleri" style="display: none;">
                            <div id="galeriHiddenInputs"></div>

                            <div class="featured-image-empty-state">
                                <div class="featured-image-action-links">
                                    <button type="button" class="author-featured-btn" onclick="openMediaForGaleri()">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>Tambahkan Gambar</span>
                                    </button>
                                </div>
                            </div>

                            <p class="author-galeri-hint" id="galeriKosong" @if($galeriLama) style="display: none;" @endif>
                                Belum ada gambar galeri. Foto pertama akan ditampilkan sebagai gambar header di halaman berita.
                            </p>

                            <div class="author-galeri-list" id="galeriList"></div>

                            <p class="author-galeri-jumlah" id="galeriJumlah"></p>
                        </div>
                    </div>
                </div>

                <!-- WIDGET 2: Jenis Postingan (pilihan tunggal, default Berita) -->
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
                                        class="author-checkbox-input js-jenis-postingan"
                                        @checked(old('jenis', $article->jenis ?? 'berita') === $jenisKey)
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
                        <div class="author-widget-checklist">
                            @foreach($categories as $cat)
                                <label class="author-checkbox-item" for="create-cat-{{ $cat->id }}">
                                    <input 
                                        type="checkbox" 
                                        name="category_ids[]" 
                                        value="{{ $cat->id }}" 
                                        id="create-cat-{{ $cat->id }}" 
                                        class="author-checkbox-input"
                                        @checked(in_array((string) $cat->id, array_map('strval', (array) old('category_ids', $article?->categories->pluck('id')->all() ?? [])), true))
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
                                <span class="publish-meta-text">Terbitkan: <strong>{{ $modeSunting && $article->published_at ? $article->published_at->translatedFormat('j F Y H:i') : 'Segera' }}</strong></span>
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

<dialog id="authorPreview" class="author-preview" aria-label="Pratinjau berita"></dialog>

<!-- =========================================================================
     MODAL PUSTAKA MEDIA (GAMBAR ANDALAN & INSERT MEDIA KE TINYMCE)
     ========================================================================= -->
<div id="modalGambarUnggulan" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-photo-film me-2 text-primary"></i> <span id="mediaModalTitle">Gambar Unggulan Berita</span>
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
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMedia" onclick="loadMediaList(null, null, null, selectedMediaPath)">Saring</button>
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
                            <h4 class="media-sidebar-heading" id="mediaSidebarPreviewHeading">Pratinjau Gambar</h4>
                            <div class="media-preview-box">
                                <img src="" alt="Pratinjau Gambar" id="mediaSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <video id="mediaSidebarPreviewVideo" class="media-preview-video" controls preload="metadata" style="display: none;"></video>
                                <div id="mediaPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-image"></i>
                                    <span id="mediaPreviewEmptyText">Pilih gambar dari daftar di sebelah kiri</span>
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

            <!-- TAB 2: UNGGAH GAMBAR (desain sama dengan modal slider editor) -->
            <div class="slider-tab-pane" id="tabUnggahGambar" style="display: none;">
                <div class="slider-dropzone-wrapper">
                    <div class="slider-dropzone-box" id="sliderDropzone">
                        <div class="slider-dropzone-inner">
                            <svg class="slider-dropzone-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 32V38C8 39.1 8.9 40 10 40H38C39.1 40 40 39.1 40 38V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <path d="M14 22L24 12L34 22" stroke="#9ca3af" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 12V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <rect x="8" y="8" width="32" height="32" rx="6" stroke="#9ca3af" stroke-width="2.5" stroke-dasharray="4 4" fill="none"/>
                            </svg>
                            <p class="slider-dropzone-main-text" id="mediaDropzoneMainText">Click or drag files to this area to upload.</p>
                            <p class="slider-dropzone-sub-text" id="mediaDropzoneSubText">You can upload up to 10 files.</p>
                            <input type="file" id="authorFileInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" style="display: none;">
                        </div>
                    </div>
                    <p class="slider-dropzone-footer-note" id="mediaUploadFootnote">Ukuran Maksimal Unggahan Berkas: 5mb</p>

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
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnApplyMedia" onclick="applySelectedMedia()">
                Terapkan Perubahan
            </button>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL PENYISIP "BACA JUGA"
     Penanda [baca-juga slug=...] ditanami di konten; halaman berita menggantinya
     dengan kotak "Baca juga:" berisi judul + tautan artikel terkait.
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
            <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus gambar andalan dari berita ini?</p>
            <p class="text-muted small mt-2 mb-0">
                Gambar hanya dilepas dari berita ini; berkas aslinya tetap ada di Pustaka Media.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusGambar">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="hapusGambarAndalan()">Ya, Hapus Gambar</button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS VIDEO ANDALAN (desain sama dengan modal hapus gambar) -->
<div id="modalKonfirmasiHapusVideo" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Video Andalan
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusVideo">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus video andalan dari berita ini?</p>
            <p class="text-muted small mt-2 mb-0">
                Video hanya dilepas dari berita ini; berkas aslinya tetap ada di Pustaka Media.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusVideo">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="hapusVideoAndalan()">Ya, Hapus Video</button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA (label Gambar/Video diisi lewat JS) -->
<div id="modalKonfirmasiHapusPustaka" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <span id="hapusPustakaJudulModal">Hapus Gambar</span>
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKonfirmasiHapusPustaka">&times;</button>
        </div>

        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-1">
                Apakah Anda yakin ingin menghapus <span id="hapusPustakaJenisText">gambar</span> berikut dari Pustaka Media?
            </p>
            <p class="fw-bold text-dark fs-6 mb-0" id="hapusPustakaNamaBerkas">-</p>
            <p class="text-muted small mt-2 mb-0">
                Hanya datanya yang dilepas dari Pustaka Media; berkas aslinya tetap ada di folder proyek.
            </p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusPustaka">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnYaHapusPustaka" onclick="eksekusiHapusMediaPustaka()">Ya, Hapus Gambar</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- TinyMCE CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    // State Tracker
    let mediaTargetContext = 'featured_image'; // featured_image | featured_video | galeri | editor
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaUrl = null;
    let selectedMediaTitle = null;
    // Text Alt terisi otomatis dari judul; tulisan tangan author tidak ditimpa selama modal terbuka.
    let altDitulisTangan = false;
    // Galeri: Pustaka Media bisa dicentang banyak sekaligus; path -> { path, url }.
    let galeriCentang = new Map();

    // Daftar gambar galeri (kategori Foto): { path: '/images/...', url: 'http://...' }
    let galeriPaths = @json($galeriLama);

    // Nomor berita yang sedang disunting; kosong untuk postingan baru.
    let beritaId = @json($article->id ?? null);

    // Kandidat berita published untuk penyisip "Baca juga" (dikirim controller).
    let bacaJugaArtikel = @json($bacaJugaArtikel);

    /**
     * Ubah src gambar apa pun menjadi bentuk akar: "../../storage/x.jpg" dan
     * "http://host:8006/storage/x.jpg" sama-sama menjadi "/storage/x.jpg".
     */
    function srcAkar(nilai) {
        return nilai.replace(/^https?:\/\/[^/]+/i, '').replace(/^(\.\.\/|\.\/)+/, '/');
    }

    function normalisasiSrcGambar(html) {
        return (html || '').replace(/(<img\b[^>]*?\bsrc=["'])([^"']+)(["'])/gi,
            (seluruh, buka, nilai, tutup) => buka + srcAkar(nilai) + tutup);
    }

    // Inisialisasi TinyMCE Editor
    document.addEventListener('DOMContentLoaded', function () {
        restoreWidgetOrder();

        // Gambar lama ada yang tersimpan dengan src relatif (../../storage/...), jadi
        // di halaman berkedalaman lain gambarnya tidak tampil dan disisipkan ulang.
        const areaKonten = document.getElementById('article-editor');
        if (areaKonten) areaKonten.value = normalisasiSrcGambar(areaKonten.value);

        // Iframe editor terpisah dari CSS induk: baca warna tema saat init (tema dipasang pre-paint di <head>).
        const gayaTema = getComputedStyle(document.documentElement);
        const latarEditor = gayaTema.getPropertyValue('--adm-input-bg').trim() || '#ffffff';
        const teksEditor = gayaTema.getPropertyValue('--adm-input-text').trim() || '#1e293b';

        // Palet lengkap ala Word: 10 kolom warna tema (baris dasar + lima tingkat
        // terang/gelap) disusul 10 warna standar. Menu sorot memakai 15 warna tetap.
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
        // TinyMCE menolak array objek untuk color_map; processor-nya hanya menerima
        // deret string berpasangan [hex, nama, hex, nama, ...].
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

        tinymce.init({
            selector: '#article-editor',
            height: 560,
            menubar: false,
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
            // Dua deret ala pita Word: deret 1 = menyunting huruf & warna, deret 2 = paragraf & sisipan.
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
            // 10 kolom ala Word: 60 warna tema + 10 standar memenuhi 7 baris penuh,
            // jadi blok "Warna terakhir" selalu mulai di baris baru. Menu sorotan
            // memakai palet tetap 15 warna dengan 5 kolom seperti Word.
            color_map: PALET_WORD,
            color_cols: 10,
            color_map_background: PALET_SOROT,
            color_cols_background: 6,
            content_style: 'body { font-family: Georgia, serif; font-size: 12pt; color: ' + teksEditor + '; background-color: ' + latarEditor + '; line-height: 1.6; }'
                + {{ Illuminate\Support\Js::from(file_get_contents(resource_path('css/berita/tabel.css'))) }},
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
            // URL disimpan apa adanya: relatif membuat gambar hanya tampil di
            // halaman dengan kedalaman folder yang sama.
            relative_urls: false,
            remove_script_host: false,
            convert_urls: false,
            setup: function (editor) {
                // Penspasian Baris dan Paragraf ala Word
                const IKON_SPASI_SEBELUM = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M12 2.5v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '<line x1="5" y1="12.5" x2="19" y2="12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="16.5" x2="19" y2="16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="20.5" x2="19" y2="20.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '</svg>';

                const IKON_SPASI_SESUDAH = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<line x1="5" y1="3.5" x2="19" y2="3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="7.5" x2="19" y2="7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="11.5" x2="19" y2="11.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<path d="M12 16v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '</svg>';

                const dapatkanBlokTerpilih = function () {
                    const terpilih = editor.selection.getSelectedBlocks();
                    if (terpilih && terpilih.length) return terpilih;
                    const awal = editor.selection.getStart() || editor.getBody();
                    const blok = editor.dom.getParent(awal, editor.dom.isBlock);
                    return blok ? [blok] : (editor.getBody() ? [editor.getBody()] : []);
                };

                const punyaSpasiSebelum = function (blok) {
                    if (!blok || !blok.length) return false;
                    return blok.some(function (el) {
                        const mt = el.style && el.style.marginTop;
                        return mt && mt !== '0' && mt !== '0px' && mt !== '0pt';
                    });
                };

                const punyaSpasiSesudah = function (blok) {
                    if (!blok || !blok.length) return false;
                    return blok.some(function (el) {
                        const mb = el.style && el.style.marginBottom;
                        return mb && mb !== '0' && mb !== '0px' && mb !== '0pt';
                    });
                };

                const toggleSpasiSebelum = function () {
                    editor.undoManager.transact(function () {
                        const blok = dapatkanBlokTerpilih();
                        if (!blok.length) return;
                        const ada = punyaSpasiSebelum(blok);
                        blok.forEach(function (el) {
                            if (ada) {
                                editor.dom.setStyle(el, 'margin-top', '');
                                if (!el.getAttribute('style')) el.removeAttribute('style');
                            } else {
                                editor.dom.setStyle(el, 'margin-top', '12pt');
                            }
                        });
                        editor.nodeChanged();
                    });
                };

                const toggleSpasiSesudah = function () {
                    editor.undoManager.transact(function () {
                        const blok = dapatkanBlokTerpilih();
                        if (!blok.length) return;
                        const ada = punyaSpasiSesudah(blok);
                        blok.forEach(function (el) {
                            if (ada) {
                                editor.dom.setStyle(el, 'margin-bottom', '0');
                            } else {
                                editor.dom.setStyle(el, 'margin-bottom', '12pt');
                            }
                        });
                        editor.nodeChanged();
                    });
                };

                // Sinkronisasi status aktif tombol perataan (Align Left / Align Right) mengikuti arah teks (LTR / RTL)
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
                editor.on('ExecCommand', function (event) {
                    const cmd = (event.command || '').toLowerCase();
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

                editor.on('BeforeExecCommand', function (event) {
                    if (event.command.toLowerCase() !== 'fontname') return;

                    const dom = editor.dom;
                    const tubuh = editor.getBody();
                    const rentang = editor.selection.getRng();
                    const sel = new Set(dom.select('td[data-mce-selected], th[data-mce-selected]', tubuh));
                    const tabel = dom.select('table', tubuh).filter(function (item) {
                        const batas = dom.createRng();
                        batas.selectNode(item);
                        return rentang.compareBoundaryPoints(Range.START_TO_START, batas) <= 0
                            && rentang.compareBoundaryPoints(Range.END_TO_END, batas) >= 0;
                    });
                    tabel.forEach(function (item) {
                        dom.select('td, th', item).forEach(function (itemSel) { sel.add(itemSel); });
                    });
                    if (!sel.size) return;

                    event.preventDefault();
                    editor.undoManager.transact(function () {
                        editor.formatter.apply('fontname', { value: event.value });
                        tabel.forEach(function (item) { dom.setStyle(item, 'font-family', event.value); });
                        sel.forEach(function (item) {
                            // Font sel juga berlaku untuk teks baru; gaya anak tidak boleh menimpanya.
                            dom.select('[style]', item).forEach(function (anak) {
                                if (anak.style.fontFamily) dom.setStyle(anak, 'font-family', '');
                            });
                            dom.setStyle(item, 'font-family', event.value);
                        });
                    });
                    editor.nodeChanged();
                });

                // Riwayat warna milik author: dipakai bersama oleh menu warna teks,
                // sorotan, dan sel tabel, lalu tampil di bawah palet bawaan.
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
                        // Menu teks native membaca kunci TinyMCE saat dibuka; tanpa
                        // sinkron ini warna dari sel/dialog baru muncul setelah reload.
                        localStorage.setItem('tinymce-custom-colors-forecolor', JSON.stringify(warnaTerakhir));
                    } catch (error) {
                        // Browser bisa menolak penyimpanan; riwayat warna bukan syarat menyunting.
                    }
                };
                editor.on('ExecCommand', function (event) {
                    // Warna sorotan tidak masuk riwayat: paletnya tetap ala Word.
                    if (event.command === 'mceApplyTextcolor' && event.ui !== 'hilitecolor') catatWarna(event.value);
                });

                // Mode sorotan ala Word: selama aktif, setiap seleksi teks baru
                // langsung disorot dengan warna terpilih sampai penulis menekan
                // Stop Highlighting. Bookmark memastikan seleksi yang sama tidak
                // disorot berulang kali (tanpa menumpuk undo).
                let warnaSorot = null;
                let bookmarkSorot = null;
                let menuSorotTerbuka = null;
                const segarkanBarSorot = function () {
                    // Path bar ikut dirender ulang oleh TinyMCE saat state tombol
                    // berubah, jadi warna disimpan di variabel CSS, bukan inline.
                    document.documentElement.style.setProperty('--bnn-warna-sorot', warnaSorot || '#FFFF00');
                };
                const segarkanMenuSorot = function () {
                    if (!menuSorotTerbuka || !menuSorotTerbuka.isConnected) return;
                    menuSorotTerbuka.querySelectorAll('.author-baris-sorot').forEach(function (node) {
                        node.classList.toggle('author-nonaktif', !warnaSorot);
                        node.setAttribute('aria-disabled', warnaSorot ? 'false' : 'true');
                    });
                };
                const hentikanSorot = function () {
                    warnaSorot = null;
                    bookmarkSorot = null;
                    segarkanBarSorot();
                    segarkanMenuSorot();
                };
                const sorotSeleksi = function () {
                    if (!warnaSorot || editor.selection.isCollapsed()) return;
                    const tanda = JSON.stringify(editor.selection.getBookmark(2, true));
                    if (tanda === bookmarkSorot) return;
                    editor.execCommand('mceApplyTextcolor', 'hilitecolor', warnaSorot);
                    bookmarkSorot = JSON.stringify(editor.selection.getBookmark(2, true));
                };
                editor.on('mouseup keyup', sorotSeleksi);
                editor.on('ExecCommand', function (event) {
                    if (event.command === 'mceApplyTextcolor' && event.ui === 'hilitecolor') {
                        warnaSorot = event.value;
                        bookmarkSorot = null;
                        segarkanBarSorot();
                        segarkanMenuSorot();
                    }
                    if (event.command === 'mceRemoveTextcolor' && event.ui === 'hilitecolor') bookmarkSorot = null;
                });
                const jagaTombolSorot = function (node, aksi) {
                    node.addEventListener('click', function (e) {
                        if (!warnaSorot) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                            return;
                        }
                        if (aksi) aksi();
                    }, true);
                    node.addEventListener('keydown', function (e) {
                        if (!warnaSorot && (e.key === 'Enter' || e.key === ' ')) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                        }
                    }, true);
                };

                // Menu warna teks bawaan membaca riwayatnya sendiri dari LocalStorage.
                // Disamakan sekali di awal (sebelum menu pertama dibuka) supaya menu
                // teks dan sel tabel menampilkan daftar yang sama; entri lama dipertahankan.
                ['forecolor'].forEach(function (format) {
                    const kunciBawaan = 'tinymce-custom-colors-' + format;
                    try {
                        const lama = JSON.parse(localStorage.getItem(kunciBawaan) || '[]');
                        const gabung = warnaTerakhir.concat(Array.isArray(lama) ? lama : [])
                            .filter(function (n) { return typeof n === 'string' && polaHex.test(n); })
                            .map(function (n) { return n.toUpperCase(); })
                            .filter(function (n, i, daftar) { return daftar.indexOf(n) === i; })
                            .slice(0, MAKS_WARNA);
                        localStorage.setItem(kunciBawaan, JSON.stringify(gabung));
                    } catch (error) {
                        // Riwayat bawaan tidak bisa disamakan; menu tetap berjalan dengan daftarnya sendiri.
                    }
                });

                // windowManager baru tersedia saat init; semua pemilih warna bawaan memakai jalur ini.
                editor.on('init', function () {
                    const bukaDialog = editor.windowManager.open.bind(editor.windowManager);
                    const pipetTersedia = window.isSecureContext && typeof window.EyeDropper === 'function';

                    // Ikon pipet ala Word, ikon saja, di kanan kotak pratinjau warna.
                    const pasangPipet = function (api, picker, bukaUlang) {
                        const dialog = [...document.querySelectorAll('.tox-dialog')].reverse().find(function (item) {
                            return item.querySelector('.tox-rgba-preview') && !item.querySelector('.author-pipet-tombol');
                        });
                        if (!dialog) return;

                        const pratinjau = dialog.querySelector('.tox-rgba-preview');
                        const wadah = document.createElement('div');
                        wadah.className = 'author-pipet-wadah';
                        pratinjau.parentNode.insertBefore(wadah, pratinjau);
                        wadah.appendChild(pratinjau);

                        const tombol = document.createElement('button');
                        tombol.type = 'button';
                        tombol.className = 'author-pipet-tombol';
                        tombol.disabled = !pipetTersedia;
                        tombol.title = pipetTersedia
                            ? 'Ambil warna layar'
                            : 'Pipet tidak tersedia di browser ini. Gunakan Chrome atau Edge, atau pilih warna secara manual.';
                        tombol.setAttribute('aria-label', 'Ambil warna layar');
                        tombol.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.71 5.63l-2.34-2.34a1 1 0 0 0-1.41 0l-3.12 3.12-1.23-1.21-1.41 1.41 1.42 1.42L3 16.25V21h4.75l8.92-8.92 1.42 1.42 1.41-1.41-1.22-1.22 3.12-3.12a1 1 0 0 0 .31-1.12zM6.92 19L5 17.08l8.06-8.06 1.92 1.92L6.92 19z"/></svg>';
                        wadah.appendChild(tombol);

                        let sedangMengambil = false;
                        tombol.addEventListener('click', function () {
                            if (!pipetTersedia || sedangMengambil) return;
                            sedangMengambil = true;
                            const warnaSebelumnya = api.getData();
                            // Modal ditutup dulu supaya pipet bisa menunjuk warna di luar
                            // dialog (mis. kepala tabel); hasilnya membuka modal yang sama.
                            api.close();
                            new window.EyeDropper().open().then(function (hasil) {
                                bukaUlang({ [picker.name]: hasil.sRGBHex });
                            }).catch(function (error) {
                                bukaUlang(warnaSebelumnya);
                                if (error.name !== 'AbortError') {
                                    editor.windowManager.alert('Warna belum dapat diambil. Coba lagi atau pilih warna secara manual.');
                                }
                            });
                        });
                    };

                    editor.windowManager.open = function (config, params) {
                        const picker = config.body?.type === 'panel'
                            ? config.body.items.find(function (item) { return item.type === 'colorpicker'; })
                            : null;
                        if (!picker) return bukaDialog(config, params);

                        const bukaUlang = function (data) {
                            return editor.windowManager.open({
                                ...config,
                                initialData: { ...config.initialData, ...data }
                            }, params);
                        };
                        const api = bukaDialog(config, params);
                        pasangPipet(api, picker, bukaUlang);
                        return api;
                    };

                    // Ikon footer ala Word: kotak kosong untuk No Color dan palet
                    // bertitik warna untuk More Colors. Keduanya punya viewBox
                    // supaya ikut mengecil utuh, tidak terpotong seperti ikon oxide.
                    const IKON_NOCOLOR = '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                        '<rect x="4.5" y="4.5" width="15" height="15" rx="2" fill="none" stroke="currentColor" stroke-opacity="0.55" stroke-width="1.6"/></svg>';
                    const IKON_MORE = '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                        '<path d="M12 3a9 9 0 0 0 0 18c1 0 1.6-.6 1.6-1.4 0-.4-.15-.75-.4-1.05-.24-.3-.39-.65-.39-1.05 0-.8.65-1.45 1.45-1.45H16a5 5 0 0 0 5-5c0-4.42-4.03-8-9-8Z" fill="none" stroke="currentColor" stroke-width="1.6"/>' +
                        '<circle cx="7.6" cy="10.4" r="1.5" fill="#e11d48"/>' +
                        '<circle cx="10.8" cy="7.4" r="1.5" fill="#f59e0b"/>' +
                        '<circle cx="14.8" cy="8.6" r="1.5" fill="#2dc26b"/>' +
                        '<circle cx="16.4" cy="12.2" r="1.5" fill="#3598db"/></svg>';

                    // Menyusun menu warna ala Word: label seksi, riwayat di bawah
                    // palet, lalu baris footer penuh (No Color / More Colors... atau
                    // No Color / Stop Highlighting khusus menu sorotan).
                    const hiasMenuWarna = function (menu) {
                        if (menu.dataset.warnaWord) return;
                        menu.dataset.warnaWord = '1';
                        const wadah = menu.querySelector('.tox-swatches');
                        const baris = Array.prototype.slice.call(menu.querySelectorAll('.tox-swatches__row'));
                        const sorot = baris.length > 0 && (baris[0].children.length === 5 || baris[0].children.length === 6);
                        const hapus = menu.querySelector('.tox-swatch--remove');
                        const picker = menu.querySelector('.tox-swatches__picker-btn');
                        // Node asli dipindah (bukan diklon) supaya aksi bawaannya tetap hidup.
                        if (hapus) hapus.remove();
                        if (picker) picker.remove();
                        baris.forEach(function (r) { if (!r.children.length) r.remove(); });
                        const barisPalet = sorot ? 3 : 7;
                        if (sorot) {
                            // Menu sorotan hanya palet tetap: tanpa riwayat & More Colors.
                            baris.slice(barisPalet).forEach(function (r) { r.remove(); });
                            menuSorotTerbuka = menu;
                        } else {
                            const label = function (teks, sebelum) {
                                const div = document.createElement('div');
                                div.className = 'author-warna-label';
                                div.textContent = teks;
                                wadah.insertBefore(div, sebelum);
                            };
                            label('Warna tema', baris[0]);
                            label('Warna standar', baris[6]);
                            const riwayat = baris.slice(barisPalet).find(function (r) {
                                return r.querySelector('.tox-swatch[data-mce-color]');
                            });
                            if (riwayat) label('Warna terakhir', riwayat);
                        }
                        const barisFooter = function (node, teks, ikon) {
                            const row = document.createElement('div');
                            row.className = 'tox-swatches__row author-warna-baris';
                            node.classList.add('author-baris-footer');
                            const svgLama = node.querySelector('svg');
                            if (svgLama) svgLama.remove();
                            if (ikon) node.insertAdjacentHTML('afterbegin', ikon);
                            const span = document.createElement('span');
                            span.className = 'author-warna-teks';
                            span.textContent = teks;
                            node.appendChild(span);
                            row.appendChild(node);
                            wadah.appendChild(row);
                            return node;
                        };
                        if (hapus) {
                            const nodeNo = barisFooter(hapus, 'No Color', IKON_NOCOLOR);
                            // No Color selalu aktif: tugasnya menghapus sorotan seleksi,
                            // bukan menghentikan mode; mode sorot ikut berhenti bila hidup.
                            if (sorot) nodeNo.addEventListener('click', function () {
                                if (warnaSorot) hentikanSorot();
                            });
                        }
                        if (sorot) {
                            const stop = document.createElement('button');
                            stop.type = 'button';
                            stop.className = 'author-stop-highlight author-baris-sorot';
                            jagaTombolSorot(barisFooter(stop, 'Stop Highlighting', null), hentikanSorot);
                            segarkanMenuSorot();
                        } else if (picker) {
                            barisFooter(picker, 'More Colors...', IKON_MORE);
                        }
                    };
                    segarkanBarSorot();
                    const hiasMenuSpasi = function (menu) {
                        if (!menu || menu.dataset.spasiWord) return;
                        const items = Array.prototype.slice.call(menu.querySelectorAll('.tox-collection__item'));
                        if (!items.length) return;

                        const labels = items.map(function (it) {
                            const lbl = it.querySelector('.tox-collection__item-label');
                            return lbl ? lbl.textContent.trim() : '';
                        });

                        const adalahMenuSpasi = labels.some(function (t) {
                            return t === '1.0' || t === '1.15' || t === '1.5' || t === '2.0' || t === '2.5' || t === '3.0'
                                || t === '1' || t === '1.1' || t === '1.2' || t === '2'
                                || t.includes('Space Before Paragraph');
                        });

                        if (!adalahMenuSpasi) return;
                        menu.dataset.spasiWord = '1';
                        menu.classList.add('author-menu-spasi');

                        const adaSebelum = items.some(function (it) {
                            return it.textContent.includes('Space Before Paragraph');
                        });

                        if (adaSebelum) {
                            items.forEach(function (it) {
                                const lbl = it.querySelector('.tox-collection__item-label');
                                if (!lbl) return;
                                const txt = lbl.textContent.trim();
                                if (txt.includes('Before Paragraph')) lbl.innerHTML = txt.replace('Before', '<u>B</u>efore');
                                if (txt.includes('After Paragraph')) lbl.innerHTML = txt.replace('After', '<u>A</u>fter');
                            });
                            return;
                        }

                        // Menu lineheight bawaan: tambahkan pemisah dan tombol Add/Remove Space
                        const container = menu.querySelector('.tox-collection__group') || menu;
                        const blok = dapatkanBlokTerpilih();
                        const punyaSebelum = punyaSpasiSebelum(blok);
                        const punyaSesudah = punyaSpasiSesudah(blok);

                        const sep = document.createElement('div');
                        sep.className = 'tox-separator author-spasi-separator';
                        container.appendChild(sep);

                        const buatItemSpasi = function (teksHtml, ikonSvg, aksi) {
                            const item = document.createElement('div');
                            item.className = 'tox-collection__item author-menu-spasi-item';
                            item.setAttribute('role', 'menuitem');
                            item.setAttribute('tabindex', '-1');

                            const iconWrap = document.createElement('div');
                            iconWrap.className = 'tox-collection__item-icon';
                            iconWrap.innerHTML = ikonSvg;

                            const label = document.createElement('div');
                            label.className = 'tox-collection__item-label';
                            label.innerHTML = teksHtml;

                            item.appendChild(iconWrap);
                            item.appendChild(label);

                            item.addEventListener('mouseenter', function () {
                                item.classList.add('tox-collection__item--active');
                            });
                            item.addEventListener('mouseleave', function () {
                                item.classList.remove('tox-collection__item--active');
                            });

                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                e.stopPropagation();
                                aksi();
                                const aux = document.querySelector('.tox-tinymce-aux');
                                if (aux) {
                                    const menus = aux.querySelectorAll('.tox-menu');
                                    menus.forEach(function (m) { m.remove(); });
                                }
                            });

                            container.appendChild(item);
                        };

                        buatItemSpasi(
                            punyaSebelum ? 'Remove Space <u>B</u>efore Paragraph' : 'Add Space <u>B</u>efore Paragraph',
                            IKON_SPASI_SEBELUM,
                            toggleSpasiSebelum
                        );

                        buatItemSpasi(
                            punyaSesudah ? 'Remove Space <u>A</u>fter Paragraph' : 'Add Space <u>A</u>fter Paragraph',
                            IKON_SPASI_SESUDAH,
                            toggleSpasiSesudah
                        );
                    };

                    const aux = document.querySelector('.tox-tinymce-aux');
                    if (aux) {
                        new MutationObserver(function (catatan) {
                            catatan.forEach(function (item) {
                                item.addedNodes.forEach(function (node) {
                                    if (node.nodeType !== 1) return;
                                    if (node.matches('.tox-swatches-menu')) hiasMenuWarna(node);
                                    node.querySelectorAll('.tox-swatches-menu').forEach(hiasMenuWarna);
                                    if (node.matches('.tox-menu')) hiasMenuSpasi(node);
                                    node.querySelectorAll('.tox-menu').forEach(hiasMenuSpasi);
                                });
                            });
                        }).observe(aux, { childList: true, subtree: true });
                    }
                });

                // Tombol backcolor bawaan hanya mewarnai teks (membungkus <span>), jadi sel
                // tabelnya tetap bening. Alat ini menulis ke td/th lewat formatter sel tabel,
                // dan meniru alat warna tetangganya: bar warna aktif pada ikon + palet kotak.
                const kelasBarSel = 'tox-icon-sel-tabel__color';
                const kelasCoretSel = 'tox-icon-sel-tabel__coret';
                const kelasBingkaiSel = 'tox-icon-sel-tabel__bingkai';
                // Default putih (sama seperti warna bayangan Word). Kotak putih butuh
                // garis tepi supaya tidak hilang di toolbar; coret merah muncul saat
                // pemakai memilih "Hapus warna".
                const warnaSel = { nilai: '#ffffff' };
                let apiWarnaSel = null;

                // Ember (gagang + bibir + badan berongga) dengan setetes cat, lalu bar
                // warna, garis tepi bar, dan coret merah. Tiga path terakhir diisi lewat
                // api.setIconFill jadi tidak diberi atribut fill; bentuk embernya ikut
                // warna ikon tema seperti alat warna lain.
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

                // Pengatur garis tabel ala Word. Formatter bawaan TinyMCE hanya bisa
                // mewarnai/tebalkan border sel secara seragam, jadi setiap sisi ditulis
                // langsung sebagai inline style pada td/th supaya bisa per sisi.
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

                // Kotak pembatas seleksi: satu sel = 1x1, blok sel = wilayah yang lebih besar.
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

                // Ganti tebal/pola/warna dipakai ulang pada garis yang sudah ada,
                // supaya tidak tiba-tiba menggambar border baru di sel yang polos.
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
                    return aktif ? '\u2713 ' + teks : teks;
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
                            { type: 'menuitem', text: 'Garis Horizontal Dalam', icon: 'garis-hdalam', onAction: function () { ubahGaris('hdalam'); } },
                            { type: 'menuitem', text: 'Garis Vertikal Dalam', icon: 'garis-vdalam', onAction: function () { ubahGaris('vdalam'); } },
                            { type: 'separator' },
                            {
                                type: 'nestedmenuitem',
                                text: 'Warna Garis: ' + (paletGaris.filter(function (w) { return w[1] === gayaGaris.warna; })[0] || ['Kustom'])[0],
                                icon: 'garis-warna-1',
                                getSubmenuItems: function () {
                                    return paletGaris.map(function (warna, i) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(warna[0], gayaGaris.warna === warna[1]),
                                            icon: 'garis-warna-' + i,
                                            onAction: function () {
                                                gayaGaris.warna = warna[1];
                                                perbaruiGarisTerpasang();
                                            }
                                        };
                                    }).concat([
                                        { type: 'separator' },
                                        {
                                            type: 'menuitem',
                                            text: 'Warna kustom',
                                            icon: 'color-picker',
                                            onAction: function () {
                                                editor.windowManager.open({
                                                    title: 'Warna Garis Kustom',
                                                    size: 'normal',
                                                    body: { type: 'panel', items: [{ type: 'colorpicker', name: 'color' }] },
                                                    buttons: [
                                                        { type: 'submit', name: 'save', text: 'Simpan', primary: true },
                                                        { type: 'cancel', name: 'cancel', text: 'Batal' }
                                                    ],
                                                    initialData: { color: gayaGaris.warna },
                                                    onSubmit: function (api) {
                                                        gayaGaris.warna = api.getData().color;
                                                        perbaruiGarisTerpasang();
                                                        api.close();
                                                    }
                                                });
                                            }
                                        }
                                    ]);
                                }
                            },
                            {
                                type: 'nestedmenuitem',
                                text: 'Tebal Garis: ' + gayaGaris.tebal,
                                icon: 'garis-semua',
                                getSubmenuItems: function () {
                                    return ['1px', '2px', '3px'].map(function (tebal) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(tebal, gayaGaris.tebal === tebal),
                                            onAction: function () {
                                                gayaGaris.tebal = tebal;
                                                perbaruiGarisTerpasang();
                                            }
                                        };
                                    });
                                }
                            },
                            {
                                type: 'nestedmenuitem',
                                text: 'Pola Garis: ' + gayaGaris.pola,
                                icon: 'garis-hdalam',
                                getSubmenuItems: function () {
                                    return [['Garis penuh', 'solid'], ['Putus-putus', 'dashed'], ['Titik-titik', 'dotted']].map(function (pola) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(pola[0], gayaGaris.pola === pola[1]),
                                            onAction: function () {
                                                gayaGaris.pola = pola[1];
                                                perbaruiGarisTerpasang();
                                            }
                                        };
                                    });
                                }
                            }
                        ]);
                    }
                });

                // Registrasi ikon penspasian ala Word
                editor.ui.registry.addIcon('line-spacing-word',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M5.5 4.5L3 7.5h2v9H3l2.5 3 2.5-3h-2v-9h2L5.5 4.5z" fill="#0284c7"/>' +
                    '<rect x="10" y="5.5" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '<rect x="10" y="10" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '<rect x="10" y="14.5" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '<rect x="10" y="19" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '</svg>');

                editor.ui.registry.addIcon('spasi-check',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M4.5 12.5L9.5 17.5L19.5 6.5" stroke="#16a34a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '</svg>');

                editor.ui.registry.addIcon('spasi-kosong',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"></svg>');

                editor.ui.registry.addIcon('spasi-sebelum',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M12 2.5v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '<line x1="5" y1="12.5" x2="19" y2="12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="16.5" x2="19" y2="16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="20.5" x2="19" y2="20.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '</svg>');

                editor.ui.registry.addIcon('spasi-sesudah',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<line x1="5" y1="3.5" x2="19" y2="3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="7.5" x2="19" y2="7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="11.5" x2="19" y2="11.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<path d="M12 16v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '</svg>');
            }
        });
    });

    /**
     * Buka Modal Pustaka Media untuk Gambar Andalan
     */
    function openMediaForFeaturedImage() {
        mediaTargetContext = 'featured_image';
        document.getElementById('mediaModalTitle').innerText = 'Gambar Andalan Berita';
        document.getElementById('btnApplyMedia').innerText = 'Tetapkan Sebagai Gambar Andalan';
        bukaModalMedia(document.getElementById('featured_image_input').value || null);
    }

    /**
     * Buka Modal Pustaka Media untuk Video Andalan.
     * Rack videonya terpisah: isi pustaka, unggahan, dan pratinjau semuanya video.
     */
    function openMediaForFeaturedVideo() {
        mediaTargetContext = 'featured_video';
        document.getElementById('mediaModalTitle').innerText = 'Video Andalan Berita';
        document.getElementById('btnApplyMedia').innerText = 'Tetapkan Sebagai Video Andalan';
        bukaModalMedia(document.getElementById('featured_video_input').value || null);
    }

    /**
     * Buka Modal Pustaka Media untuk disisipkan ke TinyMCE Editor
     */
    function openMediaForEditor() {
        mediaTargetContext = 'editor';
        document.getElementById('mediaModalTitle').innerText = 'Sisipkan Media ke Berita';
        document.getElementById('btnApplyMedia').innerText = 'Sisipkan ke Postingan';
        bukaModalMedia();
    }

    function bukaModalMedia(preSelectPath = null) {
        selectedMediaPath = null;
        selectedMediaUrl = null;
        selectedMediaTitle = null;
        selectedMediaId = null;
        altDitulisTangan = false;

        sinkronModeModalMedia();
        resetSidebarPreview();

        switchMediaTab('pustaka');
        loadMediaList(null, null, null, preSelectPath);
        document.getElementById('modalGambarUnggulan').style.display = 'flex';
    }

    function adalahKonteksVideo() {
        return mediaTargetContext === 'featured_video';
    }

    /**
     * Folder tujuan unggahan mengikuti modal yang sedang terbuka.
     */
    function mediaJenisUnggahan() {
        if (mediaTargetContext === 'featured_video') return 'video';
        if (mediaTargetContext === 'galeri') return 'galeri';
        if (mediaTargetContext === 'editor') return 'sisipan';

        return 'unggulan';
    }

    /**
     * Ubah label & masukan modal mengikuti isi yang sedang dipilih, supaya rak
     * video tidak pernah menerima berkas gambar (dan sebaliknya).
     */
    function sinkronModeModalMedia() {
        const untukVideo = adalahKonteksVideo();

        document.getElementById('tabBtnUnggahGambar').innerText = untukVideo ? 'Unggah Video' : 'Unggah Gambar';
        document.getElementById('mediaSidebarPreviewHeading').innerText = untukVideo ? 'Pratinjau Video' : 'Pratinjau Gambar';
        document.getElementById('labelHapusMediaPustaka').innerText = untukVideo ? 'Hapus Video' : 'Hapus Gambar';
        document.getElementById('mediaPreviewEmptyText').innerText = untukVideo
            ? 'Pilih video dari daftar di sebelah kiri'
            : 'Pilih gambar dari daftar di sebelah kiri';

        const input = document.getElementById('authorFileInput');
        input.accept = untukVideo
            ? 'video/mp4,video/x-m4v,video/webm,video/ogg,video/quicktime'
            : 'image/jpeg,image/png,image/jpg,image/webp,image/avif';
        document.getElementById('mediaUploadFootnote').innerText = untukVideo
            ? 'Ukuran Maksimal Unggahan Berkas: 50mb (MP4, M4V, WebM, OGV, Ogg, MOV)'
            : 'Ukuran Maksimal Unggahan Berkas: 5mb';
    }

    function resetSidebarPreview() {
        const sidebarPreview = document.getElementById('mediaSidebarPreviewImg');
        const sidebarVideo = document.getElementById('mediaSidebarPreviewVideo');
        const emptyState = document.getElementById('mediaPreviewEmpty');
        if (emptyState) emptyState.style.display = 'flex';
        if (sidebarPreview) {
            sidebarPreview.src = '';
            sidebarPreview.style.display = 'none';
        }
        if (sidebarVideo) {
            sidebarVideo.removeAttribute('src');
            sidebarVideo.load();
            sidebarVideo.style.display = 'none';
        }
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
     * Buka konfirmasi sebelum membuang berkas dari Pustaka Media. Labelnya ikut
     * rak yang sedang terbuka, sama seperti tombolnya.
     */
    function hapusMediaPustaka() {
        if (!selectedMediaId) return;

        const untukVideo = adalahKonteksVideo();
        const kata = untukVideo ? 'Video' : 'Gambar';

        document.getElementById('hapusPustakaJudulModal').innerText = 'Hapus ' + kata;
        document.getElementById('hapusPustakaJenisText').innerText = untukVideo ? 'video' : 'gambar';
        document.getElementById('hapusPustakaNamaBerkas').innerText = selectedMediaTitle || '-';
        document.getElementById('btnYaHapusPustaka').innerText = 'Ya, Hapus ' + kata;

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

        const idDihapus = selectedMediaId;
        const pathDihapus = selectedMediaPath;

        fetch(`/author/media/${idDihapus}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) throw new Error(data.message || 'permintaan ditolak');

            galeriCentang.delete(pathDihapus);
            selectedMediaId = null;
            selectedMediaPath = null;
            selectedMediaUrl = null;
            sinkronTombolHapusMedia();
            resetSidebarPreview();
            loadMediaList();
            if (mediaTargetContext === 'galeri') sinkronTombolGaleri();
        })
        .catch(err => alert('Gagal menghapus dari pustaka media: ' + err.message));
    }

    /**
     * Terapkan Media Terpilih
     */
    function applySelectedMedia() {
        const untukVideo = adalahKonteksVideo();

        if (mediaTargetContext === 'galeri') {
            if (galeriCentang.size === 0) {
                alert('Centang dulu gambar yang ingin ditambahkan ke galeri.');
                return;
            }

            const sudahAda = new Set(galeriPaths.map(g => g.path.replace(/^\/+/, '')));
            let jumlahBaru = 0;
            let jumlahDuplikat = 0;

            galeriCentang.forEach(function (g) {
                if (sudahAda.has(g.path.replace(/^\/+/, ''))) {
                    jumlahDuplikat++;
                    return;
                }
                galeriPaths.push({ path: g.path, url: g.url });
                jumlahBaru++;
            });

            galeriCentang.clear();
            document.querySelectorAll('.media-thumb-item').forEach(el => {
                el.classList.remove('selected');
                const b = el.querySelector('.media-selected-badge');
                if (b) b.style.display = 'none';
            });
            resetSidebarPreview();
            renderGaleri();
            sinkronTombolGaleri();
            // Grid dimuat ulang supaya gambar yang baru masuk galeri ikut berlabel.
            loadMediaList();

            // Modal sengaja tetap terbuka agar author bisa memilih rangkaian berikutnya.
            if (jumlahBaru > 0 && jumlahDuplikat > 0) {
                alert(`${jumlahBaru} gambar ditambahkan ke galeri; ${jumlahDuplikat} lainnya sudah ada di galeri.`);
            }
            return;
        }

        if (!selectedMediaPath) {
            alert(untukVideo ? 'Silakan pilih salah satu video terlebih dahulu.' : 'Silakan pilih salah satu gambar terlebih dahulu.');
            return;
        }

        if (mediaTargetContext === 'featured_image') {
            document.getElementById('featured_image_input').value = selectedMediaPath;
            document.getElementById('featuredPreviewImg').src = selectedMediaUrl;
            document.getElementById('featuredImageEmptyState').style.display = 'none';
            document.getElementById('featuredImageSelectedState').style.display = 'block';
            closeMediaModal();
        } else if (mediaTargetContext === 'featured_video') {
            document.getElementById('featured_video_input').value = selectedMediaPath;
            document.getElementById('featuredVideoPreview').src = selectedMediaUrl;
            document.getElementById('featuredVideoEmptyState').style.display = 'none';
            document.getElementById('featuredVideoSelectedState').style.display = 'block';
            closeMediaModal();
        } else if (mediaTargetContext === 'poster') {
            const editor = tinymce.activeEditor;
            const altText = document.getElementById('mediaAltText')?.value || selectedMediaTitle || 'Poster';
            const accordionHtml = `
<div class="lhkpn-accordion text-start mb-4">
    <div class="lhkpn-accordion-item is-open">
        <div class="lhkpn-accordion-toggle" role="button" tabindex="0" aria-expanded="true">
            <span class="lhkpn-accordion-icon"><i class="fa-solid fa-minus"></i></span>
            <span class="lhkpn-accordion-tahun">Ketik Judul / Tahun di sini</span>
        </div>
        <div class="lhkpn-accordion-panel">
            <img src="${srcAkar(selectedMediaUrl)}" alt="${altText}" class="lhkpn-accordion-img" loading="lazy" />
        </div>
    </div>
</div>
<p>&nbsp;</p>`;
            if (editor) {
                editor.insertContent(accordionHtml);
            }
            closeMediaModal();
        } else if (mediaTargetContext === 'editor') {
            const editor = tinymce.activeEditor;
            const namaBerkas = selectedMediaUrl.split('/').pop();

            // Satu gambar cukup sekali di isi berita; menyisipkannya lagi
            // membuat fotonya tampil dobel di halaman berita.
            if (editor && editor.getContent().includes(namaBerkas)) {
                alert('Gambar ini sudah disisipkan di isi berita, jadi tidak ditambahkan lagi.');
                closeMediaModal();

                return;
            }

            const altText = document.getElementById('mediaAltText')?.value || selectedMediaTitle || 'Gambar Berita';
            const imgTag = `<p><img src="${srcAkar(selectedMediaUrl)}" alt="${altText}" style="max-width: 100%; height: auto; border-radius: 4px;" /></p>`;
            if (editor) {
                editor.insertContent(imgTag);
            }
            closeMediaModal();
        }
    }

    /**
     * Hapus Gambar Andalan yang telah dipilih; selalu ditanyakan dulu lewat modal
     * supaya gambar tidak hilang hanya karena satu klik.
     */
    function removeFeaturedImage() {
        document.getElementById('modalKonfirmasiHapusGambar').style.display = 'flex';
    }

    /**
     * Lepas gambar andalan setelah author mengonfirmasi lewat modal.
     */
    function hapusGambarAndalan() {
        document.getElementById('modalKonfirmasiHapusGambar').style.display = 'none';
        document.getElementById('featured_image_input').value = '';
        document.getElementById('featuredPreviewImg').src = '';
        document.getElementById('featuredImageSelectedState').style.display = 'none';
        document.getElementById('featuredImageEmptyState').style.display = 'block';
    }

    /**
     * Hapus Video Andalan; selalu ditanyakan dulu lewat modal seperti pada gambar.
     */
    function removeFeaturedVideo() {
        document.getElementById('modalKonfirmasiHapusVideo').style.display = 'flex';
    }

    /**
     * Lepas video andalan setelah author mengonfirmasi; halaman berita kembali
     * memakai poster bawaan.
     */
    function hapusVideoAndalan() {
        const video = document.getElementById('featuredVideoPreview');
        document.getElementById('modalKonfirmasiHapusVideo').style.display = 'none';
        document.getElementById('featured_video_input').value = '';
        video.removeAttribute('src');
        video.load();
        document.getElementById('featuredVideoSelectedState').style.display = 'none';
        document.getElementById('featuredVideoEmptyState').style.display = 'block';
    }

    /* =========================================================================
     * WIDGET 1 mengikuti Jenis Postingan
     * Berita  -> Gambar Andalan (satu gambar)
     * Foto    -> Gambar Galeri (rangkaian foto)
     * Video   -> Video Andalan (satu video; pustakanya terpisah dari gambar)
     * ======================================================================= */

    function jenisTerpilih() {
        const terpilih = document.querySelector('.js-jenis-postingan:checked');
        return terpilih ? terpilih.value : 'berita';
    }

    function openMediaForGaleri() {
        mediaTargetContext = 'galeri';
        galeriCentang.clear();
        document.getElementById('mediaModalTitle').innerText = 'Gambar Galeri Berita';
        document.getElementById('btnApplyMedia').innerText = 'Tambahkan ke Galeri';
        bukaModalMedia();
    }

    function sinkronTombolGaleri() {
        if (mediaTargetContext !== 'galeri') return;

        const n = galeriCentang.size;
        document.getElementById('btnApplyMedia').innerText = n > 0
            ? `Tambahkan ${n} Gambar ke Galeri`
            : 'Tambahkan ke Galeri';
    }

    function hapusGaleri(index) {
        galeriPaths.splice(index, 1);
        renderGaleri();
    }

    function renderGaleri() {
        const list = document.getElementById('galeriList');
        const hidden = document.getElementById('galeriHiddenInputs');
        if (!list || !hidden) return;

        hidden.innerHTML = galeriPaths
            .map(item => `<input type="hidden" name="gallery_images[]" value="${item.path}">`)
            .join('');

        list.innerHTML = galeriPaths.map((item, index) => `
            <div class="author-galeri-item">
                <img src="${item.url}" alt="Gambar Galeri ${index + 1}">
                <button type="button" class="author-galeri-remove" onclick="hapusGaleri(${index})" title="Hapus dari galeri">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                ${index === 0 ? '<span class="author-galeri-badge">Gambar Header</span>' : ''}
            </div>
        `).join('');

        document.getElementById('galeriKosong').style.display = galeriPaths.length ? 'none' : 'block';
        document.getElementById('galeriJumlah').innerText = galeriPaths.length
            ? `${galeriPaths.length} gambar galeri dipilih`
            : '';

        if (window.updateAuthorCreateScrollpad) {
            window.updateAuthorCreateScrollpad();
        }
    }

    function sinkronModeGambar() {
        const jenis = jenisTerpilih();
        const label = { berita: 'Gambar Andalan', foto: 'Gambar Galeri', video: 'Video Andalan' }[jenis] || 'Gambar Andalan';

        document.getElementById('labelWidgetGambar').innerText = label;
        document.getElementById('paneGambarAndalan').style.display = jenis === 'berita' ? 'block' : 'none';
        document.getElementById('paneGambarGaleri').style.display = jenis === 'foto' ? 'block' : 'none';
        document.getElementById('paneVideoAndalan').style.display = jenis === 'video' ? 'block' : 'none';

        if (window.updateAuthorCreateScrollpad) {
            window.updateAuthorCreateScrollpad();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderGaleri();
        sinkronModeGambar();

        document.querySelectorAll('.js-jenis-postingan').forEach(function (radio) {
            radio.addEventListener('change', sinkronModeGambar);
        });
    });

    /**
     * Penyisip "Baca juga": menanami penanda [baca-juga slug=...] yang nanti
     * diubah App\Support\BacaJuga menjadi kotak tautan di halaman berita.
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

    const pratinjauDialog = document.getElementById('authorPreview');
    const tombolPratinjau = document.getElementById('btnPreviewArticle');
    let permintaanPratinjau = null;

    // Form dan instance editor tetap hidup, termasuk pilihan media, posisi gulir, dan Undo.
    async function previewArticle(tambahRiwayat = true) {
        if (pratinjauDialog.open || permintaanPratinjau) return;
        const form = document.getElementById('formCreateArticle');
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
            const response = await fetch('{{ route('author.articles.preview') }}', {
                method: 'POST',
                body: data,
                signal: permintaan.signal,
                headers: { 'Accept': 'text/html' }
            });
            if (!response.ok || response.redirected) throw new Error('Pratinjau tidak tersedia');
            const html = await response.text();
            if (permintaan.signal.aborted) return;

            const frame = document.createElement('iframe');
            frame.title = 'Tampilan publik berita';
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
            localStorage.setItem('author_article_widget_order', JSON.stringify(ids));
        } catch (e) {}
    }

    /**
     * Pulihkan Urutan Widget dari LocalStorage
     */
    function restoreWidgetOrder() {
        try {
            const saved = localStorage.getItem('author_article_widget_order');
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
     * Switch Tab Pustaka Media / Unggah Gambar
     */
    function switchMediaTab(tab) {
        const tabPustaka = document.getElementById('tabPustakaMedia');
        const tabUnggah = document.getElementById('tabUnggahGambar');
        const btnPustaka = document.getElementById('tabBtnPustakaMedia');
        const btnUnggah = document.getElementById('tabBtnUnggahGambar');

        if (tab === 'pustaka') {
            tabPustaka.style.display = 'flex';
            tabUnggah.style.display = 'none';
            btnPustaka.classList.add('active');
            btnUnggah.classList.remove('active');
        } else {
            tabPustaka.style.display = 'none';
            tabUnggah.style.display = 'flex';
            btnPustaka.classList.remove('active');
            btnUnggah.classList.add('active');
        }
    }

    /**
     * Muat daftar Pustaka Media (AJAX) dengan pola yang sama seperti modal slider
     * editor: badge "Sedang Digunakan", item pertama/current otomatis terpilih,
     * dan pilihan bertahan saat disaring.
     */
    function loadMediaList(tanggal = null, bulan = null, tahun = null, preSelectPath = null) {
        const grid = document.getElementById('mediaGrid');
        if (!grid) return;

        const untukVideo = adalahKonteksVideo();
        const isiRak = untukVideo ? 'video' : 'gambar';
        grid.innerHTML = '<div class="text-muted p-4 small"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka media...</div>';

        const tglVal = tanggal ?? document.getElementById('filterMediaTanggal').value;
        const blnVal = bulan ?? document.getElementById('filterMediaBulan').value;
        const thnVal = tahun ?? document.getElementById('filterMediaTahun').value;

        const params = new URLSearchParams({ category: 'berita', tanggal: tglVal, bulan: blnVal, tahun: thnVal });
        // Server memisahkan rak lewat tipe (video) dan rak (gambar sisipan).
        if (untukVideo) params.set('tipe', 'video');
        if (mediaTargetContext === 'editor') params.set('rak', 'sisipan');

        fetch(`/author/media?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                // /author/media membungkus hasil dalam { success, data }, tetapi respons lama berupa array murni
                const data = Array.isArray(res) ? res : (res && res.data ? res.data : []);
                grid.innerHTML = '';
                if (data.length === 0) {
                    const adaFilter = [tglVal, blnVal, thnVal].some(v => v && v !== 'semua');
                    const labelTab = untukVideo ? 'Video' : 'Gambar';
                    const pesanKosong = adaFilter
                        ? `Tidak ada ${isiRak} yang cocok dengan filter saringan.`
                        : `Belum ada ${isiRak} di rak ini. Gunakan tab Unggah ${labelTab} untuk menambah.`;
                    grid.innerHTML = `<div class="text-muted p-4 small">${pesanKosong}</div>`;
                    updateSidebarPreview(null);
                    return;
                }

                let activeItem = null;
                const galeriMode = mediaTargetContext === 'galeri';
                // Gambar yang sudah masuk galeri berita ini diberi label, bukan cuma centang.
                const diGaleri = new Set(galeriPaths.map(g => g.path.replace(/^\/+/, '')));
                const labelGaleri = 'Sedang Digunakan Berita Foto' + (beritaId ? ' ' + beritaId : '');

                data.forEach((item, index) => {
                    // Galeri = centang banyak; konteks lain tetap satu pilihan seperti modal editor.
                    const terpilih = galeriMode
                        ? galeriCentang.has(item.file_path)
                        : ((preSelectPath && (item.file_path === preSelectPath || item.file_url === preSelectPath)) ||
                           (!preSelectPath && index === 0));

                    if (!galeriMode && terpilih && !activeItem) {
                        activeItem = item;
                    }

                    const thumb = document.createElement('div');
                    thumb.className = `media-thumb-item ${terpilih ? 'selected' : ''}`;
                    thumb.dataset.path = item.file_path;
                    thumb.dataset.url = item.file_url;
                    thumb.dataset.title = item.file_name || 'Gambar';

                    const sudahDipakai = galeriMode && diGaleri.has(item.file_path.replace(/^\/+/, ''));
                    const labelPemakaian = sudahDipakai ? labelGaleri : item.used_in_article;

                    let usedBadgeHtml = '';
                    if (labelPemakaian) {
                        usedBadgeHtml = `<div class="media-used-overlay">${labelPemakaian}</div>`;
                    }

                    // Rak video menampilkan bingkai pertama videonya, bukan gambar.
                    const thumbMediaHtml = untukVideo
                        ? `<video src="${item.file_url}" class="media-thumb-img media-thumb-video" muted preload="metadata"></video>`
                        : `<img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">`;

                    thumb.innerHTML = `
                        ${thumbMediaHtml}
                        ${usedBadgeHtml}
                        <div class="media-selected-badge" style="display: ${terpilih ? 'flex' : 'none'};">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    `;

                    thumb.addEventListener('click', function () {
                        if (galeriMode) {
                            if (galeriCentang.has(item.file_path)) {
                                galeriCentang.delete(item.file_path);
                                this.classList.remove('selected');
                                const b = this.querySelector('.media-selected-badge');
                                if (b) b.style.display = 'none';
                                if (galeriCentang.size === 0) {
                                    selectedMediaId = null;
                                    sinkronTombolHapusMedia();
                                    updateSidebarPreview(null);
                                }
                            } else {
                                galeriCentang.set(item.file_path, { path: item.file_path, url: item.file_url });
                                this.classList.add('selected');
                                const b = this.querySelector('.media-selected-badge');
                                if (b) b.style.display = 'flex';
                                selectedMediaId = item.id;
                                sinkronTombolHapusMedia();
                                updateSidebarPreview(item.file_url);
                            }
                            sinkronTombolGaleri();
                            return;
                        }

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
                        selectedMediaTitle = item.file_name || 'Gambar';
                        selectedMediaId = item.id;
                        sinkronTombolHapusMedia();
                        updateSidebarPreview(item.file_url);
                    });

                    grid.appendChild(thumb);
                });

                if (activeItem) {
                    selectedMediaPath = activeItem.file_path;
                    selectedMediaUrl = activeItem.file_url;
                    selectedMediaTitle = activeItem.file_name || 'Gambar';
                    selectedMediaId = activeItem.id;
                    sinkronTombolHapusMedia();
                    updateSidebarPreview(activeItem.file_url);
                }
            })
            .catch(err => {
                console.error(err);
                grid.innerHTML = '<div class="text-danger p-4 small">Gagal memuat pustaka media.</div>';
            });
    }

    /**
     * Isi panel Pratinjau + Text Alt di sidebar kanan modal.
     */
    function updateSidebarPreview(mediaUrl) {
        const img = document.getElementById('mediaSidebarPreviewImg');
        const video = document.getElementById('mediaSidebarPreviewVideo');
        const empty = document.getElementById('mediaPreviewEmpty');

        img.style.display = 'none';
        video.style.display = 'none';

        if (mediaUrl) {
            if (adalahKonteksVideo()) {
                video.src = mediaUrl;
                video.style.display = 'block';
            } else {
                img.src = mediaUrl;
                img.style.display = 'block';
            }
            empty.style.display = 'none';
        } else {
            img.src = '';
            video.removeAttribute('src');
            video.load();
            empty.style.display = 'flex';
        }

        terapkanAltDariJudul();
    }

    /**
     * Slug judul berita: "Penangkapan Pengedar Narkoba" -> "penangkapan-pengedar-narkoba".
     * Rumusnya sama dengan pembuat slug otomatis di modal edit berita.
     */
    function slugDariJudul() {
        return (document.getElementById('article-title')?.value || '')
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
     * Unggah banyak berkas sekaligus ke Pustaka Media (maks 10 berkas),
     * alur sama seperti modal slider editor.
     */
    function handleMediaUpload(filesList) {
        if (!filesList || filesList.length === 0) return;

        if (filesList.length > 10) {
            alert('Anda hanya dapat mengunggah maksimal 10 berkas sekaligus.');
            return;
        }

        const untukVideo = adalahKonteksVideo();
        const formData = new FormData();
        for (let i = 0; i < filesList.length; i++) {
            formData.append('files[]', filesList[i]);
        }
        formData.append('jenis', mediaJenisUnggahan());

        const progressContainer = document.getElementById('uploadProgressContainer');
        const progressBar = document.getElementById('uploadProgressBar');
        const progressText = document.getElementById('uploadProgressText');

        progressContainer.style.display = 'block';
        progressBar.style.width = '40%';
        progressText.textContent = `Mengunggah ${filesList.length} berkas ${untukVideo ? 'video' : 'gambar'}...`;

        fetch('/author/media/upload', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            progressBar.style.width = '100%';
            setTimeout(() => {
                progressContainer.style.display = 'none';
                progressBar.style.width = '0%';
            }, 600);

            if (data.success && data.data && data.data.length > 0) {
                switchMediaTab('pustaka');
                if (mediaTargetContext === 'galeri') {
                    // Hasil unggahan langsung tercentang supaya tinggal satu klik "Tambahkan ke Galeri".
                    data.data.forEach(function (d) {
                        galeriCentang.set(d.file_path, { path: d.file_path, url: d.file_url });
                    });
                    sinkronTombolGaleri();
                    loadMediaList();
                } else {
                    loadMediaList(null, null, null, data.data[0].file_path);
                }
            } else {
                alert(data.message || 'Gagal mengunggah gambar.');
            }
        })
        .catch(err => {
            console.error(err);
            progressContainer.style.display = 'none';
            alert('Terjadi kesalahan saat mengunggah gambar.');
        });
    }

    // Text Alt mengikuti judul berita, selama author belum menulisnya sendiri.
    document.addEventListener('DOMContentLoaded', function () {
        const inputJudul = document.getElementById('article-title');
        const altInput = document.getElementById('mediaAltText');
        if (!inputJudul || !altInput) return;

        inputJudul.addEventListener('input', terapkanAltDariJudul);
        altInput.addEventListener('input', function () {
            altDitulisTangan = true;
        });
    });

    // Dropzone tab Unggah Gambar: klik, drag & drop, dan pilih banyak berkas sekaligus.
    document.addEventListener('DOMContentLoaded', function () {
        const sliderDropzone = document.getElementById('sliderDropzone');
        const authorFileInput = document.getElementById('authorFileInput');

        if (!sliderDropzone || !authorFileInput) return;

        sliderDropzone.addEventListener('click', () => authorFileInput.click());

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
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                handleMediaUpload(e.dataTransfer.files);
            }
        });

        authorFileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                handleMediaUpload(this.files);
                this.value = '';
            }
        });
    });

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

</script>
@endsection
