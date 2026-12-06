@extends('layouts.editor')

@section('title', 'Pengaturan Beranda - Editor BNN Kota Banjarmasin')

@section('content')
<style>
/* Modal Pratinjau (Lihat) tanpa wadah kartu putih (seamless lightbox) */
#modalViewImage {
    background-color: rgba(0, 0, 0, 0.78);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    z-index: 99999;
}

#modalViewImage .modal-lihat-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    max-width: 92vw;
    max-height: 90vh;
}

#modalViewImage #viewModalImg {
    display: block;
    width: auto;
    height: auto;
    min-height: min(650px, 80vh);
    max-height: 85vh;
    max-width: 90vw;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
}

#modalViewImage .modal-lihat-overlay {
    position: absolute;
    inset: 0;
    pointer-events: none;
    border-radius: 8px;
}

#modalViewImage .modal-lihat-close-btn {
    pointer-events: auto;
    position: absolute;
    top: 8px;
    right: 10px;
    width: 36px;
    height: 36px;
    background: transparent;
    border: none;
    font-size: 32px;
    font-weight: bold;
    line-height: 1;
    color: #000000;
    cursor: pointer;
    text-shadow: 0 0 5px #ffffff, 0 0 10px #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.15s ease, opacity 0.15s ease;
    z-index: 10;
}

#modalViewImage .modal-lihat-close-btn:hover {
    transform: scale(1.15);
    opacity: 0.85;
}
</style>
<div class="admin-page-container beranda-page-container">
    <div class="beranda-scroll-layout">
        <!-- Scrollable content viewport -->
        <div class="beranda-scroll-viewport" id="berandaScrollViewport">
            <div class="admin-theme-settings-wrapper">

                {{-- SECTION 1: KONTEN SLIDER HIGHLIGHT --}}
                <div class="beranda-section-block">
                    <div class="beranda-section-header">
                        <h1 class="beranda-section-title">Konten Slider Highlight</h1>
                        <a href="{{ route('beranda') }}" target="_blank" class="beranda-preview-btn" id="btnPreviewSlider" title="Lihat Pratinjau Slider Beranda">Preview</a>
                    </div>

                    <div class="admin-table-card beranda-content-box">
                        <div class="beranda-box-body">
                            <div class="beranda-gallery-grid" id="sliderGrid">
                                @foreach($sliders as $slider)
                                    <div class="beranda-content-card" 
                                         id="card-slider-{{ $slider->id }}" 
                                         data-card-id="slider-{{ $slider->id }}" 
                                         data-slider-id="{{ $slider->id }}"
                                         data-image="{{ $slider->image }}"
                                         data-title="{{ $slider->title ?? ('Konten Slider ' . $slider->order) }}"
                                         data-has-visit="{{ $slider->has_visit_button ? '1' : '0' }}"
                                         data-link-url="{{ $slider->link_url ?? '' }}">
                                        <div class="beranda-card-img-wrapper">
                                            <img src="{{ asset($slider->image) }}" 
                                                 alt="{{ $slider->title ?? 'Konten Slider' }}" 
                                                 class="beranda-card-img" 
                                                 id="img-slider-{{ $slider->id }}">

                                            @if($slider->has_visit_button && !empty($slider->link_url))
                                                <div class="beranda-card-badge-visit" title="Tombol Kunjungi Aktif: {{ $slider->link_url }}">
                                                    <i class="fa-solid fa-link"></i>
                                                    <span>Kunjungi</span>
                                                </div>
                                            @endif

                                            {{-- Floating Action Menu (Pojok Kiri Atas — Hanya Muncul Saat Diklik) --}}
                                            <div class="beranda-card-menu">
                                                <button type="button" class="beranda-menu-item btn-view-img" data-img="{{ asset($slider->image) }}" data-title="{{ $slider->title ?? 'Konten Slider' }}">
                                                    <i class="fa-solid fa-eye"></i>
                                                    <span>Lihat</span>
                                                </button>
                                                <button type="button" class="beranda-menu-item btn-reset-slider-image" 
                                                        data-id="{{ $slider->id }}" 
                                                        data-image="{{ $slider->image }}" 
                                                        data-title="{{ $slider->title ?? ('Konten Slider ' . $slider->order) }}" 
                                                        title="Atur Ulang Gambar dari Pustaka Media">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                    <span>Atur Ulang Gambar</span>
                                                </button>
                                                <button type="button" class="beranda-menu-item btn-open-edit-slider" 
                                                        data-id="{{ $slider->id }}" 
                                                        data-image="{{ $slider->image }}"
                                                        data-title="{{ $slider->title ?? '' }}"
                                                        data-has-visit="{{ $slider->has_visit_button ? '1' : '0' }}"
                                                        data-link-url="{{ $slider->link_url ?? '' }}">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                    <span>Edit Unggahan</span>
                                                </button>
                                                <button type="button" class="beranda-menu-item btn-danger-item btn-delete-slider" data-id="{{ $slider->id }}" data-title="{{ $slider->title ?? 'Konten Slider' }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Tombol Tambah Slide (Card Hijau Putus-Putus Sesuai Mockup) --}}
                                <div class="beranda-add-card" id="btnAddSlider" role="button" tabindex="0" title="Klik untuk mengunggah dan menambahkan konten slider baru">
                                    <div class="beranda-add-card-inner">
                                        <img src="{{ asset('images/assets/public/icon/icon-add-images.avif') }}" alt="Tambah Konten" class="beranda-add-icon-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: KEGIATAN KAMI DASHBOARD --}}
                <div class="beranda-section-block">
                    <div class="beranda-section-header">
                        <h1 class="beranda-section-title">Kegiatan Kami Dashboard</h1>
                        <a href="{{ route('beranda') }}#kegiatan-section" target="_blank" class="beranda-preview-btn" id="btnPreviewKegiatan" title="Lihat Pratinjau Kegiatan Kami">Preview</a>
                    </div>

                    <div class="admin-table-card beranda-content-box">
                        <div class="beranda-box-body">
                            <div class="beranda-gallery-grid" id="kegiatanGrid">
                                @foreach($kegiatans as $kegiatan)
                                    <div class="beranda-content-card" 
                                         id="card-kegiatan-{{ $kegiatan->id }}" 
                                         data-card-id="kegiatan-{{ $kegiatan->id }}" 
                                         data-kegiatan-id="{{ $kegiatan->id }}" 
                                         data-title="{{ $kegiatan->title }}"
                                         data-desc="{{ $kegiatan->description }}">
                                        <div class="beranda-card-img-wrapper">
                                            <img src="{{ asset($kegiatan->image) }}" 
                                                 alt="{{ $kegiatan->title }}" 
                                                 class="beranda-card-img" 
                                                 id="img-kegiatan-{{ $kegiatan->id }}">

                                            {{-- Floating Action Menu dengan item "Edit Unggahan" --}}
                                            <div class="beranda-card-menu">
                                                <button type="button" class="beranda-menu-item btn-view-img" data-img="{{ asset($kegiatan->image) }}" data-title="{{ $kegiatan->title }}">
                                                    <i class="fa-solid fa-eye"></i>
                                                    <span>Lihat</span>
                                                </button>
                                                <button type="button" class="beranda-menu-item btn-reset-kegiatan-image" 
                                                        data-id="{{ $kegiatan->id }}" 
                                                        data-image="{{ $kegiatan->image }}" 
                                                        data-title="{{ $kegiatan->title }}" 
                                                        title="Atur Ulang Gambar dari Pustaka Media">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                    <span>Atur Ulang Gambar</span>
                                                </button>
                                                <button type="button" class="beranda-menu-item btn-open-edit-kegiatan" data-id="{{ $kegiatan->id }}" data-title="{{ $kegiatan->title }}" data-desc="{{ $kegiatan->description }}">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                    <span>Edit Unggahan</span>
                                                </button>
                                                <button type="button" class="beranda-menu-item btn-danger-item btn-delete-kegiatan" data-card-id="kegiatan-{{ $kegiatan->id }}" data-id="{{ $kegiatan->id }}" data-title="{{ $kegiatan->title }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Tombol Tambah Kegiatan (Card Hijau Putus-Putus Sesuai Mockup) --}}
                                <div class="beranda-add-card" id="btnAddKegiatan" role="button" tabindex="0" title="Klik untuk mengunggah dan menambahkan gambar kegiatan kami baru">
                                    <div class="beranda-add-card-inner">
                                        <img src="{{ asset('images/assets/public/icon/icon-add-images.avif') }}" alt="Tambah Kegiatan" class="beranda-add-icon-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: PENGATURAN NEWS SECTION --}}
                <div class="beranda-section-block">
                    <div class="beranda-section-header">
                        <h1 class="beranda-section-title">Pengaturan News Section</h1>
                        <a href="{{ route('beranda') }}#news-page-bg" target="_blank" class="beranda-preview-btn" id="btnPreviewNewsSection" title="Lihat Pratinjau News Section Beranda">Preview</a>
                    </div>

                    <form action="{{ route('editor.beranda.news-sections.update') }}" method="POST" id="newsSectionBuilderForm" class="menu-builder-form">
                        @csrf
                        <input type="hidden" name="categories" id="newsSectionCategoriesInput">

                        <div class="menu-builder-row">
                            {{-- KARTU KIRI: TAMPILKAN BERITA --}}
                            <section class="admin-table-card menu-builder-card">
                                <div class="menu-builder-card-judul">
                                    <h1 class="menu-builder-card-nama">Tampilkan Berita</h1>
                                    <span class="menu-builder-jumlah" id="newsTampilkanJumlah">{{ count($selectedNewsCategories) }}</span>
                                </div>

                                <div class="admin-table-layout-wrapper">
                                    <div class="admin-table-scroll-viewport" id="newsTampilkanViewport" style="max-height: 195px; min-height: 120px;">
                                        <div class="menu-builder-isi">
                                            <div class="menu-drop-box" id="newsDropBoxTampilkan" data-box="tampilkan" data-kosong="Belum ada berita yang ditampilkan di dashboard — seret kategori ke kotak ini." style="flex: 1; min-height: 0;">
                                                @foreach($selectedNewsCategories as $cat)
                                                    <div class="menu-item news-item" data-id="{{ $cat->id }}">
                                                        <div class="menu-pill" draggable="true">
                                                            <i class="fa-solid fa-grip-vertical menu-pill-gagang" aria-hidden="true"></i>
                                                            <span class="menu-pill-nama">{{ $cat->name }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="admin-table-scrollpad menu-builder-scrollpad">
                                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                                        <div class="scrollpad-track">
                                            <div class="scrollpad-thumb"></div>
                                        </div>
                                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                                    </div>
                                </div>

                                <div class="menu-builder-footer menu-builder-footer--inside">
                                    <button type="submit" class="admin-modal-btn btn-primary-green" id="btnSimpanNewsSection">Simpan Pengaturan Berita</button>
                                </div>
                            </section>

                            {{-- KARTU KANAN: KATEGORI YANG TERSEDIA --}}
                            <aside class="admin-table-card menu-builder-card menu-builder-card--pool">
                                <div class="menu-builder-card-judul">
                                    <h1 class="menu-builder-card-nama">Kategori yang tersedia</h1>
                                    <span class="menu-builder-jumlah" id="newsPoolJumlah">{{ count($availableNewsCategories) }}</span>
                                </div>

                                <div class="admin-table-layout-wrapper">
                                    <div class="admin-table-scroll-viewport" id="newsPoolViewport" style="max-height: 195px; min-height: 120px;">
                                        <div class="menu-builder-isi menu-builder-isi--pool">
                                            <div class="menu-drop-box menu-drop-box--pool" id="newsDropBoxPool" data-box="pool" data-kosong="Semua kategori sudah ditampilkan di dashboard.">
                                                @foreach($availableNewsCategories as $cat)
                                                    <div class="menu-item news-item" data-id="{{ $cat->id }}">
                                                        <div class="menu-pill" draggable="true">
                                                            <i class="fa-solid fa-grip-vertical menu-pill-gagang" aria-hidden="true"></i>
                                                            <span class="menu-pill-nama">{{ $cat->name }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="admin-table-scrollpad menu-builder-scrollpad">
                                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                                        <div class="scrollpad-track">
                                            <div class="scrollpad-thumb"></div>
                                        </div>
                                        <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                                    </div>
                                </div>
                            </aside>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <!-- Main Scrollpad di ujung kanan (Tinggi dari bawah topbar sampai bawah tombol keluar akun) -->
        <div class="admin-table-scrollpad main-scrollpad" id="mainScrollpad">
            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="mainScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
            <div class="scrollpad-track" id="mainScrollpadTrack">
                <div class="scrollpad-thumb" id="mainScrollpadThumb"></div>
            </div>
            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="mainScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
        </div>
    </div>
</div>

{{-- MODAL GAMBAR SLIDER HIGHLIGHT (SESUAI MOCKUP PUSTAKA MEDIA & UNGGAH GAMBAR) --}}
<div id="modalSliderHighlight" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-images me-2 text-primary"></i> Gambar Slider Highlight
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalSliderHighlight" aria-label="Tutup">&times;</button>
        </div>

        <!-- Tabs Modal -->
        <div class="slider-modal-tabs">
            <button type="button" class="slider-tab-btn active" id="tabBtnPustakaMedia" data-tab="tabPustakaMedia">Pustaka Media</button>
            <button type="button" class="slider-tab-btn" id="tabBtnUnggahGambar" data-tab="tabUnggahGambar">Unggah Gambar</button>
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
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                        <div class="media-select-wrap">
                            <select id="filterMediaTahun" class="media-select">
                                <option value="semua">Semua Tahun</option>
                                <option value="2026">2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                            </select>
                        </div>
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMedia">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau & Pengaturan Tambahan -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid Card dengan Scrollpad di dalamnya -->
                    <div class="media-gallery-card">
                        <div class="media-gallery-scroll" id="mediaGalleryContainer">
                            <div class="media-gallery-grid" id="mediaGrid">
                                <!-- Dimuat dinamis lewat loadMediaList() -->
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
                        <div class="media-sidebar-section" id="sectionSliderAksiMedia" style="display: none;">
                            <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" disabled>
                                <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Gambar</span>
                            </button>
                        </div>

                        <!-- Pengaturan Tambahan -->
                        <div class="media-sidebar-section" id="sectionSliderPengaturanTambahan" style="display: none;">
                            <h4 class="media-sidebar-heading">Pengaturan Tambahan</h4>
                            <label class="media-checkbox-row" for="checkTambahKunjungi">
                                <input type="checkbox" id="checkTambahKunjungi" class="media-checkbox-input">
                                <span class="media-checkbox-label">Tambahkan Tombol Kunjungi</span>
                            </label>

                            <div id="wrapperLinkTujuan" class="media-link-wrapper" style="display: none;">
                                <label for="inputLinkTujuan" class="media-input-label">Masukkan Link Tujuan</label>
                                <input type="url" 
                                       id="inputLinkTujuan" 
                                       class="media-text-input" 
                                       placeholder="https://tiktok.com/@... atau https://instagram.com/p/...">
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
                    <div class="slider-dropzone-box" id="sliderDropzone">
                        <div class="slider-dropzone-inner">
                            <svg class="slider-dropzone-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 32V38C8 39.1 8.9 40 10 40H38C39.1 40 40 39.1 40 38V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <path d="M14 22L24 12L34 22" stroke="#9ca3af" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 12V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <rect x="8" y="8" width="32" height="32" rx="6" stroke="#9ca3af" stroke-width="2.5" stroke-dasharray="4 4" fill="none"/>
                            </svg>
                            <p class="slider-dropzone-main-text">Click or drag files to this area to upload.</p>
                            <p class="slider-dropzone-sub-text">You can upload up to 3 files.</p>
                            <input type="file" id="mediaDropzoneInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" style="display: none;">
                        </div>
                    </div>
                    <p class="slider-dropzone-footer-note">Ukuran Maksimal Unggahan Berkas: 20mb</p>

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
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalSliderHighlight">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnApplySliderModal">
                <span>Terapkan Perubahan</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL GAMBAR KEGIATAN KAMI (PUSTAKA MEDIA & UNGGAH GAMBAR KHUSUS KEGIATAN) --}}
