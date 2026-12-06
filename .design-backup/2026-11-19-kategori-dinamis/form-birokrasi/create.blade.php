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

                <!-- Action Toolbar di atas Editor -->
                <div class="author-editor-toolbar-top">
                    <button type="button" class="btn-editor-addon" onclick="openMediaForEditor()">
                        <i class="fa-regular fa-image"></i>
                        <span>Tambahkan Media</span>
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
     MODAL PUSTAKA MEDIA (GAMBAR ANDALAN & INSERT MEDIA KE TINYMCE)
     ========================================================================= -->
<div id="modalGambarUnggulan" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-photo-film me-2 text-primary"></i> <span id="mediaModalTitle">Gambar Andalan Laporan</span>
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
            <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus gambar andalan dari laporan ini?</p>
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
    let mediaTargetContext = 'featured_image'; // featured_image | editor
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaUrl = null;
    let selectedMediaTitle = null;
    // Text Alt terisi otomatis dari judul; tulisan tangan author tidak ditimpa selama modal terbuka.
    let altDitulisTangan = false;

    @include('author.partials.editor-tinymce')

    /**
     * Buka Modal Pustaka Media untuk Gambar Andalan
     */
    function openMediaForFeaturedImage() {
        mediaTargetContext = 'featured_image';
        document.getElementById('mediaModalTitle').innerText = 'Gambar Andalan Laporan';
        document.getElementById('btnApplyMedia').innerText = 'Tetapkan Sebagai Gambar Andalan';
        bukaModalMedia(document.getElementById('featured_image_input').value || null);
    }

    /**
     * Buka Modal Pustaka Media untuk disisipkan ke TinyMCE Editor
     */
    function openMediaForEditor() {
        mediaTargetContext = 'editor';
        document.getElementById('mediaModalTitle').innerText = 'Sisipkan Media ke Laporan';
        document.getElementById('btnApplyMedia').innerText = 'Sisipkan ke Laporan';
        bukaModalMedia();
    }

    function bukaModalMedia(preSelectPath = null) {
        selectedMediaPath = null;
        selectedMediaUrl = null;
        selectedMediaTitle = null;
        selectedMediaId = null;
        altDitulisTangan = false;

        resetSidebarPreview();
        switchMediaTab('pustaka');
        loadMediaList(null, null, null, preSelectPath);
        document.getElementById('modalGambarUnggulan').style.display = 'flex';
    }

    /**
     * Folder tujuan unggahan mengikuti modal yang sedang terbuka.
     */
    function mediaJenisUnggahan() {
        return mediaTargetContext === 'editor' ? 'birokrasi-sisipan' : 'birokrasi-unggulan';
    }

    function resetSidebarPreview() {
        const sidebarPreview = document.getElementById('mediaSidebarPreviewImg');
        const emptyState = document.getElementById('mediaPreviewEmpty');
        if (emptyState) emptyState.style.display = 'flex';
        if (sidebarPreview) {
            sidebarPreview.src = '';
            sidebarPreview.style.display = 'none';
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
     * Buka konfirmasi sebelum membuang berkas dari Pustaka Media.
     */
    function hapusMediaPustaka() {
        if (!selectedMediaId) return;

        document.getElementById('hapusPustakaNamaBerkas').innerText = selectedMediaTitle || '-';

        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
    }

    /**
     * Buang berkas yang sedang dipilih dari Pustaka Media. Berkasnya di folder
     * storage sengaja tidak ikut dihapus, jadi laporan yang sudah memakai gambar
     * itu tidak rusak.
     */
    function eksekusiHapusMediaPustaka() {
        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'none';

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
        if (!selectedMediaPath) {
            alert('Silakan pilih salah satu gambar terlebih dahulu.');
            return;
        }

        if (mediaTargetContext === 'featured_image') {
            document.getElementById('featured_image_input').value = selectedMediaPath;
            document.getElementById('featuredPreviewImg').src = selectedMediaUrl;
            document.getElementById('featuredImageEmptyState').style.display = 'none';
            document.getElementById('featuredImageSelectedState').style.display = 'block';
            closeMediaModal();
        } else if (mediaTargetContext === 'editor') {
            const editor = tinymce.activeEditor;
            const namaBerkas = selectedMediaUrl.split('/').pop();

            // Satu gambar cukup sekali di isi laporan; menyisipkannya lagi
            // membuat fotonya tampil dobel di halaman laporan.
            if (editor && editor.getContent().includes(namaBerkas)) {
                alert('Gambar ini sudah disisipkan di isi laporan, jadi tidak ditambahkan lagi.');
                closeMediaModal();

                return;
            }

            const altText = document.getElementById('mediaAltText')?.value || selectedMediaTitle || 'Gambar Laporan';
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
            // Kunci versi lama pernah memulihkan lalu menyimpan kembali urutan widget form
            // berita di halaman ini, jadi kunci baru dipakai supaya simpanan cacat itu tidak
            // terpakai lagi: selama belum ada simpanan, urutan DOM yang berlaku dan Gambar
            // Andalan duduk di paling atas.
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

        grid.innerHTML = '<div class="text-muted p-4 small"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka media...</div>';

        const tglVal = tanggal ?? document.getElementById('filterMediaTanggal').value;
        const blnVal = bulan ?? document.getElementById('filterMediaBulan').value;
        const thnVal = tahun ?? document.getElementById('filterMediaTahun').value;

        const params = new URLSearchParams({ tanggal: tglVal, bulan: blnVal, tahun: thnVal });
        // Server memisahkan rak gambar andalan dari gambar yang sudah disisipkan ke isi laporan.
        if (mediaTargetContext === 'editor') params.set('rak', 'birokrasi-sisipan');

        fetch(`/author/birokrasi-media?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                const data = Array.isArray(res) ? res : (res && res.data ? res.data : []);
                grid.innerHTML = '';
                if (data.length === 0) {
                    const adaFilter = [tglVal, blnVal, thnVal].some(v => v && v !== 'semua');
                    const pesanKosong = adaFilter
                        ? 'Tidak ada gambar yang cocok dengan filter saringan.'
                        : 'Belum ada gambar di rak ini. Gunakan tab Unggah Gambar untuk menambah.';
                    grid.innerHTML = `<div class="text-muted p-4 small">${pesanKosong}</div>`;
                    updateSidebarPreview(null);
                    return;
                }

                let activeItem = null;

                data.forEach((item, index) => {
                    const terpilih = (preSelectPath && (item.file_path === preSelectPath || item.file_url === preSelectPath)) ||
                        (!preSelectPath && index === 0);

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

                    thumb.innerHTML = `
                        <img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">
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
        const empty = document.getElementById('mediaPreviewEmpty');

        img.style.display = 'none';

        if (mediaUrl) {
            img.src = mediaUrl;
            img.style.display = 'block';
            empty.style.display = 'none';
        } else {
            img.src = '';
            empty.style.display = 'flex';
        }

        terapkanAltDariJudul();
    }

    /**
     * Slug judul laporan: "Rencana Aksi Reformasi Birokrasi" -> "rencana-aksi-reformasi-birokrasi".
     * Rumusnya sama dengan pembuat slug otomatis di form berita.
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
        progressText.textContent = `Mengunggah ${filesList.length} berkas gambar...`;

        fetch('/author/birokrasi-media/upload', {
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
                loadMediaList(null, null, null, data.data[0].file_path);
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

    // Text Alt mengikuti judul laporan, selama author belum menulisnya sendiri.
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
