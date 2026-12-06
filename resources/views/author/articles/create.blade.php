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
                    @if($modeSunting)
                        <button type="button" 
                                class="btn-editor-addon btn-catatan-toggle" 
                                id="btnToggleCatatanKomentar" 
                                onclick="toggleCatatanKomentarEditor()"
                                title="Lihat bagian teks yang ditandai dan komentar revisi dari admin">
                            <i class="fa-regular fa-eye" id="iconToggleCatatan"></i>
                            <span id="labelToggleCatatan">Lihat Catatan</span>
                        </button>
                    @endif
                </div>

                <!-- Rich Text Editor TinyMCE Wrapper -->
                <div class="author-editor-wrapper" style="position: relative;">
                    <textarea name="content" id="article-editor">{{ old('content', $article->content ?? '') }}</textarea>
                    <div id="catatanEditorChatCloud" class="catatan-editor-chat-cloud" style="display: none;" aria-hidden="true">
                        <div class="catatan-editor-chat-author" id="catatanChatAuthor"></div>
                        <div class="catatan-editor-chat-body" id="catatanChatBody"></div>
                        <div class="catatan-editor-chat-time" id="catatanChatTime"></div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Sidebar Widgets -->
            <div class="author-create-sidebar">
                <!-- WIDGET 1: Gambar Andalan / Video Andalan -->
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
                        @endphp

                        <!-- Panel Gambar Andalan: dipakai untuk berita & thumbnail jenis Foto -->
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

                <!-- WIDGET TAMBAHAN: Video Andalan (tampil hanya untuk jenis Video, di bawah Gambar Andalan) -->
                <div class="author-widget-card" id="widgetVideoAndalan" style="display: none;">
                    <div class="author-widget-header" onclick="toggleWidget('widgetVideoAndalan', event)">
                        <span class="author-widget-title">Video Andalan</span>
                        <div class="author-widget-toggle-icons">
                            <button type="button" class="btn-widget-action btn-widget-collapse" onclick="toggleWidget('widgetVideoAndalan', event)" title="Ciutkan / Rentangkan">
                                <i class="fa-solid fa-angle-up"></i>
                            </button>
                            <button type="button" class="btn-widget-action btn-widget-order" onclick="moveWidgetUp('widgetVideoAndalan', event)" title="Pindahkan ke atas (Atur Urutan Menu)">
                                <i class="fa-solid fa-caret-up"></i>
                            </button>
                        </div>
                    </div>
                    <div class="author-widget-body" id="bodyVideoAndalan">
                        <!-- Panel Video Andalan: tampil hanya untuk jenis Video -->
                        <div id="paneVideoAndalan">
                            <input type="hidden" name="featured_video" id="featured_video_input" value="{{ $videoAndalanLama }}">

                            <!-- State 1: Belum ada video — poster bawaan yang tampil di halaman berita -->
                            <div id="featuredVideoEmptyState" class="featured-image-empty-state" @if($videoAndalanLama) style="display: none;" @endif>
                                <div class="featured-image-preview-box">
                                    <img src="{{ asset(\App\Support\MediaPath::DEFAULT_UNGGULAN) }}" alt="Poster video bawaan">
                                </div>
                                <p class="author-galeri-hint">
                                    Belum ada video dipilih. Gambar andalan berita yang tampil sebagai poster sampai Anda menambahkan video andalan.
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
                            <h4 class="media-sidebar-heading" id="mediaSidebarPreviewHeading">Pratinjau Gambar</h4>
                            <div class="media-preview-box">
                                <div id="mediaPreviewSkeleton" class="media-preview-skeleton" style="display: none;">
                                    <div class="media-skeleton-thumb media-skeleton-shimmer"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 75%;"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 50%;"></div>
                                </div>
                                <img src="" alt="Pratinjau Gambar" id="mediaSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <video id="mediaSidebarPreviewVideo" class="media-preview-video" controls preload="metadata" style="display: none;"></video>
                                <div id="mediaPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-image"></i>
                                    <span id="mediaPreviewEmptyText">Pilih gambar dari daftar di sebelah kiri</span>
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
                    <p class="slider-dropzone-footer-note" id="mediaUploadFootnote">Ukuran Maksimal Unggahan Berkas: 20mb</p>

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
            <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus gambar andalan dari berita ini?</p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusGambar">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="hapusGambarAndalan()">Ya</button>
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
            <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus video andalan dari berita ini?</p>
        </div>

        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusVideo">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" onclick="hapusVideoAndalan()">Ya</button>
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
            <p class="text-secondary mb-0">
                Apakah Anda yakin ingin menghapus <span id="hapusPustakaJenisText">gambar</span> berikut dari Pustaka Media?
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
                untuk berita ini, tetapi belum masuk menu navbar sampai editor menyalakannya.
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
    let mediaTargetContext = 'featured_image'; // featured_image | featured_video | editor
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaUrl = null;
    let selectedMediaTitle = null;
    // Text Alt terisi otomatis dari judul; tulisan tangan author tidak ditimpa selama modal terbuka.
    let altDitulisTangan = false;

    // Nomor berita yang sedang disunting; kosong untuk postingan baru.
    let beritaId = @json($article->id ?? null);

    // Kandidat berita published untuk penyisip "Baca juga" (dikirim controller).
    let bacaJugaArtikel = @json($bacaJugaArtikel);

    @php
        $artikelCatatanPayload = [];
        if ($modeSunting && isset($article) && $article->exists) {
            $catatanList = $article->relationLoaded('notes') ? $article->notes : $article->notes()->with('user.role')->get();
            $artikelCatatanPayload = $catatanList->map(function ($n) {
                return [
                    'id' => $n->id,
                    'body' => $n->body,
                    'quote' => $n->quote,
                    'mark_start' => $n->mark_start,
                    'mark_end' => $n->mark_end,
                    'mark_target' => $n->mark_target ?? 'body',
                    'mark_image' => $n->mark_image,
                    'resolved' => $n->resolved_at !== null,
                    'author_name' => $n->user?->name ?? 'Admin',
                    'author_label' => \App\Http\Controllers\CatatanPosController::labelPeran($n->user),
                    'time' => $n->created_at?->format('H:i') ?? '',
                ];
            })->values()->all();
        }
    @endphp
    // Data Catatan Pos dari Admin untuk Berita ini
    const artikelCatatanNotes = @json($artikelCatatanPayload);

    @php
        $gayaKontenEkstra = ($gayaKontenEkstra ?? '') . '
            .catatan-editor-mark {
                background-color: #bfdbfe !important;
                border-bottom: none !important;
                color: inherit !important;
                padding: 2px 2px !important;
                border-radius: 2px !important;
                cursor: pointer !important;
                display: inline !important;
                -webkit-box-decoration-break: clone;
                box-decoration-break: clone;
            }
            .catatan-editor-mark:hover {
                background-color: #93c5fd !important;
            }
        ';
    @endphp

    @include('author.partials.editor-tinymce')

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
            : 'Ukuran Maksimal Unggahan Berkas: 20mb';
    }

    function resetSidebarPreview() {
        const sidebarPreview = document.getElementById('mediaSidebarPreviewImg');
        const sidebarVideo = document.getElementById('mediaSidebarPreviewVideo');
        const emptyState = document.getElementById('mediaPreviewEmpty');
        const skel = document.getElementById('mediaPreviewSkeleton');
        const secAksi = document.getElementById('sectionAksiMedia');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');

        if (skel) skel.style.display = 'none';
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
        if (secAksi) secAksi.style.display = 'none';
        if (secTambahan) secTambahan.style.display = 'none';
        const panel = document.querySelector('.media-sidebar-panel');
        if (panel) {
            panel.classList.remove('has-selection');
            panel.style.overflowY = 'hidden';
            panel.scrollTop = 0;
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
        const elNama = document.getElementById('hapusPustakaNamaBerkas');
        if (elNama) elNama.innerText = selectedMediaTitle || '-';
        document.getElementById('btnYaHapusPustaka').innerText = 'Ya';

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

            selectedMediaId = null;
            selectedMediaPath = null;
            selectedMediaUrl = null;
            sinkronTombolHapusMedia();
            resetSidebarPreview();
            loadMediaList();
        })
        .catch(err => alert('Gagal menghapus dari pustaka media: ' + err.message));
    }

    /**
     * Terapkan Media Terpilih
     */
    function applySelectedMedia() {
        const untukVideo = adalahKonteksVideo();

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
     * WIDGET Gambar & Video mengikuti Jenis Postingan
     * Berita  -> Gambar Andalan (satu gambar)
     * Video   -> Gambar Andalan (thumbnail) + Video Andalan (video di dalam berita)
     * ======================================================================= */

    function jenisTerpilih() {
        const terpilih = document.querySelector('.js-jenis-postingan:checked');
        return terpilih ? terpilih.value : 'berita';
    }

    function sinkronModeGambar() {
        const jenis = jenisTerpilih();
        const widgetVideo = document.getElementById('widgetVideoAndalan');
        if (widgetVideo) {
            widgetVideo.style.display = jenis === 'video' ? 'block' : 'none';
        }

        if (window.updateAuthorCreateScrollpad) {
            window.updateAuthorCreateScrollpad();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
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
        const form = document.getElementById('formCreateArticle');
        const status = document.getElementById('authorPreviewStatus');
        const sedangTampilCatatan = typeof catatanKomentarVisible !== 'undefined' && catatanKomentarVisible;
        if (sedangTampilCatatan && typeof sembunyikanTandaDiEditor === 'function') sembunyikanTandaDiEditor();
        if (tinymce.activeEditor) tinymce.activeEditor.save();
        const data = new FormData(form);
        if (sedangTampilCatatan && typeof tampilkanTandaDiEditor === 'function') tampilkanTandaDiEditor();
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

        // Tampilkan skeleton card di dalam grid saat memuat pustaka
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

        // Tampilkan skeleton di sidebar pratinjau saat memuat
        const skel = document.getElementById('mediaPreviewSkeleton');
        const empty = document.getElementById('mediaPreviewEmpty');
        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewVid = document.getElementById('mediaSidebarPreviewVideo');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');
        const secAksi = document.getElementById('sectionAksiMedia');
        const panel = document.querySelector('.media-sidebar-panel');

        if (skel) skel.style.display = 'flex';
        if (empty) empty.style.display = 'none';
        if (previewImg) previewImg.style.display = 'none';
        if (previewVid) previewVid.style.display = 'none';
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

        const params = new URLSearchParams({ category: 'berita', tanggal: tglVal, bulan: blnVal, tahun: thnVal });
        // Server memisahkan rak lewat tipe (video) dan rak (gambar sisipan).
        if (untukVideo) params.set('tipe', 'video');
        if (mediaTargetContext === 'editor') params.set('rak', 'sisipan');

        fetch(`/author/media?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                if (skel) skel.style.display = 'none';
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

                data.forEach((item, index) => {
                    // HANYA terpilih jika preSelectPath disediakan dan cocok dengan berkas ini.
                    // Jika preSelectPath null (misalnya pertama kali klik Tambah Gambar Andalan), tidak ada yang terpilih default!
                    const terpilih = Boolean(preSelectPath) && (item.file_path === preSelectPath || item.file_url === preSelectPath);

                    if (terpilih && !activeItem) {
                        activeItem = item;
                    }

                    const thumb = document.createElement('div');
                    thumb.className = `media-thumb-item ${terpilih ? 'selected' : ''}`;
                    thumb.dataset.path = item.file_path;
                    thumb.dataset.url = item.file_url;
                    thumb.dataset.title = item.file_name || 'Gambar';

                    let usedBadgeHtml = '';
                    if (item.used_in_article) {
                        usedBadgeHtml = `<div class="media-used-overlay">${item.used_in_article}</div>`;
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
                } else {
                    selectedMediaPath = null;
                    selectedMediaUrl = null;
                    selectedMediaTitle = '';
                    selectedMediaId = null;
                    sinkronTombolHapusMedia();
                    updateSidebarPreview(null);
                }
            })
            .catch(err => {
                console.error(err);
                if (skel) skel.style.display = 'none';
                grid.innerHTML = '<div class="text-danger p-4 small">Gagal memuat pustaka media.</div>';
                updateSidebarPreview(null);
            });
    }

    /**
     * Isi panel Pratinjau + Text Alt di sidebar kanan modal.
     */
    function updateSidebarPreview(mediaUrl) {
        const img = document.getElementById('mediaSidebarPreviewImg');
        const video = document.getElementById('mediaSidebarPreviewVideo');
        const empty = document.getElementById('mediaPreviewEmpty');
        const skel = document.getElementById('mediaPreviewSkeleton');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');
        const secAksi = document.getElementById('sectionAksiMedia');
        const panel = document.querySelector('.media-sidebar-panel');

        if (skel) skel.style.display = 'none';
        if (img) img.style.display = 'none';
        if (video) video.style.display = 'none';

        if (mediaUrl) {
            if (adalahKonteksVideo()) {
                if (video) {
                    video.src = mediaUrl;
                    video.style.display = 'block';
                }
            } else {
                if (img) {
                    img.src = mediaUrl;
                    img.style.display = 'block';
                }
            }
            if (empty) empty.style.display = 'none';
            if (secTambahan) secTambahan.style.display = 'block';
            if (secAksi) secAksi.style.display = 'block';
            if (panel) {
                panel.classList.add('has-selection');
                panel.style.overflowY = 'auto';
            }
        } else {
            if (img) img.src = '';
            if (video) {
                video.removeAttribute('src');
                video.load();
            }
            if (empty) empty.style.display = 'flex';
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
        const batasUkuranBytes = untukVideo ? 50 * 1024 * 1024 : 20 * 1024 * 1024;
        const labelBatasUkuran = untukVideo ? '50 MB' : '20 MB';
        for (let i = 0; i < filesList.length; i++) {
            if (filesList[i].size > batasUkuranBytes) {
                alert(`Ukuran berkas "${filesList[i].name}" terlalu besar! Maksimal ${labelBatasUkuran} per berkas.`);
                return;
            }
        }
        const formData = new FormData();
        for (let i = 0; i < filesList.length; i++) {
            formData.append('files[]', filesList[i]);
        }
        formData.append('jenis', mediaJenisUnggahan());

        // Beralih ke tab pustaka agar progress upload terlihat langsung di dalam grid
        switchMediaTab('pustaka');

        // Tampilkan Skeleton di sidebar preview selama proses unggah
        const skel = document.getElementById('mediaPreviewSkeleton');
        const empty = document.getElementById('mediaPreviewEmpty');
        const previewImg = document.getElementById('mediaSidebarPreviewImg');
        const previewVid = document.getElementById('mediaSidebarPreviewVideo');
        const secTambahan = document.getElementById('sectionPengaturanTambahan');
        const secAksi = document.getElementById('sectionAksiMedia');
        const panel = document.querySelector('.media-sidebar-panel');
        if (skel) skel.style.display = 'flex';
        if (empty) empty.style.display = 'none';
        if (previewImg) previewImg.style.display = 'none';
        if (previewVid) previewVid.style.display = 'none';
        if (secTambahan) secTambahan.style.display = 'none';
        if (secAksi) secAksi.style.display = 'none';
        if (panel) {
            panel.classList.remove('has-selection');
            panel.style.overflowY = 'hidden';
            panel.scrollTop = 0;
        }

        // Buat box uploading dengan progress bar di awal mediaGrid
        const grid = document.getElementById('mediaGrid');
        const existingCard = document.getElementById('mediaUploadingCard');
        if (existingCard) existingCard.remove();
        if (grid) {
            const loadingOrEmpty = grid.querySelector('.text-muted, #mediaLoadingIndicator');
            if (loadingOrEmpty) loadingOrEmpty.remove();
        }

        const firstFile = filesList[0];
        const uploadTitle = filesList.length > 1
            ? `${filesList.length} berkas ${untukVideo ? 'video' : 'gambar'} diunggah...`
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

        const progressContainer = document.getElementById('uploadProgressContainer');
        const progressBar = document.getElementById('uploadProgressBar');
        const progressText = document.getElementById('uploadProgressText');
        if (progressContainer) progressContainer.style.display = 'block';
        if (progressBar) progressBar.style.width = '10%';
        if (progressText) progressText.textContent = `Mengunggah ${filesList.length} berkas ${untukVideo ? 'video' : 'gambar'}...`;

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/author/media/upload', true);
        xhr.setRequestHeader('Accept', 'application/json');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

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
                    alert((data && data.message) || 'Gagal mengunggah berkas.');
                }
            }, 400);
        };

        xhr.onerror = function () {
            const card = document.getElementById('mediaUploadingCard');
            if (card) card.remove();
            if (progressContainer) progressContainer.style.display = 'none';
            if (skel) skel.style.display = 'none';
            if (empty) empty.style.display = 'flex';
            alert('Terjadi kesalahan saat mengunggah berkas.');
        };

        xhr.send(formData);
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

    /**
     * Tambah kategori langsung dari header widget Kategori. Author hanya mengisi nama; slug dan
     * halaman daftar kategorinya dibuat server, dan kategori baru langsung terpilih untuk berita
     * ini supaya tidak perlu dicari lagi di daftar.
     */
    const URL_TAMBAH_KATEGORI = @json(route('author.articles.kategori.store'));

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
            input.name = 'category_ids[]';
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

    // =========================================================================
    // FITUR: LIHAT KOMENTAR & TANDA TEKS DARI ADMIN PADA EDIT BERITA
    // =========================================================================
    let catatanKomentarVisible = false;

    /**
     * Toggle status tombol Tampilkan / Sembunyikan Komentar Admin
     */
    function toggleCatatanKomentarEditor() {
        catatanKomentarVisible = !catatanKomentarVisible;
        applyCatatanKomentarState(catatanKomentarVisible);
    }

    function applyCatatanKomentarState(visible) {
        const btn = document.getElementById('btnToggleCatatanKomentar');
        const icon = document.getElementById('iconToggleCatatan');
        const label = document.getElementById('labelToggleCatatan');
        if (!btn || !icon || !label) return;

        if (visible) {
            btn.classList.add('active');
            icon.className = 'fa-regular fa-eye-slash';
            label.textContent = 'Sembunyikan Catatan';
            tampilkanTandaDiEditor();
        } else {
            btn.classList.remove('active');
            icon.className = 'fa-regular fa-eye';
            label.textContent = 'Lihat Catatan';
            sembunyikanTandaDiEditor();
        }
    }

    /**
     * Membungkus teks quote di dalam editor TinyMCE dengan penanda garis biru
     */
    function highlightQuoteInEditor(doc, body, quote, note) {
        if (!quote || typeof quote !== 'string') return;
        const targetQuote = quote.trim().replace(/\u00a0/g, ' ');
        if (!targetQuote) return;

        const walker = doc.createTreeWalker(body, NodeFilter.SHOW_TEXT, {
            acceptNode: function(node) {
                if (node.parentElement && (
                    node.parentElement.classList.contains('catatan-editor-mark') ||
                    node.parentElement.classList.contains('catatan-editor-anchor')
                )) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        });

        const textNodes = [];
        let current;
        while (current = walker.nextNode()) {
            textNodes.push(current);
        }

        // 1. Coba cari dalam satu text node tunggal (kasus umum paling sering)
        for (let tn of textNodes) {
            const nodeText = (tn.nodeValue || '').replace(/\u00a0/g, ' ');
            const idx = nodeText.indexOf(targetQuote);
            if (idx !== -1) {
                try {
                    const range = doc.createRange();
                    range.setStart(tn, idx);
                    range.setEnd(tn, idx + targetQuote.length);

                    const mark = doc.createElement('mark');
                    mark.className = 'catatan-editor-mark';
                    mark.setAttribute('data-note-id', note.id);

                    range.surroundContents(mark);
                    return;
                } catch (e) {
                    // Jika surroundContents gagal karena split node, lanjut ke cara traversal
                }
            }
        }

        // 2. Traversal beberapa text node jika teks quote melintasi batas inline tag
        let fullText = '';
        const map = [];
        for (let tn of textNodes) {
            const val = (tn.nodeValue || '').replace(/\u00a0/g, ' ');
            map.push({ node: tn, s: fullText.length, e: fullText.length + val.length, len: val.length });
            fullText += val;
        }

        let start = fullText.indexOf(targetQuote);
        if (start === -1) {
            start = fullText.toLowerCase().indexOf(targetQuote.toLowerCase());
        }

        if (start !== -1) {
            const end = start + targetQuote.length;
            let firstMark = null;

            for (let i = map.length - 1; i >= 0; i--) {
                const item = map[i];
                if (item.e <= start || item.s >= end) continue;

                const segStart = Math.max(0, start - item.s);
                const segEnd = Math.min(item.len, end - item.s);

                let nodeToWrap = item.node;
                if (segEnd < nodeToWrap.nodeValue.length) {
                    nodeToWrap.splitText(segEnd);
                }
                if (segStart > 0) {
                    nodeToWrap = nodeToWrap.splitText(segStart);
                }

                const mark = doc.createElement('mark');
                mark.className = 'catatan-editor-mark';
                mark.setAttribute('data-note-id', note.id);

                nodeToWrap.parentNode.replaceChild(mark, nodeToWrap);
                mark.appendChild(nodeToWrap);
                firstMark = mark;
            }

            if (firstMark) {
                // Tidak menyisipkan label teks di atas kotak highlight
            }
        }
    }

    /**
     * Tampilkan tanda komentar dari admin di editor
     */
    function tampilkanTandaDiEditor() {
        const editor = (typeof tinymce !== 'undefined') ? tinymce.get('article-editor') : null;
        if (!editor) return;
        const doc = editor.getDoc();
        const body = editor.getBody();
        if (!doc || !body) return;

        // Bersihkan tanda terlebih dahulu agar tidak dobel
        sembunyikanTandaDiEditor();

        if (!Array.isArray(artikelCatatanNotes) || artikelCatatanNotes.length === 0) {
            return;
        }

        artikelCatatanNotes.forEach(note => {
            if ((!note.mark_target || note.mark_target === 'body') && note.quote) {
                highlightQuoteInEditor(doc, body, note.quote, note);
            } else if (note.mark_target === 'title') {
                const titleInput = document.getElementById('authorTitleInput');
                if (titleInput) {
                    titleInput.classList.add('catatan-title-marked');
                    let titleBadge = document.getElementById('catatanTitleBadge');
                    if (!titleBadge) {
                        titleBadge = document.createElement('div');
                        titleBadge.id = 'catatanTitleBadge';
                        titleBadge.className = 'catatan-title-badge-alert';
                        titleInput.parentNode.appendChild(titleBadge);
                    }
                    titleBadge.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> <span><strong>Ditandai oleh ${note.author_label}:</strong> ${note.body}</span>`;
                    titleBadge.style.display = 'flex';
                }
            }
        });

        // Gulir halus ke tanda pertama di editor jika ditemukan
        const firstMark = doc.querySelector('.catatan-editor-mark');
        if (firstMark) {
            firstMark.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        bindCatatanChatCloudEvents(editor, doc, body);
    }

    let catatanChatPinnedMark = null;

    function showCatatanChatCloud(markEl, editor) {
        if (!markEl || !editor) return;
        const noteId = markEl.getAttribute('data-note-id');
        const note = Array.isArray(artikelCatatanNotes)
            ? artikelCatatanNotes.find(n => String(n.id) === String(noteId))
            : null;
        if (!note) return;

        const cloud = document.getElementById('catatanEditorChatCloud');
        const authorEl = document.getElementById('catatanChatAuthor');
        const bodyEl = document.getElementById('catatanChatBody');
        const timeEl = document.getElementById('catatanChatTime');
        const wrapper = document.querySelector('.author-editor-wrapper');
        const iframe = editor.getContentAreaContainer()?.querySelector('iframe');
        if (!cloud || !wrapper || !iframe) return;

        if (authorEl) authorEl.textContent = note.author_label || 'Admin BNNK';
        if (bodyEl) bodyEl.textContent = note.body || '';
        if (timeEl) timeEl.textContent = note.time || '';

        cloud.style.display = 'block';

        const wrapperRect = wrapper.getBoundingClientRect();
        const iframeRect = iframe.getBoundingClientRect();
        const doc = editor.getDoc();
        const allMarks = doc ? doc.querySelectorAll(`.catatan-editor-mark[data-note-id="${noteId}"]`) : [];
        const targetMark = (allMarks && allMarks.length > 0) ? allMarks[allMarks.length - 1] : markEl;
        const rects = targetMark.getClientRects();
        const endRect = (rects && rects.length > 0) ? rects[rects.length - 1] : targetMark.getBoundingClientRect();

        let left = (iframeRect.left - wrapperRect.left) + endRect.right + 10;
        let top = (iframeRect.top - wrapperRect.top) + endRect.top - 4;

        const cloudWidth = cloud.offsetWidth || 220;
        const maxViewportLeft = Math.max(12, window.innerWidth - wrapperRect.left - cloudWidth - 12);
        if (left > maxViewportLeft) {
            left = maxViewportLeft;
        }
        if (top < 6) {
            top = 6;
        }

        cloud.style.left = left + 'px';
        cloud.style.top = top + 'px';
    }

    function hideCatatanChatCloud() {
        const cloud = document.getElementById('catatanEditorChatCloud');
        if (cloud) {
            cloud.style.display = 'none';
        }
        catatanChatPinnedMark = null;
    }

    function bindCatatanChatCloudEvents(editor, doc, body) {
        if (!doc || !body || body.dataset.catatanCloudBound === '1') return;
        body.dataset.catatanCloudBound = '1';

        body.addEventListener('mouseover', function (e) {
            if (catatanChatPinnedMark) return;
            const mark = e.target && e.target.closest ? e.target.closest('.catatan-editor-mark') : null;
            if (mark) {
                showCatatanChatCloud(mark, editor);
            }
        });

        body.addEventListener('mouseout', function (e) {
            if (catatanChatPinnedMark) return;
            const mark = e.target && e.target.closest ? e.target.closest('.catatan-editor-mark') : null;
            const related = e.relatedTarget && e.relatedTarget.closest ? e.relatedTarget.closest('.catatan-editor-mark') : null;
            if (mark && related !== mark) {
                hideCatatanChatCloud();
            }
        });

        body.addEventListener('click', function (e) {
            const mark = e.target && e.target.closest ? e.target.closest('.catatan-editor-mark') : null;
            if (mark) {
                if (catatanChatPinnedMark === mark) {
                    hideCatatanChatCloud();
                } else {
                    catatanChatPinnedMark = mark;
                    showCatatanChatCloud(mark, editor);
                }
            } else if (catatanChatPinnedMark) {
                hideCatatanChatCloud();
            }
        });

        doc.addEventListener('scroll', function () {
            if (catatanChatPinnedMark && doc.contains(catatanChatPinnedMark)) {
                showCatatanChatCloud(catatanChatPinnedMark, editor);
            } else {
                hideCatatanChatCloud();
            }
        }, { passive: true });
    }

    /**
     * Sembunyikan dan unwrap seluruh tanda komentar dari editor
     */
    function sembunyikanTandaDiEditor() {
        hideCatatanChatCloud();
        const editor = (typeof tinymce !== 'undefined') ? tinymce.get('article-editor') : null;
        if (editor) {
            const doc = editor.getDoc();
            if (doc) {
                const anchors = doc.querySelectorAll('.catatan-editor-anchor');
                anchors.forEach(a => a.remove());

                const marks = doc.querySelectorAll('.catatan-editor-mark');
                marks.forEach(m => {
                    const parent = m.parentNode;
                    while (m.firstChild) {
                        parent.insertBefore(m.firstChild, m);
                    }
                    m.remove();
                    if (parent) parent.normalize();
                });
            }
        }

        const titleInput = document.getElementById('authorTitleInput');
        if (titleInput) {
            titleInput.classList.remove('catatan-title-marked');
        }
        const titleBadge = document.getElementById('catatanTitleBadge');
        if (titleBadge) {
            titleBadge.style.display = 'none';
        }
    }

    // Pastikan tanda komentar dibersihkan saat form disubmit agar tidak tersimpan ke database
    document.addEventListener('DOMContentLoaded', function () {
        const formArticle = document.getElementById('formCreateArticle');
        if (formArticle) {
            formArticle.addEventListener('submit', function () {
                sembunyikanTandaDiEditor();
                if (typeof tinymce !== 'undefined' && tinymce.activeEditor) {
                    tinymce.activeEditor.save();
                }
            });
        }
    });

</script>
@endsection