<div id="modalKegiatanKami" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-images me-2 text-primary"></i> Gambar Kegiatan Kami
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalKegiatanKami" aria-label="Tutup">&times;</button>
        </div>

        <!-- Tabs Modal -->
        <div class="slider-modal-tabs">
            <button type="button" class="slider-tab-btn active" id="tabBtnPustakaMediaKegiatan" data-tab="tabPustakaMediaKegiatan">Pustaka Media</button>
            <button type="button" class="slider-tab-btn" id="tabBtnUnggahGambarKegiatan" data-tab="tabUnggahGambarKegiatan">Unggah Gambar</button>
        </div>

        <!-- Body Modal -->
        <div class="slider-modal-body">
            <!-- TAB 1: PUSTAKA MEDIA -->
            <div class="slider-tab-pane active" id="tabPustakaMediaKegiatan">
                <!-- Filter Bar: Saring Media -->
                <div class="media-filter-bar">
                    <span class="media-filter-label">Saring Media</span>
                    <div class="media-filter-controls">
                        <div class="media-select-wrap">
                            <select id="filterMediaKegiatanTanggal" class="media-select">
                                <option value="semua">Semua Tanggal</option>
                                @for($d = 1; $d <= 31; $d++)
                                    <option value="{{ $d }}">{{ $d }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="media-select-wrap">
                            <select id="filterMediaKegiatanBulan" class="media-select">
                                <option value="semua">Semua Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                        <div class="media-select-wrap">
                            <select id="filterMediaKegiatanTahun" class="media-select">
                                <option value="semua">Semua Tahun</option>
                                <option value="2026">2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                            </select>
                        </div>
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMediaKegiatan">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau & Form Tambah Kegiatan -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid Card dengan Scrollpad di dalamnya -->
                    <div class="media-gallery-card">
                        <div class="media-gallery-scroll" id="mediaKegiatanGalleryContainer">
                            <div class="media-gallery-grid" id="mediaKegiatanGrid">
                                <div class="text-muted p-4 small" id="mediaKegiatanLoadingIndicator">
                                    <i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka media kegiatan...
                                </div>
                            </div>
                        </div>

                        <div class="author-modal-scrollpad media-gallery-scrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track"><div class="scrollpad-thumb"></div></div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Card Pratinjau Gambar & Form Data Kegiatan -->
                    <div class="media-sidebar-card">
                        <div class="media-sidebar-panel" id="mediaKegiatanSidebarPanel">
                        <!-- Pratinjau Gambar -->
                        <div class="media-sidebar-section">
                            <h4 class="media-sidebar-heading">Pratinjau Gambar</h4>
                            <div class="media-preview-box">
                                <div id="mediaKegiatanPreviewSkeleton" class="media-preview-skeleton" style="display: none;">
                                    <div class="media-skeleton-thumb media-skeleton-shimmer"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 75%;"></div>
                                    <div class="media-skeleton-line media-skeleton-shimmer" style="width: 50%;"></div>
                                </div>
                                <img src="" alt="Pratinjau Gambar" id="mediaKegiatanSidebarPreviewImg" class="media-preview-img" style="display: none;">
                                <div id="mediaKegiatanPreviewEmpty" class="media-preview-empty">
                                    <i class="fa-regular fa-image"></i>
                                    <span>Pilih gambar dari daftar di sebelah kiri</span>
                                </div>
                            </div>
                        </div>

                        <!-- Buang berkas dari Pustaka Media Kegiatan -->
                        <div class="media-sidebar-section" id="sectionKegiatanAksiMedia" style="display: none;">
                            <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaKegiatanPustaka" disabled>
                                <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaKegiatanPustaka">Hapus Gambar</span>
                            </button>
                        </div>

                        <!-- Form Informasi Kegiatan Baru -->
                        <div class="media-sidebar-section" id="sectionKegiatanForm" style="display: none;">
                            <h4 class="media-sidebar-heading">Informasi Kegiatan</h4>
                            <div style="margin-bottom: 12px;">
                                <label for="inputTambahKegiatanTitle" class="media-input-label">Judul Kegiatan</label>
                                <input type="text" id="inputTambahKegiatanTitle" class="media-text-input" placeholder="Masukkan judul kegiatan" required>
                            </div>
                            <div>
                                <label for="inputTambahKegiatanDesc" class="media-input-label">Deskripsi Kegiatan</label>
                                <textarea id="inputTambahKegiatanDesc" class="media-text-input" rows="4" placeholder="Masukkan deskripsi kegiatan" required style="resize: vertical;"></textarea>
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

            <!-- TAB 2: UNGGAH GAMBAR KEGIATAN -->
            <div class="slider-tab-pane" id="tabUnggahGambarKegiatan" style="display: none;">
                <div class="slider-dropzone-wrapper">
                    <div class="slider-dropzone-box" id="kegiatanDropzone">
                        <div class="slider-dropzone-inner">
                            <svg class="slider-dropzone-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 32V38C8 39.1 8.9 40 10 40H38C39.1 40 40 39.1 40 38V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <path d="M14 22L24 12L34 22" stroke="#9ca3af" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 12V32" stroke="#9ca3af" stroke-width="3" stroke-linecap="round"/>
                                <rect x="8" y="8" width="32" height="32" rx="6" stroke="#9ca3af" stroke-width="2.5" stroke-dasharray="4 4" fill="none"/>
                            </svg>
                            <p class="slider-dropzone-main-text">Click or drag files to this area to upload.</p>
                            <p class="slider-dropzone-sub-text">You can upload up to 3 files.</p>
                            <input type="file" id="mediaKegiatanDropzoneInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" style="display: none;">
                        </div>
                    </div>
                    <p class="slider-dropzone-footer-note">Ukuran Maksimal Unggahan Berkas: 20mb</p>

                    <div id="uploadKegiatanProgressContainer" style="display: none; width: 100%; max-width: 600px; margin: 16px auto 0;">
                        <div style="background: #e5e7eb; border-radius: 9999px; height: 8px; overflow: hidden;">
                            <div id="uploadKegiatanProgressBar" style="background: #0084ff; height: 100%; width: 0%; transition: width 0.2s ease;"></div>
                        </div>
                        <p id="uploadKegiatanProgressText" style="text-align: center; font-size: 12px; color: #6b7280; margin-top: 6px;">Mengunggah berkas kegiatan...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKegiatanKami">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnApplyKegiatanModal">
                <span>Terapkan Perubahan</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL EDIT DATA INFORMASI KEGIATAN --}}
<div id="modalEditKegiatan" class="author-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-md admin-modal-card-flex modal-edit-container">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Edit Data Informasi Kegiatan
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalEditKegiatan" aria-label="Tutup">&times;</button>
        </div>
        <form id="formEditKegiatan" class="author-modal-form">
            @csrf
            <input type="hidden" id="editKegiatanId">
            <div class="modal-edit-middle-row">
                <div class="admin-modal-body author-modal-body" id="modalKegiatanScrollViewport">
                    <div class="admin-form-group">
                        <label for="editKegiatanTitle" class="admin-form-label">Judul Kegiatan</label>
                        <input type="text" id="editKegiatanTitle" class="admin-form-input" required placeholder="Masukkan judul kegiatan">
                    </div>
                    <div class="admin-form-group">
                        <label for="editKegiatanDesc" class="admin-form-label">Deskripsi Kegiatan</label>
                        <textarea id="editKegiatanDesc" class="admin-form-input admin-form-textarea" rows="6" required placeholder="Masukkan deskripsi kegiatan"></textarea>
                    </div>
                </div>
                <div class="author-modal-scrollpad" id="modalKegiatanScrollpad">
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="modalKegiatanScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                    <div class="scrollpad-track" id="modalKegiatanScrollpadTrack">
                        <div class="scrollpad-thumb" id="modalKegiatanScrollpadThumb"></div>
                    </div>
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="modalKegiatanScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
                </div>
            </div>
            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalEditKegiatan">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue" id="btnSubmitEditKegiatan">
                    <span>Terapkan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL LIGHTBOX / LIHAT GAMBAR (SEAMLESS LIGHTBOX TANPA WADAH KARTU) --}}
<div id="modalViewImage" class="beranda-modal-backdrop" style="display: none;">
    <div class="modal-lihat-wrapper">
        <img src="" alt="Pratinjau Gambar" id="viewModalImg" class="rounded shadow-lg d-block">
        <span id="viewModalTitle" class="visually-hidden">Pratinjau Gambar</span>
        
        <!-- Filter/layer tak terlihat di atas layer gambar yang otomatis mengikuti ukuran foto -->
        <div class="modal-lihat-overlay">
            <button type="button" class="admin-modal-close-btn modal-lihat-close-btn" data-modal-close="modalViewImage" aria-label="Tutup">
                &times;
            </button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div id="modalDeleteCard" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Konten
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalDeleteCard">&times;</button>
        </div>
        <div class="admin-modal-body py-3">
            <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus konten ini?</p>
        </div>
        <div class="admin-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalDeleteCard">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnConfirmDelete">Ya</button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA --}}
<div id="modalKonfirmasiHapusPustaka" class="beranda-modal-backdrop" style="display: none;">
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
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnYaHapusPustaka">Ya</button>
        </div>
    </div>
</div>

{{--  MODAL PREVIEW BERANDA  --}}
<div id="modalPreviewBeranda" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-lg admin-modal-card-flex">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-eye me-2 text-primary"></i> <span id="previewModalTitle">Pratinjau Tampilan Beranda Publik</span>
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalPreviewBeranda">&times;</button>
        </div>
        <div class="admin-modal-body admin-modal-body-fill" style="overflow-y: auto;">
            <p class="text-muted small mb-3">
                <i class="fa-solid fa-circle-info me-1 text-primary"></i> Ini adalah simulasi tampilan yang akan dilihat oleh pengunjung pada halaman Beranda utama.
            </p>
            <div id="previewSimulationContainer" style="border-radius: 8px; overflow: hidden; box-shadow: 0 4px 14px rgba(0,0,0,0.12);">
                <img id="previewSimulationImg" src="{{ asset('storage/slider/bawaan/content-1-slideshow.avif') }}" alt="Preview" style="width: 100%; height: auto; display: block;">
            </div>
        </div>
        <div class="admin-modal-footer">
            <a href="{{ url('/') }}" target="_blank" class="admin-modal-btn btn-primary-blue">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Buka Halaman Utama
            </a>
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalPreviewBeranda">Tutup</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // State untuk Modal Gambar Slider Highlight
        let modalSliderMode = 'create'; // 'create' atau 'edit'
        let currentSliderId = null;
        let selectedMediaPath = null;
        let selectedMediaId = null;
        let deleteType = null; // 'slider' atau 'kegiatan'
        let deleteTargetId = null;
        let hapusPustakaTargetType = 'slider'; // 'slider' atau 'kegiatan'

        // State untuk Modal Gambar Kegiatan Kami
        let selectedKegiatanMediaPath = null;
        let selectedKegiatanMediaId = null;
        let modalKegiatanMode = 'create'; // 'create' atau 'reset_image'
        let currentKegiatanId = null;

        // ===== MAIN SCROLLPAD (DI UJUNG KANAN LAYAR, DARI BAWAH TOPBAR KE BAWAH KELUAR AKUN) =====
        const mainViewport = document.getElementById('berandaScrollViewport');
        const mainTrack = document.getElementById('mainScrollpadTrack');
        const mainThumb = document.getElementById('mainScrollpadThumb');
        const mainUpBtn = document.getElementById('mainScrollUpBtn');
        const mainDownBtn = document.getElementById('mainScrollDownBtn');

        function updateMainScrollpad() {
            if (!mainViewport || !mainTrack || !mainThumb) return;
            const scrollHeight = mainViewport.scrollHeight;
            const clientHeight = mainViewport.clientHeight;
            const trackHeight = mainTrack.clientHeight;

            if (trackHeight <= 0) return;

            if (scrollHeight <= clientHeight) {
                mainThumb.style.height = (trackHeight - 4) + 'px';
                mainThumb.style.top = '2px';
                return;
            }

            const thumbHeight = Math.max(30, Math.floor((clientHeight / scrollHeight) * trackHeight));
            const maxThumbTop = Math.max(0, trackHeight - thumbHeight);
            const thumbTop = Math.min(maxThumbTop, Math.max(0, (mainViewport.scrollTop / (scrollHeight - clientHeight)) * maxThumbTop));

            mainThumb.style.height = thumbHeight + 'px';
            mainThumb.style.top = thumbTop + 'px';
        }

        if (mainViewport && mainTrack && mainThumb) {
            mainViewport.addEventListener('scroll', updateMainScrollpad);
            window.addEventListener('resize', updateMainScrollpad);

            if (mainUpBtn) {
                mainUpBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    mainViewport.scrollBy({ top: -80, behavior: 'smooth' });
                });
            }

            if (mainDownBtn) {
                mainDownBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    mainViewport.scrollBy({ top: 80, behavior: 'smooth' });
                });
            }

            mainTrack.addEventListener('click', function (e) {
                if (e.target === mainThumb) return;
                const trackRect = mainTrack.getBoundingClientRect();
                const clickY = e.clientY - trackRect.top;
                const trackH = mainTrack.clientHeight;
                const scrollRatio = clickY / trackH;
                mainViewport.scrollTop = scrollRatio * (mainViewport.scrollHeight - mainViewport.clientHeight);
            });

            let isDraggingMain = false;
            let startYMain = 0;
            let startScrollTopMain = 0;

            mainThumb.addEventListener('mousedown', function (e) {
                isDraggingMain = true;
                startYMain = e.clientY;
                startScrollTopMain = mainViewport.scrollTop;
                document.body.style.userSelect = 'none';
            });

            window.addEventListener('mousemove', function (e) {
                if (!isDraggingMain) return;
                const deltaY = e.clientY - startYMain;
                const trackH = mainTrack.clientHeight;
                const thumbH = mainThumb.clientHeight;
                const scrollableTrackHeight = trackH - thumbH;
                if (scrollableTrackHeight <= 0) return;

                const scrollRatio = deltaY / scrollableTrackHeight;
                const scrollDelta = scrollRatio * (mainViewport.scrollHeight - mainViewport.clientHeight);
                mainViewport.scrollTop = startScrollTopMain + scrollDelta;
            });

            window.addEventListener('mouseup', function () {
                if (isDraggingMain) {
                    isDraggingMain = false;
                    document.body.style.userSelect = '';
                }
            });

            setTimeout(updateMainScrollpad, 100);
        }

        // Toast Notifikasi: mengikuti sistem alert tanggapan berita / notifikasi mengambang
        function showToast(message, isSuccess = true) {
            if (typeof window.tampilkanNotifikasi === 'function') {
                window.tampilkanNotifikasi(message, isSuccess ? 'sukses' : 'gagal');
            } else {
                let wadah = document.getElementById('notifFlashLayer');
                if (!wadah) {
                    wadah = document.createElement('div');
                    wadah.id = 'notifFlashLayer';
                    wadah.className = 'notif-flash-layer';
                    wadah.innerHTML = '<div class="notif-flash-stack"></div>';
                    document.body.appendChild(wadah);
                }
                const kotak = document.createElement('div');
                kotak.className = 'notif-flash notif-' + (isSuccess ? 'sukses' : 'gagal');
                kotak.setAttribute('role', isSuccess ? 'status' : 'alert');
                const ikon = document.createElement('i');
                ikon.className = isSuccess ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation';
                const teks = document.createElement('span');
                teks.textContent = message;
                kotak.append(ikon, teks);
                wadah.querySelector('.notif-flash-stack').appendChild(kotak);
                kotak.addEventListener('click', () => { kotak.classList.add('notif-flash-keluar'); setTimeout(() => kotak.remove(), 300); });
                setTimeout(() => { if (kotak.isConnected) { kotak.classList.add('notif-flash-keluar'); setTimeout(() => kotak.remove(), 300); } }, 5000);
            }
        }
        window.showToast = showToast;

        // ===== 0. TOGGLE MENU DROPDOWN HANYA SAAT GAMBAR DIKLIK =====
        document.addEventListener('click', function (e) {
            const card = e.target.closest('.beranda-content-card');
            const menu = e.target.closest('.beranda-card-menu');

            if (menu) {
                if (e.target.closest('.btn-view-img') || 
                    e.target.closest('.btn-delete-slider') || 
                    e.target.closest('.btn-delete-kegiatan') || 
                    e.target.closest('.btn-open-edit-slider') || 
                    e.target.closest('.btn-open-edit-kegiatan')) {
                    card?.classList.remove('show-menu');
                }
                return;
            }

            if (card) {
                const isAlreadyOpen = card.classList.contains('show-menu');
                document.querySelectorAll('.beranda-content-card.show-menu').forEach(function (c) {
                    c.classList.remove('show-menu');
                });
                if (!isAlreadyOpen) {
                    card.classList.add('show-menu');
                }
                return;
            }

            document.querySelectorAll('.beranda-content-card.show-menu').forEach(function (c) {
                c.classList.remove('show-menu');
            });
        });

        // ===== 1. LIHAT GAMBAR (MODAL LIGHTBOX) =====
        function bindViewButtons() {
            document.querySelectorAll('.btn-view-img').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const imgSrc = this.dataset.img;
                    const imgTitle = this.dataset.title || 'Pratinjau Gambar';
                    const imgEl = document.getElementById('viewModalImg');
                    if (imgEl) imgEl.src = imgSrc;
                    const titleEl = document.getElementById('viewModalTitle');
                    if (titleEl) titleEl.textContent = imgTitle;
                    document.getElementById('modalViewImage').style.display = 'flex';
                };
            });
        }
        bindViewButtons();

        const closeViewImageBtn = document.querySelector('#modalViewImage .modal-lihat-close-btn');
        if (closeViewImageBtn) {
            closeViewImageBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                document.getElementById('modalViewImage').style.display = 'none';
            });
        }

        // ===== 2. PUSTAKA MEDIA: LOAD & FILTER AJAX =====
        function loadMediaList(tanggal = 'semua', bulan = 'semua', tahun = 'semua', preSelectPath = null) {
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
            const secAksi = document.getElementById('sectionSliderAksiMedia');
            const secTambahan = document.getElementById('sectionSliderPengaturanTambahan');
            const panel = document.querySelector('#modalSliderHighlight .media-sidebar-panel');

            if (skel) skel.style.display = 'flex';
            if (empty) empty.style.display = 'none';
            if (img) img.style.display = 'none';
            if (secAksi) secAksi.style.display = 'none';
            if (secTambahan) secTambahan.style.display = 'none';
            if (panel) {
                panel.classList.remove('has-selection');
                panel.style.overflowY = 'hidden';
                panel.scrollTop = 0;
            }

            selectedMediaId = null;
            sinkronTombolHapusMedia();

            const params = new URLSearchParams({ tanggal, bulan, tahun });
            fetch(`/editor/beranda/media?${params.toString()}`)
                .then(res => res.json())
                .then(res => {
                    if (skel) skel.style.display = 'none';
                    if (!res.success || !res.data || res.data.length === 0) {
                        grid.innerHTML = '<div class="p-4 small text-muted text-center" style="grid-column: 1 / -1;">Belum ada berkas media. Silakan unggah gambar di tab Unggah Gambar.</div>';
                        updateSidebarPreview(null);
                        return;
                    }

                    grid.innerHTML = '';
                    let activeItem = null;

                    res.data.forEach((item) => {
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
                        if (item.used_in_slider) {
                            const formatted = item.used_in_slider.replace('Sedang Digunakan ', 'Sedang Digunakan<br>');
                            usedBadgeHtml = `<div class="media-used-overlay">${formatted}</div>`;
                        }

                        thumb.innerHTML = `
                            <img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">
                            ${usedBadgeHtml}
                            <div class="media-selected-badge" style="display: ${isMatch ? 'flex' : 'none'};">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        `;

                        thumb.addEventListener('click', function () {
                            grid.querySelectorAll('.media-thumb-item').forEach(el => {
                                el.classList.remove('selected');
                                const b = el.querySelector('.media-selected-badge');
                                if (b) b.style.display = 'none';
                            });

                            this.classList.add('selected');
                            const b = this.querySelector('.media-selected-badge');
                            if (b) b.style.display = 'flex';

                            selectedMediaPath = item.file_path;
                            selectedMediaId = item.id;
                            sinkronTombolHapusMedia();
                            updateSidebarPreview(item.file_url);
                        });

                        grid.appendChild(thumb);
                    });

                    if (activeItem) {
                        selectedMediaPath = activeItem.file_path;
                        selectedMediaId = activeItem.id;
                        sinkronTombolHapusMedia();
                        updateSidebarPreview(activeItem.file_url);
                    } else {
                        selectedMediaPath = null;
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

        function updateSidebarPreview(imageUrl) {
            const img = document.getElementById('mediaSidebarPreviewImg');
            const empty = document.getElementById('mediaPreviewEmpty');
            const skel = document.getElementById('mediaPreviewSkeleton');
            const secAksi = document.getElementById('sectionSliderAksiMedia');
            const secTambahan = document.getElementById('sectionSliderPengaturanTambahan');
            const panel = document.querySelector('#modalSliderHighlight .media-sidebar-panel');

            if (skel) skel.style.display = 'none';

            if (imageUrl) {
                img.src = imageUrl;
                img.style.display = 'block';
                empty.style.display = 'none';
                if (secAksi) secAksi.style.display = 'block';
                if (secTambahan) secTambahan.style.display = (modalSliderMode === 'reset_image') ? 'none' : 'block';
                if (panel) {
                    panel.classList.add('has-selection');
                    panel.style.overflowY = 'auto';
                }
            } else {
                img.style.display = 'none';
                empty.style.display = 'flex';
                if (secAksi) secAksi.style.display = 'none';
                if (secTambahan) secTambahan.style.display = 'none';
                if (panel) {
                    panel.classList.remove('has-selection');
                    panel.style.overflowY = 'hidden';
                    panel.scrollTop = 0;
                }
            }
        }

        /**
         * Tombol hapus hanya aktif selama ada berkas yang sedang dipratinjau.
         */
        function sinkronTombolHapusMedia() {
            const tombol = document.getElementById('btnHapusMediaPustaka');
            if (tombol) tombol.disabled = !selectedMediaId;
        }

        function sinkronTombolHapusMediaKegiatan() {
            const tombol = document.getElementById('btnHapusMediaKegiatanPustaka');
            if (tombol) tombol.disabled = !selectedKegiatanMediaId;
        }

        /**
         * Buka konfirmasi sebelum membuang berkas yang sedang dipilih dari Pustaka Media.
         */
        function hapusMediaPustaka() {
            hapusPustakaTargetType = 'slider';
            if (!selectedMediaId) return;

            const elNama = document.getElementById('hapusPustakaNamaBerkas');
            if (elNama) elNama.innerText =
                (selectedMediaPath || '-').split('/').pop();
            document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
        }

        function hapusMediaKegiatanPustaka() {
            hapusPustakaTargetType = 'kegiatan';
            if (!selectedKegiatanMediaId) return;

            const elNama = document.getElementById('hapusPustakaNamaBerkas');
            if (elNama) elNama.innerText =
                (selectedKegiatanMediaPath || '-').split('/').pop();
            document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
        }

        /**
         * Buang berkas yang sedang dipilih dari Pustaka Media. Berkasnya di folder
         * storage sengaja tidak ikut dihapus supaya slider/kegiatan yang masih
         * memakainya tidak rusak.
         */
        function eksekusiHapusMediaPustaka() {
            document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'none';

            if (hapusPustakaTargetType === 'slider') {
                if (!selectedMediaId) return;

                fetch(`/editor/beranda/media/${selectedMediaId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message || 'permintaan ditolak');

                        selectedMediaId = null;
                        selectedMediaPath = null;
                        sinkronTombolHapusMedia();
                        loadMediaList();
                        showToast('Berkas dihapus dari pustaka media.');
                    })
                    .catch(err => showToast('Gagal menghapus: ' + err.message, false));
            } else if (hapusPustakaTargetType === 'kegiatan') {
                if (!selectedKegiatanMediaId) return;

                fetch(`/editor/beranda/media-kegiatan/${selectedKegiatanMediaId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message || 'permintaan ditolak');

                        selectedKegiatanMediaId = null;
                        selectedKegiatanMediaPath = null;
                        sinkronTombolHapusMediaKegiatan();
                        loadMediaKegiatanList();
                        showToast('Berkas kegiatan dihapus dari pustaka media.');
                    })
                    .catch(err => showToast('Gagal menghapus: ' + err.message, false));
            }
        }

        const btnHapusMediaPustaka = document.getElementById('btnHapusMediaPustaka');
        if (btnHapusMediaPustaka) {
            btnHapusMediaPustaka.addEventListener('click', hapusMediaPustaka);
        }

        const btnHapusMediaKegiatanPustaka = document.getElementById('btnHapusMediaKegiatanPustaka');
        if (btnHapusMediaKegiatanPustaka) {
            btnHapusMediaKegiatanPustaka.addEventListener('click', hapusMediaKegiatanPustaka);
        }

        const btnYaHapusPustaka = document.getElementById('btnYaHapusPustaka');
        if (btnYaHapusPustaka) {
            btnYaHapusPustaka.addEventListener('click', eksekusiHapusMediaPustaka);
        }

        // Filter button
        const btnApplyFilterMedia = document.getElementById('btnApplyFilterMedia');
        if (btnApplyFilterMedia) {
            btnApplyFilterMedia.addEventListener('click', function () {
                const t = document.getElementById('filterMediaTanggal').value;
                const b = document.getElementById('filterMediaBulan').value;
                const y = document.getElementById('filterMediaTahun').value;
                loadMediaList(t, b, y, selectedMediaPath);
            });
        }

        // ===== 3. MODAL SLIDER HIGHLIGHT: TAB SWITCHING =====
        const tabBtnPustakaMedia = document.getElementById('tabBtnPustakaMedia');
        const tabBtnUnggahGambar = document.getElementById('tabBtnUnggahGambar');
        const tabPustakaMedia = document.getElementById('tabPustakaMedia');
        const tabUnggahGambar = document.getElementById('tabUnggahGambar');

        function switchTab(tab) {
            if (tab === 'pustaka') {
                tabBtnPustakaMedia.classList.add('active');
                tabBtnUnggahGambar.classList.remove('active');
                tabPustakaMedia.style.display = 'flex';
                tabUnggahGambar.style.display = 'none';
            } else {
                tabBtnUnggahGambar.classList.add('active');
                tabBtnPustakaMedia.classList.remove('active');
                tabUnggahGambar.style.display = 'flex';
                tabPustakaMedia.style.display = 'none';
            }
        }

        if (tabBtnPustakaMedia) tabBtnPustakaMedia.addEventListener('click', () => switchTab('pustaka'));
        if (tabBtnUnggahGambar) tabBtnUnggahGambar.addEventListener('click', () => switchTab('unggah'));

        // Checkbox "Tambahkan Tombol Kunjungi" Toggle
        const checkTambahKunjungi = document.getElementById('checkTambahKunjungi');
        const wrapperLinkTujuan = document.getElementById('wrapperLinkTujuan');
        const inputLinkTujuan = document.getElementById('inputLinkTujuan');

        if (checkTambahKunjungi) {
            checkTambahKunjungi.addEventListener('change', function () {
                if (this.checked) {
                    wrapperLinkTujuan.style.display = 'flex';
                    inputLinkTujuan.focus();
                } else {
                    wrapperLinkTujuan.style.display = 'none';
                }
            });
        }

        // ===== 4. BUKA MODAL SLIDER HIGHLIGHT =====
        // A. Klik Card Hijau (Tambah Slide Baru)
        const btnAddSlider = document.getElementById('btnAddSlider');
        if (btnAddSlider) {
            btnAddSlider.addEventListener('click', function () {
                modalSliderMode = 'create';
                currentSliderId = null;
                selectedMediaPath = null;

                const secTambahan = document.getElementById('sectionSliderPengaturanTambahan');
                if (secTambahan) secTambahan.style.display = 'block';

                // Reset Pengaturan Tambahan
                checkTambahKunjungi.checked = false;
                wrapperLinkTujuan.style.display = 'none';
                inputLinkTujuan.value = '';

                switchTab('pustaka');
                document.getElementById('modalSliderHighlight').style.display = 'flex';
                loadMediaList();
            });
        }

        // B. Klik "Edit Unggahan" pada Menu Slider
        function bindEditSliderButtons() {
            document.querySelectorAll('.btn-open-edit-slider').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    card?.classList.remove('show-menu');

                    modalSliderMode = 'edit';
                    currentSliderId = this.dataset.id;
                    const existingImg = this.dataset.image;
                    const hasVisit = this.dataset.hasVisit === '1';
                    const linkUrl = this.dataset.linkUrl || '';

                    const secTambahan = document.getElementById('sectionSliderPengaturanTambahan');
                    if (secTambahan) secTambahan.style.display = 'block';

                    // Isi Pengaturan Tambahan
                    checkTambahKunjungi.checked = hasVisit;
                    if (hasVisit) {
                        wrapperLinkTujuan.style.display = 'flex';
                        inputLinkTujuan.value = linkUrl;
                    } else {
                        wrapperLinkTujuan.style.display = 'none';
                        inputLinkTujuan.value = '';
                    }

                    switchTab('pustaka');
                    document.getElementById('modalSliderHighlight').style.display = 'flex';
                    loadMediaList('semua', 'semua', 'semua', existingImg);
                };
            });
        }
        bindEditSliderButtons();

        // ===== 5. UNGGAH GAMBAR DRAG & DROP KE PUSTAKA MEDIA =====
        const sliderDropzone = document.getElementById('sliderDropzone');
        const mediaDropzoneInput = document.getElementById('mediaDropzoneInput');

        if (sliderDropzone && mediaDropzoneInput) {
            sliderDropzone.addEventListener('click', () => mediaDropzoneInput.click());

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
                    handleFilesUpload(e.dataTransfer.files);
                }
            });

            mediaDropzoneInput.addEventListener('change', function () {
                if (this.files && this.files.length > 0) {
                    handleFilesUpload(this.files);
                }
            });
        }

        function handleFilesUpload(filesList) {
            if (filesList.length > 3) {
                showToast('Anda hanya dapat mengunggah maksimal 3 berkas sekaligus.', false);
                return;
            }

            for (let i = 0; i < filesList.length; i++) {
                if (filesList[i].size > 20 * 1024 * 1024) {
                    showToast(`Ukuran berkas "${filesList[i].name}" terlalu besar! Maksimal 20 MB per berkas.`, false);
                    return;
                }
            }

            const formData = new FormData();
            for (let i = 0; i < filesList.length; i++) {
                formData.append('files[]', filesList[i]);
            }
            formData.append('_token', csrfToken);

            // Beralih ke tab pustaka agar progress upload terlihat langsung di dalam grid
            switchTab('pustaka');

            // Tampilkan Skeleton di sidebar preview selama proses unggah
            const skel = document.getElementById('mediaPreviewSkeleton');
            const empty = document.getElementById('mediaPreviewEmpty');
            const previewImg = document.getElementById('mediaSidebarPreviewImg');
            const secAksi = document.getElementById('sectionSliderAksiMedia');
            const secTambahan = document.getElementById('sectionSliderPengaturanTambahan');
            const panel = document.querySelector('#modalSliderHighlight .media-sidebar-panel');
            if (skel) skel.style.display = 'flex';
            if (empty) empty.style.display = 'none';
            if (previewImg) previewImg.style.display = 'none';
            if (secAksi) secAksi.style.display = 'none';
            if (secTambahan) secTambahan.style.display = 'none';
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
                ? `${filesList.length} berkas gambar diunggah...`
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
            if (progressText) progressText.textContent = `Mengunggah ${filesList.length} berkas gambar...`;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/editor/beranda/media/upload', true);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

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
                    if (mediaDropzoneInput) mediaDropzoneInput.value = '';

                    if (data && data.success && data.data && data.data.length > 0) {
                        showToast(data.message || 'Berkas berhasil diunggah!');
                        const newestPath = data.data[0].file_path;
                        loadMediaList('semua', 'semua', 'semua', newestPath);
                    } else {
                        if (skel) skel.style.display = 'none';
                        showToast((data && data.message) ? data.message : 'Gagal mengunggah berkas.', false);
                        loadMediaList();
                    }
                }, 400);
            };

            xhr.onerror = function () {
                const card = document.getElementById('mediaUploadingCard');
                if (card) card.remove();
                if (progressContainer) progressContainer.style.display = 'none';
                if (skel) skel.style.display = 'none';
                if (mediaDropzoneInput) mediaDropzoneInput.value = '';
                showToast('Terjadi kesalahan koneksi saat mengunggah berkas gambar.', false);
                loadMediaList();
            };

            xhr.send(formData);
        }

        // ===== 6. TERAPKAN PERUBAHAN MODAL SLIDER HIGHLIGHT =====
        const btnApplySliderModal = document.getElementById('btnApplySliderModal');
        if (btnApplySliderModal) {
            btnApplySliderModal.addEventListener('click', function () {
                if (!selectedMediaPath) {
                    showToast('Silakan pilih salah satu gambar dari Pustaka Media terlebih dahulu!', false);
                    return;
                }

                // A. Mode Atur Ulang Gambar Slider
                if (modalSliderMode === 'reset_image') {
                    btnApplySliderModal.disabled = true;
                    const originalText = btnApplySliderModal.innerHTML;
                    btnApplySliderModal.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

                    fetch(`/editor/beranda/slider/${currentSliderId}/image`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            image_path: selectedMediaPath,
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;

                        if (data.success) {
                            const imgEl = document.getElementById(`img-slider-${currentSliderId}`);
                            if (imgEl) imgEl.src = data.image_url;
                            const card = document.getElementById(`card-slider-${currentSliderId}`);
                            if (card) {
                                card.dataset.image = data.image_path;
                                const btnReset = card.querySelector('.btn-reset-slider-image');
                                if (btnReset) btnReset.dataset.image = data.image_path;
                                const btnEdit = card.querySelector('.btn-open-edit-slider');
                                if (btnEdit) btnEdit.dataset.image = data.image_path;
                                const btnView = card.querySelector('.btn-view-img');
                                if (btnView) btnView.dataset.img = data.image_url;
                            }
                            document.getElementById('modalSliderHighlight').style.display = 'none';
                            showToast('Gambar konten slider highlight berhasil diatur ulang!');
                        } else {
                            showToast(data.message || 'Gagal mengatur ulang gambar slider.', false);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;
                        showToast('Terjadi kesalahan saat mengatur ulang gambar.', false);
                    });
                    return;
                }

                const hasVisit = checkTambahKunjungi.checked;
                const linkVal = inputLinkTujuan.value.trim();

                if (hasVisit && !linkVal) {
                    showToast('Silakan masukkan link tujuan (TikTok / IG / tautan lainnya) karena opsi "Tambahkan Tombol Kunjungi" aktif!', false);
                    inputLinkTujuan.focus();
                    return;
                }

                btnApplySliderModal.disabled = true;
                const originalText = btnApplySliderModal.innerHTML;
                btnApplySliderModal.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

                if (modalSliderMode === 'create') {
                    // Simpan Slider Baru
                    fetch('/editor/beranda/slider', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            image: selectedMediaPath,
                            has_visit_button: hasVisit,
                            link_url: linkVal,
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;

                        if (data.success && data.data) {
                            const item = data.data;
                            const badgeHtml = (item.has_visit_button && item.link_url) ? `
                                <div class="beranda-card-badge-visit" title="Tombol Kunjungi Aktif: ${item.link_url}">
                                    <i class="fa-solid fa-link"></i>
                                    <span>Kunjungi</span>
                                </div>
                            ` : '';

                            const newCardHtml = `
                                <div class="beranda-content-card" 
                                     id="card-slider-${item.id}" 
                                     data-card-id="slider-${item.id}" 
                                     data-slider-id="${item.id}"
                                     data-image="${item.image}"
                                     data-title="${item.title}"
                                     data-has-visit="${item.has_visit_button ? '1' : '0'}"
                                     data-link-url="${item.link_url || ''}">
                                    <div class="beranda-card-img-wrapper">
                                        <img src="${item.image_url}" alt="${item.title}" class="beranda-card-img" id="img-slider-${item.id}">
                                        ${badgeHtml}
                                        <div class="beranda-card-menu">
                                            <button type="button" class="beranda-menu-item btn-view-img" data-img="${item.image_url}" data-title="${item.title}">
                                                <i class="fa-solid fa-eye"></i>
                                                <span>Lihat</span>
                                            </button>
                                            <button type="button" class="beranda-menu-item btn-reset-slider-image" 
                                                    data-id="${item.id}" 
                                                    data-image="${item.image}" 
                                                    data-title="${item.title}" 
                                                    title="Atur Ulang Gambar dari Pustaka Media">
                                                <i class="fa-solid fa-arrows-rotate"></i>
                                                <span>Atur Ulang Gambar</span>
                                            </button>
                                            <button type="button" class="beranda-menu-item btn-open-edit-slider" 
                                                    data-id="${item.id}" 
                                                    data-image="${item.image}"
                                                    data-title="${item.title}"
                                                    data-has-visit="${item.has_visit_button ? '1' : '0'}"
                                                    data-link-url="${item.link_url || ''}">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                                <span>Edit Unggahan</span>
                                            </button>
                                            <button type="button" class="beranda-menu-item btn-danger-item btn-delete-slider" data-id="${item.id}" data-title="${item.title}">
                                                <i class="fa-solid fa-trash-can"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;

                            const addCard = document.getElementById('btnAddSlider');
                            addCard.insertAdjacentHTML('beforebegin', newCardHtml);

                            document.getElementById('modalSliderHighlight').style.display = 'none';
                            bindViewButtons();
                            bindEditSliderButtons();
                            bindDeleteSliderButtons();
                            bindResetSliderImageButtons();

                            showToast('Konten slider highlight baru berhasil ditambahkan!');
                        } else {
                            showToast(data.message || 'Gagal menambahkan slider.', false);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;
                        showToast('Terjadi kesalahan saat menambahkan konten slider.', false);
                    });

                } else if (modalSliderMode === 'edit') {
                    // Update Slider yang Ada
                    fetch(`/editor/beranda/slider/${currentSliderId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            image: selectedMediaPath,
                            has_visit_button: hasVisit,
                            link_url: linkVal,
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;

                        if (data.success && data.data) {
                            const item = data.data;
                            const card = document.getElementById(`card-slider-${currentSliderId}`);
                            if (card) {
                                card.dataset.image = item.image;
                                card.dataset.hasVisit = item.has_visit_button ? '1' : '0';
                                card.dataset.linkUrl = item.link_url || '';

                                const img = card.querySelector('.beranda-card-img');
                                if (img) img.src = item.image_url;

                                const viewBtn = card.querySelector('.btn-view-img');
                                if (viewBtn) viewBtn.dataset.img = item.image_url;

                                const editBtn = card.querySelector('.btn-open-edit-slider');
                                if (editBtn) {
                                    editBtn.dataset.image = item.image;
                                    editBtn.dataset.hasVisit = item.has_visit_button ? '1' : '0';
                                    editBtn.dataset.linkUrl = item.link_url || '';
                                }

                                // Update Badge Kunjungi
                                let badge = card.querySelector('.beranda-card-badge-visit');
                                if (item.has_visit_button && item.link_url) {
                                    if (!badge) {
                                        const wrapper = card.querySelector('.beranda-card-img-wrapper');
                                        const badgeEl = document.createElement('div');
                                        badgeEl.className = 'beranda-card-badge-visit';
                                        badgeEl.title = `Tombol Kunjungi Aktif: ${item.link_url}`;
                                        badgeEl.innerHTML = '<i class="fa-solid fa-link"></i><span>Kunjungi</span>';
                                        wrapper.appendChild(badgeEl);
                                    } else {
                                        badge.title = `Tombol Kunjungi Aktif: ${item.link_url}`;
                                    }
                                } else if (badge) {
                                    badge.remove();
                                }
                            }

                            document.getElementById('modalSliderHighlight').style.display = 'none';
                            showToast('Pengaturan unggahan slider berhasil diperbarui!');
                        } else {
                            showToast(data.message || 'Gagal memperbarui slider.', false);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;
                        showToast('Terjadi kesalahan saat menyimpan pembaruan slider.', false);
                    });
                }
            });
        }

        // ===== 7. ATUR ULANG GAMBAR SLIDER (PUSTAKA MEDIA) =====
        function bindResetSliderImageButtons() {
            document.querySelectorAll('.btn-reset-slider-image').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    if (card) card.classList.remove('show-menu');

                    modalSliderMode = 'reset_image';
                    currentSliderId = this.dataset.id;
                    const existingImg = this.dataset.image;

                    const secTambahan = document.getElementById('sectionSliderPengaturanTambahan');
                    if (secTambahan) secTambahan.style.display = 'none';

                    switchTab('pustaka');
                    document.getElementById('modalSliderHighlight').style.display = 'flex';
                    loadMediaList('semua', 'semua', 'semua', existingImg);
                };
            });
        }
        bindResetSliderImageButtons();

        // ===== 8. HAPUS SLIDER (DENGAN MODAL KONFIRMASI) =====
        function bindDeleteSliderButtons() {
            document.querySelectorAll('.btn-delete-slider').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    card?.classList.remove('show-menu');

                    deleteType = 'slider';
                    deleteTargetId = this.dataset.id;
                    const nameEl = document.getElementById('deleteCardName');
                    if (nameEl) nameEl.textContent = this.dataset.title || 'Konten Slider';
                    document.getElementById('modalDeleteCard').style.display = 'flex';
                };
            });
        }
        bindDeleteSliderButtons();

        // ===== 8. HAPUS SLIDER & KEGIATAN (DENGAN MODAL KONFIRMASI) =====
        function bindDeleteKegiatanButtons() {
            document.querySelectorAll('.btn-delete-kegiatan').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    card?.classList.remove('show-menu');

                    deleteType = 'kegiatan';
                    deleteTargetId = this.dataset.id || (this.dataset.cardId || '').replace('kegiatan-', '');
                    const nameEl = document.getElementById('deleteCardName');
                    if (nameEl) nameEl.textContent = this.dataset.title || 'Kegiatan';
                    document.getElementById('modalDeleteCard').style.display = 'flex';
                };
            });
        }
        bindDeleteKegiatanButtons();

        // Konfirmasi Hapus
        document.getElementById('btnConfirmDelete').addEventListener('click', function () {
            if (deleteType === 'slider' && deleteTargetId) {
                fetch(`/editor/beranda/slider/${deleteTargetId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById('modalDeleteCard').style.display = 'none';
                    if (data.success) {
                        const targetCard = document.getElementById(`card-slider-${deleteTargetId}`);
                        if (targetCard) targetCard.remove();
                        updateMainScrollpad();
                        showToast('Konten slider berhasil dihapus.');
                    } else {
                        showToast(data.message || 'Gagal menghapus konten slider.', false);
                    }
                    deleteTargetId = null;
                    deleteType = null;
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('modalDeleteCard').style.display = 'none';
                    showToast('Terjadi kesalahan saat menghapus slider.', false);
                });
            } else if (deleteType === 'kegiatan' && deleteTargetId) {
                fetch(`/editor/beranda/kegiatan/${deleteTargetId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById('modalDeleteCard').style.display = 'none';
                    if (data.success) {
                        const targetCard = document.getElementById(`card-kegiatan-${deleteTargetId}`) ||
                                           document.querySelector(`[data-card-id="kegiatan-${deleteTargetId}"]`);
                        if (targetCard) targetCard.remove();
                        updateMainScrollpad();
                        showToast('Item kegiatan berhasil dihapus.');
                    } else {
                        showToast(data.message || 'Gagal menghapus item kegiatan.', false);
                    }
                    deleteTargetId = null;
                    deleteType = null;
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('modalDeleteCard').style.display = 'none';
                    showToast('Terjadi kesalahan saat menghapus kegiatan.', false);
                });
            }
        });

        // ===== 9. KEGIATAN KAMI: ATUR ULANG GAMBAR (PUSTAKA MEDIA) =====
        function bindResetKegiatanImageButtons() {
            document.querySelectorAll('.btn-reset-kegiatan-image').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    if (card) card.classList.remove('show-menu');

                    modalKegiatanMode = 'reset_image';
                    currentKegiatanId = this.dataset.id;
                    const existingImg = this.dataset.image;

                    const secForm = document.getElementById('sectionKegiatanForm');
                    if (secForm) secForm.style.display = 'none';

                    if (tabBtnPustakaMediaKegiatan) tabBtnPustakaMediaKegiatan.click();
                    document.getElementById('modalKegiatanKami').style.display = 'flex';
                    loadMediaKegiatanList('semua', 'semua', 'semua', existingImg);
                };
            });
        }
        bindResetKegiatanImageButtons();

        function setupModalScrollpad(viewportId, trackId, thumbId, upBtnId, downBtnId) {
            const viewport = document.getElementById(viewportId);
            const track = document.getElementById(trackId);
            const thumb = document.getElementById(thumbId);
            const upBtn = document.getElementById(upBtnId);
            const downBtn = document.getElementById(downBtnId);

            if (!viewport || !track || !thumb) return () => {};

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

            return updateThumb;
        }

        const updateKegiatanScrollpad = setupModalScrollpad(
            'modalKegiatanScrollViewport',
            'modalKegiatanScrollpadTrack',
            'modalKegiatanScrollpadThumb',
            'modalKegiatanScrollUpBtn',
            'modalKegiatanScrollDownBtn'
        );

        function bindEditKegiatanButtons() {
            document.querySelectorAll('.btn-open-edit-kegiatan').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    card?.classList.remove('show-menu');

                    const id = this.dataset.id;
                    const title = card ? card.dataset.title : this.dataset.title;
                    const desc = card ? card.dataset.desc : this.dataset.desc;

                    document.getElementById('editKegiatanId').value = id;
                    document.getElementById('editKegiatanTitle').value = title || '';
                    document.getElementById('editKegiatanDesc').value = desc || '';

                    document.getElementById('modalEditKegiatan').style.display = 'flex';
                    const kegiatanViewport = document.getElementById('modalKegiatanScrollViewport');
                    if (kegiatanViewport) kegiatanViewport.scrollTop = 0;
                    setTimeout(() => {
                        if (updateKegiatanScrollpad) updateKegiatanScrollpad();
                    }, 50);
                };
            });
        }
        bindEditKegiatanButtons();

        const formEditKegiatan = document.getElementById('formEditKegiatan');
        if (formEditKegiatan) {
            formEditKegiatan.addEventListener('submit', function (e) {
                e.preventDefault();
                const id = document.getElementById('editKegiatanId').value;
                const title = document.getElementById('editKegiatanTitle').value.trim();
                const desc = document.getElementById('editKegiatanDesc').value.trim();
                const submitBtn = document.getElementById('btnSubmitEditKegiatan');

                if (!title || !desc) {
                    showToast('Judul dan deskripsi kegiatan tidak boleh kosong.', false);
                    return;
                }

                submitBtn.disabled = true;
                const originalBtnText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

                fetch(`/editor/beranda/kegiatan/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ title, description: desc }),
                })
                .then(res => res.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;

                    if (data.success) {
                        const card = document.getElementById(`card-kegiatan-${id}`);
                        if (card) {
                            card.dataset.title = title;
                            card.dataset.desc = desc;

                            const viewBtn = card.querySelector('.btn-view-img');
                            if (viewBtn) viewBtn.dataset.title = title;

                            const editBtn = card.querySelector('.btn-open-edit-kegiatan');
                            if (editBtn) {
                                editBtn.dataset.title = title;
                                editBtn.dataset.desc = desc;
                            }
                        }

                        document.getElementById('modalEditKegiatan').style.display = 'none';
                        showToast('Data kegiatan berhasil diperbarui!');
                    } else {
                        showToast(data.message || 'Gagal memperbarui data.', false);
                    }
                })
                .catch(err => {
                    console.error(err);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                    showToast('Terjadi kesalahan saat menyimpan data informasi kegiatan.', false);
                });
            });
        }

        // ===== 10. MODAL TAMBAH KEGIATAN KAMI: PUSTAKA MEDIA & UNGGAH GAMBAR =====
        function updateSidebarKegiatanPreview(imageUrl) {
            const img = document.getElementById('mediaKegiatanSidebarPreviewImg');
            const empty = document.getElementById('mediaKegiatanPreviewEmpty');
            const skel = document.getElementById('mediaKegiatanPreviewSkeleton');
            const secAksi = document.getElementById('sectionKegiatanAksiMedia');
            const secForm = document.getElementById('sectionKegiatanForm');
            const panel = document.getElementById('mediaKegiatanSidebarPanel');

            if (skel) skel.style.display = 'none';

            if (imageUrl) {
                if (img) {
                    img.src = imageUrl;
                    img.style.display = 'block';
                }
                if (empty) empty.style.display = 'none';
                if (secAksi) secAksi.style.display = 'block';
                if (secForm) secForm.style.display = (modalKegiatanMode === 'reset_image') ? 'none' : 'block';
                if (panel) {
                    panel.classList.add('has-selection');
                    panel.style.overflowY = 'auto';
                }
            } else {
                if (img) {
                    img.style.display = 'none';
                    img.src = '';
                }
                if (empty) empty.style.display = 'flex';
                if (secAksi) secAksi.style.display = 'none';
                if (secForm) secForm.style.display = 'none';
                if (panel) {
                    panel.classList.remove('has-selection');
                    panel.style.overflowY = 'hidden';
                    panel.scrollTop = 0;
                }
            }
        }

        function loadMediaKegiatanList(tanggal = 'semua', bulan = 'semua', tahun = 'semua', preSelectPath = null) {
            const grid = document.getElementById('mediaKegiatanGrid');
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

            const skel = document.getElementById('mediaKegiatanPreviewSkeleton');
            const empty = document.getElementById('mediaKegiatanPreviewEmpty');
            const img = document.getElementById('mediaKegiatanSidebarPreviewImg');
            const secAksi = document.getElementById('sectionKegiatanAksiMedia');
            const secForm = document.getElementById('sectionKegiatanForm');
            const panel = document.getElementById('mediaKegiatanSidebarPanel');

            if (skel) skel.style.display = 'flex';
            if (empty) empty.style.display = 'none';
            if (img) img.style.display = 'none';
            if (secAksi) secAksi.style.display = 'none';
            if (secForm) secForm.style.display = 'none';
            if (panel) {
                panel.classList.remove('has-selection');
                panel.style.overflowY = 'hidden';
                panel.scrollTop = 0;
            }

            selectedKegiatanMediaId = null;
            sinkronTombolHapusMediaKegiatan();

            const params = new URLSearchParams({ tanggal, bulan, tahun });
            fetch(`/editor/beranda/media-kegiatan?${params.toString()}`)
                .then(res => res.json())
                .then(res => {
                    if (skel) skel.style.display = 'none';
                    if (!res.success || !res.data || res.data.length === 0) {
                        grid.innerHTML = '<div class="p-4 small text-muted text-center" style="grid-column: 1 / -1;">Belum ada berkas media kegiatan. Silakan unggah gambar di tab Unggah Berkas.</div>';
                        updateSidebarKegiatanPreview(null);
                        return;
                    }

                    grid.innerHTML = '';
                    let activeItem = null;

                    res.data.forEach((item) => {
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
                        if (item.used_in_kegiatan) {
                            const formatted = item.used_in_kegiatan.replace('Sedang Digunakan ', 'Sedang Digunakan<br>');
                            usedBadgeHtml = `<div class="media-used-overlay">${formatted}</div>`;
                        }

                        thumb.innerHTML = `
                            <img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">
                            ${usedBadgeHtml}
                            <div class="media-selected-badge" style="display: ${isMatch ? 'flex' : 'none'};">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        `;

                        thumb.addEventListener('click', function () {
                            grid.querySelectorAll('.media-thumb-item').forEach(el => {
                                el.classList.remove('selected');
                                const b = el.querySelector('.media-selected-badge');
                                if (b) b.style.display = 'none';
                            });

                            this.classList.add('selected');
                            const b = this.querySelector('.media-selected-badge');
                            if (b) b.style.display = 'flex';

                            selectedKegiatanMediaPath = item.file_path;
                            selectedKegiatanMediaId = item.id;
                            sinkronTombolHapusMediaKegiatan();
                            updateSidebarKegiatanPreview(item.file_url);
                        });

                        grid.appendChild(thumb);
                    });

                    if (activeItem) {
                        selectedKegiatanMediaPath = activeItem.file_path;
                        selectedKegiatanMediaId = activeItem.id;
                        sinkronTombolHapusMediaKegiatan();
                        updateSidebarKegiatanPreview(activeItem.file_url);
                    } else {
                        selectedKegiatanMediaPath = null;
                        selectedKegiatanMediaId = null;
                        sinkronTombolHapusMediaKegiatan();
                        updateSidebarKegiatanPreview(null);
                    }
                })
                .catch(err => {
                    console.error(err);
                    if (skel) skel.style.display = 'none';
                    grid.innerHTML = '<div class="p-4 text-danger small">Gagal memuat pustaka media kegiatan.</div>';
                    updateSidebarKegiatanPreview(null);
                });
        }

        // Tab Switching Kegiatan Kami Modal
        const tabBtnPustakaMediaKegiatan = document.getElementById('tabBtnPustakaMediaKegiatan');
        const tabBtnUnggahGambarKegiatan = document.getElementById('tabBtnUnggahGambarKegiatan');
        const tabPustakaMediaKegiatan = document.getElementById('tabPustakaMediaKegiatan');
        const tabUnggahGambarKegiatan = document.getElementById('tabUnggahGambarKegiatan');

        if (tabBtnPustakaMediaKegiatan && tabBtnUnggahGambarKegiatan) {
            tabBtnPustakaMediaKegiatan.addEventListener('click', function () {
                tabBtnPustakaMediaKegiatan.classList.add('active');
                tabBtnUnggahGambarKegiatan.classList.remove('active');
                if (tabPustakaMediaKegiatan) tabPustakaMediaKegiatan.style.display = 'block';
                if (tabUnggahGambarKegiatan) tabUnggahGambarKegiatan.style.display = 'none';
            });

            tabBtnUnggahGambarKegiatan.addEventListener('click', function () {
                tabBtnUnggahGambarKegiatan.classList.add('active');
                tabBtnPustakaMediaKegiatan.classList.remove('active');
                if (tabUnggahGambarKegiatan) tabUnggahGambarKegiatan.style.display = 'block';
                if (tabPustakaMediaKegiatan) tabPustakaMediaKegiatan.style.display = 'none';
            });
        }

        // Filter Media Kegiatan
        const btnApplyFilterMediaKegiatan = document.getElementById('btnApplyFilterMediaKegiatan');
        if (btnApplyFilterMediaKegiatan) {
            btnApplyFilterMediaKegiatan.addEventListener('click', function () {
                const t = document.getElementById('filterMediaKegiatanTanggal')?.value || 'semua';
                const b = document.getElementById('filterMediaKegiatanBulan')?.value || 'semua';
                const y = document.getElementById('filterMediaKegiatanTahun')?.value || 'semua';
                loadMediaKegiatanList(t, b, y, selectedKegiatanMediaPath);
            });
        }

        // Upload Berkas Kegiatan Dropzone
        const kegiatanDropzone = document.getElementById('kegiatanDropzone');
        const mediaKegiatanDropzoneInput = document.getElementById('mediaKegiatanDropzoneInput');

        if (kegiatanDropzone && mediaKegiatanDropzoneInput) {
            kegiatanDropzone.addEventListener('click', function () {
                mediaKegiatanDropzoneInput.click();
            });

            kegiatanDropzone.addEventListener('dragover', function (e) {
                e.preventDefault();
                kegiatanDropzone.classList.add('drag-over');
            });

            kegiatanDropzone.addEventListener('dragleave', function (e) {
                e.preventDefault();
                kegiatanDropzone.classList.remove('drag-over');
            });

            kegiatanDropzone.addEventListener('drop', function (e) {
                e.preventDefault();
                kegiatanDropzone.classList.remove('drag-over');
                if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    handleKegiatanFilesUpload(e.dataTransfer.files);
                }
            });

            mediaKegiatanDropzoneInput.addEventListener('change', function () {
                if (this.files && this.files.length > 0) {
                    handleKegiatanFilesUpload(this.files);
                }
            });
        }

        function handleKegiatanFilesUpload(files) {
            if (files.length > 3) {
                showToast('Maksimal dapat mengunggah 3 berkas kegiatan sekaligus.', false);
                return;
            }

            for (let i = 0; i < files.length; i++) {
                if (files[i].size > 20 * 1024 * 1024) {
                    showToast(`Berkas "${files[i].name}" melebihi batas ukuran 20MB.`, false);
                    return;
                }
            }

            const formData = new FormData();
            for (let i = 0; i < files.length; i++) {
                formData.append('images[]', files[i]);
            }
            formData.append('_token', csrfToken);

            // Beralih ke tab pustaka agar progress upload terlihat langsung di dalam grid
            if (tabBtnPustakaMediaKegiatan) tabBtnPustakaMediaKegiatan.click();

            // Tampilkan Skeleton di sidebar preview selama proses unggah
            const skel = document.getElementById('mediaKegiatanPreviewSkeleton');
            const empty = document.getElementById('mediaKegiatanPreviewEmpty');
            const previewImg = document.getElementById('mediaKegiatanSidebarPreviewImg');
            const secAksi = document.getElementById('sectionKegiatanAksiMedia');
            const secForm = document.getElementById('sectionKegiatanForm');
            const panel = document.getElementById('mediaKegiatanSidebarPanel');
            if (skel) skel.style.display = 'flex';
            if (empty) empty.style.display = 'none';
            if (previewImg) previewImg.style.display = 'none';
            if (secAksi) secAksi.style.display = 'none';
            if (secForm) secForm.style.display = 'none';
            if (panel) {
                panel.classList.remove('has-selection');
                panel.style.overflowY = 'hidden';
                panel.scrollTop = 0;
            }

            // Buat box uploading dengan progress bar di awal mediaKegiatanGrid
            const grid = document.getElementById('mediaKegiatanGrid');
            const existingCard = document.getElementById('mediaKegiatanUploadingCard');
            if (existingCard) existingCard.remove();
            if (grid) {
                const loadingOrEmpty = grid.querySelector('.text-muted, #mediaKegiatanLoadingIndicator');
                if (loadingOrEmpty) loadingOrEmpty.remove();
            }

            const firstFile = files[0];
            const uploadTitle = files.length > 1
                ? `${files.length} berkas kegiatan diunggah...`
                : (firstFile ? firstFile.name : 'Mengunggah...');

            const uploadCard = document.createElement('div');
            uploadCard.id = 'mediaKegiatanUploadingCard';
            uploadCard.className = 'media-thumb-item media-thumb-uploading';
            uploadCard.innerHTML = `
                <i class="fa-solid fa-cloud-arrow-up fa-bounce media-thumb-upload-spinner"></i>
                <span class="media-thumb-upload-title" title="${uploadTitle}">${uploadTitle}</span>
                <div class="media-thumb-upload-progress">
                    <div class="media-thumb-upload-bar" id="thumbKegiatanUploadBar" style="width: 0%;"></div>
                </div>
                <span class="media-thumb-upload-percent" id="thumbKegiatanUploadPercent">0%</span>
            `;
            if (grid) grid.prepend(uploadCard);

            const progressContainer = document.getElementById('uploadKegiatanProgressContainer');
            const progressBar = document.getElementById('uploadKegiatanProgressBar');
            const progressText = document.getElementById('uploadKegiatanProgressText');

            if (progressContainer) progressContainer.style.display = 'block';
            if (progressBar) progressBar.style.width = '10%';
            if (progressText) progressText.innerText = 'Mengunggah berkas kegiatan... 10%';

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/editor/beranda/media-kegiatan/upload', true);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.upload.onprogress = function (e) {
                if (e.lengthComputable) {
                    const percent = Math.min(98, Math.round((e.loaded / e.total) * 100));
                    const thumbBar = document.getElementById('thumbKegiatanUploadBar');
                    const thumbTxt = document.getElementById('thumbKegiatanUploadPercent');
                    if (thumbBar) thumbBar.style.width = percent + '%';
                    if (thumbTxt) thumbTxt.textContent = percent + '%';
                    if (progressBar) progressBar.style.width = percent + '%';
                    if (progressText) progressText.innerText = `Mengunggah berkas kegiatan... ${percent}%`;
                }
            };

            xhr.onload = function () {
                const thumbBar = document.getElementById('thumbKegiatanUploadBar');
                const thumbTxt = document.getElementById('thumbKegiatanUploadPercent');
                if (thumbBar) thumbBar.style.width = '100%';
                if (thumbTxt) thumbTxt.textContent = '100%';
                if (progressBar) progressBar.style.width = '100%';

                let data = null;
                try {
                    data = JSON.parse(xhr.responseText);
                } catch (err) {}

                setTimeout(() => {
                    const card = document.getElementById('mediaKegiatanUploadingCard');
                    if (card) card.remove();
                    if (progressContainer) progressContainer.style.display = 'none';
                    if (progressBar) progressBar.style.width = '0%';
                    if (mediaKegiatanDropzoneInput) mediaKegiatanDropzoneInput.value = '';

                    if (data && data.success && data.data && data.data.length > 0) {
                        showToast('Berkas kegiatan berhasil diunggah!');
                        const lastUploadedPath = data.data[data.data.length - 1].file_path;
                        loadMediaKegiatanList('semua', 'semua', 'semua', lastUploadedPath);
                    } else {
                        if (skel) skel.style.display = 'none';
                        showToast((data && data.message) ? data.message : 'Gagal mengunggah berkas kegiatan.', false);
                        loadMediaKegiatanList();
                    }
                }, 400);
            };

            xhr.onerror = function () {
                const card = document.getElementById('mediaKegiatanUploadingCard');
                if (card) card.remove();
                if (progressContainer) progressContainer.style.display = 'none';
                if (skel) skel.style.display = 'none';
                if (mediaKegiatanDropzoneInput) mediaKegiatanDropzoneInput.value = '';
                showToast('Terjadi kesalahan koneksi saat mengunggah.', false);
                loadMediaKegiatanList();
            };

            xhr.send(formData);
        }

        // Tombol Tambah Kegiatan (+ Box Hijau)
        const btnAddKegiatan = document.getElementById('btnAddKegiatan');
        if (btnAddKegiatan) {
            btnAddKegiatan.addEventListener('click', function () {
                modalKegiatanMode = 'create';
                currentKegiatanId = null;
                const secForm = document.getElementById('sectionKegiatanForm');
                if (secForm) secForm.style.display = 'block';

                const titleInput = document.getElementById('inputTambahKegiatanTitle');
                const descInput = document.getElementById('inputTambahKegiatanDesc');
                if (titleInput) titleInput.value = '';
                if (descInput) descInput.value = '';

                selectedKegiatanMediaPath = null;
                selectedKegiatanMediaId = null;
                updateSidebarKegiatanPreview(null);
                sinkronTombolHapusMediaKegiatan();

                if (tabBtnPustakaMediaKegiatan) tabBtnPustakaMediaKegiatan.click();

                document.getElementById('modalKegiatanKami').style.display = 'flex';
                loadMediaKegiatanList();
            });
        }

        // Terapkan Tambah / Atur Ulang Gambar Kegiatan
        const btnApplyKegiatanModal = document.getElementById('btnApplyKegiatanModal');
        if (btnApplyKegiatanModal) {
            btnApplyKegiatanModal.addEventListener('click', function () {
                if (!selectedKegiatanMediaPath) {
                    showToast('Silakan pilih salah satu gambar kegiatan dari pustaka media terlebih dahulu.', false);
                    return;
                }

                if (modalKegiatanMode === 'reset_image') {
                    btnApplyKegiatanModal.disabled = true;
                    const originalText = btnApplyKegiatanModal.innerHTML;
                    btnApplyKegiatanModal.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

                    fetch(`/editor/beranda/kegiatan/${currentKegiatanId}/image`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            image_path: selectedKegiatanMediaPath,
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnApplyKegiatanModal.disabled = false;
                        btnApplyKegiatanModal.innerHTML = originalText;

                        if (data.success) {
                            const imgEl = document.getElementById(`img-kegiatan-${currentKegiatanId}`);
                            if (imgEl) imgEl.src = data.image_url;
                            const card = document.getElementById(`card-kegiatan-${currentKegiatanId}`);
                            if (card) {
                                card.dataset.image = data.image_path;
                                const btnReset = card.querySelector('.btn-reset-kegiatan-image');
                                if (btnReset) btnReset.dataset.image = data.image_path;
                                const btnView = card.querySelector('.btn-view-img');
                                if (btnView) btnView.dataset.img = data.image_url;
                            }
                            document.getElementById('modalKegiatanKami').style.display = 'none';
                            showToast('Gambar kegiatan kami berhasil diatur ulang!');
                        } else {
                            showToast(data.message || 'Gagal mengatur ulang gambar kegiatan.', false);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        btnApplyKegiatanModal.disabled = false;
                        btnApplyKegiatanModal.innerHTML = originalText;
                        showToast('Terjadi kesalahan saat mengatur ulang gambar kegiatan.', false);
                    });
                    return;
                }

                const title = document.getElementById('inputTambahKegiatanTitle')?.value.trim();
                const desc = document.getElementById('inputTambahKegiatanDesc')?.value.trim();

                if (!title || !desc) {
                    showToast('Judul dan deskripsi kegiatan tidak boleh kosong.', false);
                    return;
                }

                btnApplyKegiatanModal.disabled = true;
                const originalText = btnApplyKegiatanModal.innerHTML;
                btnApplyKegiatanModal.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menambahkan...';

                fetch('/editor/beranda/kegiatan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        image: selectedKegiatanMediaPath,
                        title: title,
                        description: desc,
                    }),
                })
                .then(res => res.json())
                .then(data => {
                    btnApplyKegiatanModal.disabled = false;
                    btnApplyKegiatanModal.innerHTML = originalText;

                    if (data.success && data.data) {
                        const item = data.data;
                        const newCard = document.createElement('div');
                        newCard.className = 'beranda-content-card';
                        newCard.id = `card-kegiatan-${item.id}`;
                        newCard.dataset.cardId = `kegiatan-${item.id}`;
                        newCard.dataset.kegiatanId = item.id;
                        newCard.dataset.title = item.title;
                        newCard.dataset.desc = item.description;

                        newCard.innerHTML = `
                            <div class="beranda-card-img-wrapper">
                                <img src="${item.image_url}" alt="${item.title}" class="beranda-card-img" id="img-kegiatan-${item.id}">
                                <div class="beranda-card-menu">
                                    <button type="button" class="beranda-menu-item btn-view-img" data-img="${item.image_url}" data-title="${item.title}">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Lihat</span>
                                    </button>
                                    <button type="button" class="beranda-menu-item btn-reset-kegiatan-image" 
                                            data-id="${item.id}" 
                                            data-image="${item.image}" 
                                            data-title="${item.title}" 
                                            title="Atur Ulang Gambar dari Pustaka Media">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                        <span>Atur Ulang Gambar</span>
                                    </button>
                                    <button type="button" class="beranda-menu-item btn-open-edit-kegiatan" data-id="${item.id}" data-title="${item.title}" data-desc="${item.description}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        <span>Edit Unggahan</span>
                                    </button>
                                    <button type="button" class="beranda-menu-item btn-danger-item btn-delete-kegiatan" data-card-id="kegiatan-${item.id}" data-id="${item.id}" data-title="${item.title}">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </div>
                        `;

                        const grid = document.getElementById('kegiatanGrid');
                        const addCard = document.getElementById('btnAddKegiatan');
                        if (grid && addCard) {
                            grid.insertBefore(newCard, addCard);
                        }

                        document.getElementById('modalKegiatanKami').style.display = 'none';

                        bindViewButtons();
                        bindDeleteKegiatanButtons();
                        bindEditKegiatanButtons();
                        bindResetKegiatanImageButtons();
                        updateMainScrollpad();

                        showToast('Gambar kegiatan kami baru berhasil ditambahkan!');
                    } else {
                        showToast(data.message || 'Gagal menambahkan kegiatan.', false);
                    }
                })
                .catch(err => {
                    console.error(err);
                    btnApplyKegiatanModal.disabled = false;
                    btnApplyKegiatanModal.innerHTML = originalText;
                    showToast('Terjadi kesalahan saat menambahkan kegiatan baru.', false);
                });
            });
        }

        // ===== 11. TUTUP SEMUA MODAL =====
        document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const modalId = this.dataset.modalClose;
                const modalEl = document.getElementById(modalId);
                if (modalEl) modalEl.style.display = 'none';
            });
        });

        document.querySelectorAll('.beranda-modal-backdrop').forEach(function (backdrop) {
            backdrop.addEventListener('click', function (e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });

        // ===== 12. PENGATURAN NEWS SECTION BUILDER (DRAG & DROP) =====
        function initNewsSectionBuilder() {
            const form = document.getElementById('newsSectionBuilderForm');
            if (!form) return;

            const boxTampilkan = document.getElementById('newsDropBoxTampilkan');
            const boxPool = document.getElementById('newsDropBoxPool');
            const inputCategories = document.getElementById('newsSectionCategoriesInput');
            const jumlahTampilkan = document.getElementById('newsTampilkanJumlah');
            const jumlahPool = document.getElementById('newsPoolJumlah');
            const boxes = [boxTampilkan, boxPool].filter(Boolean);

            let draggedItem = null;

            function updateCounts() {
                if (jumlahTampilkan && boxTampilkan) {
                    jumlahTampilkan.textContent = boxTampilkan.querySelectorAll('.news-item').length;
                }
                if (jumlahPool && boxPool) {
                    jumlahPool.textContent = boxPool.querySelectorAll('.news-item').length;
                }
            }

            function getInsertPosition(box, x, y) {
                const items = Array.from(box.querySelectorAll('.news-item:not(.is-dragging)'));
                let closest = null;
                let closestDistance = Infinity;
                let before = true;

                items.forEach(item => {
                    const rect = item.getBoundingClientRect();
                    const centerX = rect.left + rect.width / 2;
                    const centerY = rect.top + rect.height / 2;
                    const dist = Math.hypot(centerX - x, centerY - y);
                    if (dist < closestDistance) {
                        closestDistance = dist;
                        closest = item;
                        before = x < centerX;
                    }
                });

                return { closest, before };
            }

            function attachPillEvents(pill) {
                pill.addEventListener('dragstart', function (e) {
                    draggedItem = pill.closest('.news-item');
                    if (draggedItem) {
                        draggedItem.classList.add('is-dragging');
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', draggedItem.dataset.id);
                    }
                });

                pill.addEventListener('dragend', function (e) {
                    const src = e.target.closest('.news-item') || draggedItem;
                    if (src) src.classList.remove('is-dragging');
                    draggedItem = null;
                    boxes.forEach(b => b.classList.remove('is-target'));
                    updateCounts();
                    updateAllNewsScrollpads();
                    if (typeof updateMainScrollpad === 'function') updateMainScrollpad();
                });
            }

            form.querySelectorAll('.menu-pill').forEach(attachPillEvents);

            boxes.forEach(box => {
                box.addEventListener('dragover', function (e) {
                    if (!draggedItem) return;
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                    box.classList.add('is-target');
                });

                box.addEventListener('dragleave', function (e) {
                    box.classList.remove('is-target');
                });

                box.addEventListener('drop', function (e) {
                    if (!draggedItem) return;
                    e.preventDefault();
                    box.classList.remove('is-target');

                    const { closest, before } = getInsertPosition(box, e.clientX, e.clientY);
                    if (closest) {
                        box.insertBefore(draggedItem, before ? closest : closest.nextSibling);
                    } else {
                        box.appendChild(draggedItem);
                    }

                    draggedItem.classList.remove('is-dragging');
                    draggedItem = null;
                    updateCounts();
                    updateAllNewsScrollpads();
                    if (typeof updateMainScrollpad === 'function') updateMainScrollpad();
                });
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const ids = Array.from(boxTampilkan.querySelectorAll('.news-item')).map(item => item.dataset.id);
                if (inputCategories) {
                    inputCategories.value = JSON.stringify(ids);
                }

                const submitBtn = document.getElementById('btnSimpanNewsSection');
                const origText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ categories: ids })
                })
                .then(res => res.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origText;
                    if (data.success) {
                        showToast(data.message || 'Pengaturan tampilan berita berhasil disimpan.');
                    } else {
                        showToast(data.message || 'Gagal menyimpan pengaturan berita.', false);
                    }
                })
                .catch(err => {
                    console.error(err);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origText;
                    form.submit();
                });
            });

            // Scrollpad di dalam card builder news section
            const newsScrollpadUpdaters = [];

            function updateAllNewsScrollpads() {
                newsScrollpadUpdaters.forEach(fn => fn());
            }

            form.querySelectorAll('.menu-builder-scrollpad').forEach(function (scrollpad) {
                const wrapper = scrollpad.closest('.admin-table-layout-wrapper');
                const viewport = wrapper && wrapper.querySelector('.admin-table-scroll-viewport');
                const track = scrollpad.querySelector('.scrollpad-track');
                const thumb = scrollpad.querySelector('.scrollpad-thumb');

                if (!viewport || !track || !thumb) return;

                function updateThumb() {
                    const scrollHeight = viewport.scrollHeight;
                    const clientHeight = viewport.clientHeight;
                    const trackHeight = track.clientHeight;

                    if (trackHeight <= 0) return;

                    // Jika konten sudah pas/tidak bisa discroll lagi atau selisih kecil (mentok)
                    if (scrollHeight <= clientHeight + 35) {
                        thumb.style.height = (trackHeight - 4) + 'px';
                        thumb.style.top = '2px';
                        return;
                    }

                    const thumbHeight = Math.min(trackHeight - 4, Math.max(30, Math.floor((clientHeight / scrollHeight) * trackHeight)));
                    const maxThumbTop = Math.max(0, trackHeight - thumbHeight - 2);

                    let thumbTop;
                    // Jika scroll sudah di ujung bawah (mentok bawah)
                    if (Math.ceil(viewport.scrollTop + clientHeight) >= scrollHeight - 4) {
                        thumbTop = maxThumbTop;
                    } else if (viewport.scrollTop <= 2) {
                        thumbTop = 2;
                    } else {
                        const ratio = viewport.scrollTop / (scrollHeight - clientHeight);
                        thumbTop = Math.min(maxThumbTop, Math.max(2, ratio * maxThumbTop));
                    }

                    thumb.style.height = thumbHeight + 'px';
                    thumb.style.top = thumbTop + 'px';
                }

                viewport.addEventListener('scroll', updateThumb);
                window.addEventListener('resize', updateThumb);
                window.addEventListener('load', updateThumb);

                // Wheel pada viewport
                viewport.addEventListener('wheel', function (e) {
                    const canScrollUp = viewport.scrollTop > 0;
                    const canScrollDown = viewport.scrollTop < (viewport.scrollHeight - viewport.clientHeight - 2);
                    if ((e.deltaY < 0 && canScrollUp) || (e.deltaY > 0 && canScrollDown)) {
                        e.stopPropagation();
                    }
                }, { passive: true });

                // Tombol panah atas & bawah
                const atas = scrollpad.querySelector('.scrollpad-arrow-up');
                const bawah = scrollpad.querySelector('.scrollpad-arrow-down');
                if (atas) atas.addEventListener('click', (e) => {
                    e.preventDefault();
                    viewport.scrollBy({ top: -60, behavior: 'smooth' });
                });
                if (bawah) bawah.addEventListener('click', (e) => {
                    e.preventDefault();
                    viewport.scrollBy({ top: 60, behavior: 'smooth' });
                });

                // Klik track
                track.addEventListener('click', function (e) {
                    if (e.target === thumb || !track.clientHeight) return;
                    const trackRect = track.getBoundingClientRect();
                    const clickY = e.clientY - trackRect.top;
                    const ratio = clickY / track.clientHeight;
                    viewport.scrollTop = ratio * (viewport.scrollHeight - viewport.clientHeight);
                });

                // Drag thumb
                let isDraggingThumb = false;
                let startY = 0;
                let startScrollTop = 0;

                thumb.addEventListener('mousedown', function (e) {
                    isDraggingThumb = true;
                    startY = e.clientY;
                    startScrollTop = viewport.scrollTop;
                    document.body.style.userSelect = 'none';
                    e.preventDefault();
                });

                window.addEventListener('mousemove', function (e) {
                    if (!isDraggingThumb) return;
                    const deltaY = e.clientY - startY;
                    const scrollableTrack = track.clientHeight - thumb.clientHeight;
                    if (scrollableTrack <= 0) return;
                    const ratio = deltaY / scrollableTrack;
                    viewport.scrollTop = startScrollTop + ratio * (viewport.scrollHeight - viewport.clientHeight);
                });

                window.addEventListener('mouseup', function () {
                    if (isDraggingThumb) {
                        isDraggingThumb = false;
                        document.body.style.userSelect = '';
                    }
                });

                newsScrollpadUpdaters.push(updateThumb);
                setTimeout(updateThumb, 50);
                setTimeout(updateThumb, 200);
                setTimeout(updateThumb, 500);
            });

            updateCounts();
            updateAllNewsScrollpads();
        }

        initNewsSectionBuilder();
    });
</script>
@endsection
