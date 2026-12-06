@extends('layouts.editor')

@section('title', 'Pengaturan Beranda - Editor BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">
    <div class="admin-theme-settings-wrapper">

        {{-- Toast Notifikasi Sukses --}}
        <div id="berandaToast" style="position: fixed; bottom: 28px; right: 28px; z-index: 99999; display: none; background: #059669; color: #ffffff; padding: 12px 22px; border-radius: 8px; box-shadow: 0 6px 20px rgba(0,0,0,0.25); font-weight: 600; font-size: 14px; align-items: center; gap: 10px; transition: opacity 0.3s ease;">
            <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
            <span id="berandaToastMsg">Perubahan berhasil disimpan!</span>
        </div>

        {{-- SECTION 1: KONTEN SLIDER HIGHLIGHT --}}
        <div class="beranda-section-block">
            <div class="beranda-section-header">
                <h1 class="beranda-section-title">Konten Slider Highlight</h1>
                <button type="button" class="beranda-preview-btn" id="btnPreviewSlider" title="Lihat Pratinjau Slider Beranda">Preview</button>
            </div>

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
                                <label class="beranda-menu-item" title="Ganti Gambar">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                    <span>Atur Ulang Gambar</span>
                                    <input type="file" accept="image/*" class="beranda-file-input slider-file-input" data-target="img-slider-{{ $slider->id }}" data-slider-id="{{ $slider->id }}">
                                </label>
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

        {{-- SECTION 2: KEGIATAN KAMI DASHBOARD --}}
        <div class="beranda-section-block">
            <div class="beranda-section-header">
                <h1 class="beranda-section-title">Kegiatan Kami Dashboard</h1>
                <button type="button" class="beranda-preview-btn" id="btnPreviewKegiatan" title="Lihat Pratinjau Kegiatan Kami">Preview</button>
            </div>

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
                                <label class="beranda-menu-item" title="Ganti Gambar">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                    <span>Atur Ulang Gambar</span>
                                    <input type="file" accept="image/*" class="beranda-file-input kegiatan-file-input" data-target="img-kegiatan-{{ $kegiatan->id }}" data-kegiatan-id="{{ $kegiatan->id }}">
                                </label>
                                <button type="button" class="beranda-menu-item btn-open-edit-kegiatan" data-id="{{ $kegiatan->id }}" data-title="{{ $kegiatan->title }}" data-desc="{{ $kegiatan->description }}">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                    <span>Edit Unggahan</span>
                                </button>
                                <button type="button" class="beranda-menu-item btn-danger-item btn-delete-kegiatan" data-card-id="kegiatan-{{ $kegiatan->id }}" data-title="{{ $kegiatan->title }}">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

{{-- MODAL GAMBAR SLIDER HIGHLIGHT (SESUAI MOCKUP PUSTAKA MEDIA & UNGGAH GAMBAR) --}}
<div id="modalSliderHighlight" class="beranda-modal-backdrop" style="display: none;">
    <div class="slider-modal-container">
        <!-- Header Modal -->
        <div class="slider-modal-header">
            <h2 class="slider-modal-title">Gambar Slider Highlight</h2>
            <button type="button" class="slider-modal-close" data-modal-close="modalSliderHighlight" aria-label="Tutup">&times;</button>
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
                        <button type="button" class="media-filter-btn" id="btnApplyFilterMedia">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau & Pengaturan Tambahan -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid -->
                    <div class="media-gallery-scroll" id="mediaGalleryContainer">
                        <div class="media-gallery-grid" id="mediaGrid">
                            <!-- Dimuat dinamis lewat loadMediaList() -->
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
                            <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" disabled>
                                <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Gambar</span>
                            </button>
                        </div>

                        <!-- Pengaturan Tambahan -->
                        <div class="media-sidebar-section">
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
                    <p class="slider-dropzone-footer-note">Ukuran Maksimal Unggahan Berkas: 5mb</p>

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
        <div class="slider-modal-footer">
            <button type="button" class="slider-btn-apply" id="btnApplySliderModal">
                <span>Terapkan Perubahan</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL EDIT DATA INFORMASI KEGIATAN --}}
<div id="modalEditKegiatan" class="beranda-modal-backdrop" style="display: none;">
    <div class="beranda-modal-box-edit">
        <div class="beranda-modal-header-edit">
            <h3 class="beranda-modal-title-edit">Edit Data Informasi Kegiatan</h3>
            <button type="button" class="beranda-modal-close-edit" data-modal-close="modalEditKegiatan" aria-label="Tutup">&times;</button>
        </div>
        <form id="formEditKegiatan">
            @csrf
            <input type="hidden" id="editKegiatanId">
            <div class="beranda-modal-body-edit">
                <div class="beranda-form-group">
                    <label for="editKegiatanTitle" class="beranda-form-label">Judul Kegiatan</label>
                    <input type="text" id="editKegiatanTitle" class="beranda-form-input" required placeholder="Masukkan judul kegiatan">
                </div>
                <div class="beranda-form-group">
                    <label for="editKegiatanDesc" class="beranda-form-label">Deskripsi Kegiatan</label>
                    <textarea id="editKegiatanDesc" class="beranda-form-textarea" rows="6" required placeholder="Masukkan deskripsi kegiatan"></textarea>
                </div>
            </div>
            <div class="beranda-modal-footer-edit">
                <button type="submit" class="beranda-btn-terapkan" id="btnSubmitEditKegiatan">
                    <span>Terapkan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL LIGHTBOX / LIHAT GAMBAR --}}
<div id="modalViewImage" class="beranda-modal-backdrop" style="display: none;">
    <div class="beranda-modal-box">
        <div class="beranda-modal-header">
            <h3 class="beranda-modal-title" id="viewModalTitle">Pratinjau Gambar</h3>
            <button type="button" class="beranda-modal-close" data-modal-close="modalViewImage">&times;</button>
        </div>
        <div class="beranda-modal-body">
            <img src="" alt="" id="viewModalImg" class="beranda-modal-img">
        </div>
        <div class="beranda-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalViewImage">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div id="modalDeleteCard" class="beranda-modal-backdrop" style="display: none;">
    <div class="beranda-modal-box" style="max-width: 440px;">
        <div class="beranda-modal-header border-0 pb-0">
            <h3 class="beranda-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Konten
            </h3>
            <button type="button" class="beranda-modal-close" data-modal-close="modalDeleteCard">&times;</button>
        </div>
        <div class="beranda-modal-body bg-transparent py-3" style="color: var(--adm-heading-color, #111827);">
            <p class="mb-1">Apakah Anda yakin ingin menghapus konten ini?</p>
            <p class="fw-bold mb-0" id="deleteCardName">-</p>
        </div>
        <div class="beranda-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalDeleteCard">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnConfirmDelete">Ya, Hapus</button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA --}}
<div id="modalKonfirmasiHapusPustaka" class="beranda-modal-backdrop" style="display: none;">
    <div class="beranda-modal-box" style="max-width: 440px;">
        <div class="beranda-modal-header border-0 pb-0">
            <h3 class="beranda-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Gambar
            </h3>
            <button type="button" class="beranda-modal-close" data-modal-close="modalKonfirmasiHapusPustaka">&times;</button>
        </div>
        <div class="beranda-modal-body bg-transparent py-3" style="color: var(--adm-heading-color, #111827);">
            <p class="mb-1">Apakah Anda yakin ingin menghapus gambar berikut dari Pustaka Media?</p>
            <p class="fw-bold mb-0" id="hapusPustakaNamaBerkas">-</p>
            <p class="small mt-2 mb-0 text-muted">
                Hanya datanya yang dilepas dari Pustaka Media; berkas aslinya tetap ada di folder proyek.
            </p>
        </div>
        <div class="beranda-modal-footer">
            <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalKonfirmasiHapusPustaka">Tidak</button>
            <button type="button" class="admin-modal-btn btn-primary-red" id="btnYaHapusPustaka">Ya, Hapus Gambar</button>
        </div>
    </div>
</div>

{{--  MODAL PREVIEW BERANDA  --}}
<div id="modalPreviewBeranda" class="beranda-modal-backdrop" style="display: none;">
    <div class="beranda-modal-box" style="max-width: 900px;">
        <div class="beranda-modal-header">
            <h3 class="beranda-modal-title" id="previewModalTitle">Pratinjau Tampilan Beranda Publik</h3>
            <button type="button" class="beranda-modal-close" data-modal-close="modalPreviewBeranda">&times;</button>
        </div>
        <div class="beranda-modal-body p-0" style="background-color: #f8fafc; max-height: 75vh; overflow-y: auto;">
            <div style="width: 100%; padding: 20px;">
                <p class="text-muted small mb-3">
                    <i class="fa-solid fa-circle-info me-1 text-primary"></i> Ini adalah simulasi tampilan yang akan dilihat oleh pengunjung pada halaman Beranda utama.
                </p>
                <div id="previewSimulationContainer" style="border-radius: 8px; overflow: hidden; box-shadow: 0 4px 14px rgba(0,0,0,0.12);">
                    <img id="previewSimulationImg" src="{{ asset('storage/slider/bawaan/content-1-slideshow.avif') }}" alt="Preview" style="width: 100%; height: auto; display: block;">
                </div>
            </div>
        </div>
        <div class="beranda-modal-footer">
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

        // Toast Notifikasi
        function showToast(message, isSuccess = true) {
            const toast = document.getElementById('berandaToast');
            const msg = document.getElementById('berandaToastMsg');
            if (toast && msg) {
                msg.textContent = message;
                toast.style.background = isSuccess ? '#059669' : '#dc2626';
                toast.style.display = 'inline-flex';
                toast.style.opacity = '1';
                setTimeout(() => {
                    toast.style.opacity = '0';
                    setTimeout(() => { toast.style.display = 'none'; }, 300);
                }, 3200);
            }
        }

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
                    document.getElementById('viewModalImg').src = imgSrc;
                    document.getElementById('viewModalTitle').textContent = imgTitle;
                    document.getElementById('modalViewImage').style.display = 'flex';
                };
            });
        }
        bindViewButtons();

        // ===== 2. PUSTAKA MEDIA: LOAD & FILTER AJAX =====
        function loadMediaList(tanggal = 'semua', bulan = 'semua', tahun = 'semua', preSelectPath = null) {
            const grid = document.getElementById('mediaGrid');
            if (!grid) return;

            selectedMediaId = null;
            sinkronTombolHapusMedia();

            grid.innerHTML = '<div class="p-4 small text-muted"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat berkas media...</div>';

            const params = new URLSearchParams({ tanggal, bulan, tahun });
            fetch(`/editor/beranda/media?${params.toString()}`)
                .then(res => res.json())
                .then(res => {
                    if (!res.success || !res.data || res.data.length === 0) {
                        grid.innerHTML = '<div class="p-4 small text-muted text-center" style="grid-column: 1 / -1;">Belum ada berkas media. Silakan unggah gambar di tab Unggah Gambar.</div>';
                        updateSidebarPreview(null);
                        return;
                    }

                    grid.innerHTML = '';
                    let firstItem = null;

                    res.data.forEach((item, index) => {
                        const isMatch = (preSelectPath && (item.file_path === preSelectPath || item.file_url === preSelectPath)) || 
                                        (!preSelectPath && index === 0);
                        if (isMatch && !firstItem) {
                            firstItem = item;
                        }

                        const thumb = document.createElement('div');
                        thumb.className = `media-thumb-item ${isMatch ? 'selected' : ''}`;
                        thumb.dataset.path = item.file_path;
                        thumb.dataset.url = item.file_url;
                        thumb.dataset.name = item.file_name;

                        let usedBadgeHtml = '';
                        if (item.used_in_slider) {
                            usedBadgeHtml = `<div class="media-used-overlay">${item.used_in_slider}</div>`;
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
                            selectedMediaId = item.id;
                            sinkronTombolHapusMedia();
                            updateSidebarPreview(item.file_url);
                        });

                        grid.appendChild(thumb);
                    });

                    if (firstItem) {
                        selectedMediaPath = firstItem.file_path;
                        selectedMediaId = firstItem.id;
                        sinkronTombolHapusMedia();
                        updateSidebarPreview(firstItem.file_url);
                    }
                })
                .catch(err => {
                    console.error(err);
                    grid.innerHTML = '<div class="p-4 text-danger small">Gagal memuat pustaka media.</div>';
                });
        }

        function updateSidebarPreview(imageUrl) {
            const img = document.getElementById('mediaSidebarPreviewImg');
            const empty = document.getElementById('mediaPreviewEmpty');
            if (imageUrl) {
                img.src = imageUrl;
                img.style.display = 'block';
                empty.style.display = 'none';
            } else {
                img.style.display = 'none';
                empty.style.display = 'flex';
            }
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
         * storage sengaja tidak ikut dihapus supaya slider/kegiatan yang masih
         * memakainya tidak rusak.
         */
        function eksekusiHapusMediaPustaka() {
            document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'none';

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
        }

        const btnHapusMediaPustaka = document.getElementById('btnHapusMediaPustaka');
        if (btnHapusMediaPustaka) {
            btnHapusMediaPustaka.addEventListener('click', hapusMediaPustaka);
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
                alert('Anda hanya dapat mengunggah maksimal 3 berkas sekaligus.');
                return;
            }

            const formData = new FormData();
            for (let i = 0; i < filesList.length; i++) {
                formData.append('files[]', filesList[i]);
            }
            formData.append('_token', csrfToken);

            const progressContainer = document.getElementById('uploadProgressContainer');
            const progressBar = document.getElementById('uploadProgressBar');
            const progressText = document.getElementById('uploadProgressText');

            progressContainer.style.display = 'block';
            progressBar.style.width = '40%';
            progressText.textContent = `Mengunggah ${filesList.length} berkas gambar...`;

            fetch('/editor/beranda/media/upload', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData,
            })
            .then(res => res.json())
            .then(data => {
                progressBar.style.width = '100%';
                setTimeout(() => {
                    progressContainer.style.display = 'none';
                    progressBar.style.width = '0%';
                }, 600);

                if (data.success && data.data && data.data.length > 0) {
                    showToast(data.message || 'Berkas berhasil diunggah!');
                    const newestPath = data.data[0].file_path;
                    switchTab('pustaka');
                    loadMediaList('semua', 'semua', 'semua', newestPath);
                } else {
                    alert(data.message || 'Gagal mengunggah berkas.');
                }
            })
            .catch(err => {
                console.error(err);
                progressContainer.style.display = 'none';
                alert('Terjadi kesalahan saat mengunggah berkas gambar.');
            });
        }

        // ===== 6. TERAPKAN PERUBAHAN MODAL SLIDER HIGHLIGHT =====
        const btnApplySliderModal = document.getElementById('btnApplySliderModal');
        if (btnApplySliderModal) {
            btnApplySliderModal.addEventListener('click', function () {
                if (!selectedMediaPath) {
                    alert('Silakan pilih salah satu gambar dari Pustaka Media terlebih dahulu!');
                    return;
                }

                const hasVisit = checkTambahKunjungi.checked;
                const linkVal = inputLinkTujuan.value.trim();

                if (hasVisit && !linkVal) {
                    alert('Silakan masukkan link tujuan (TikTok / IG / tautan lainnya) karena opsi "Tambahkan Tombol Kunjungi" aktif!');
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
                                            <label class="beranda-menu-item" title="Ganti Gambar">
                                                <i class="fa-solid fa-arrows-rotate"></i>
                                                <span>Atur Ulang Gambar</span>
                                                <input type="file" accept="image/*" class="beranda-file-input slider-file-input" data-target="img-slider-${item.id}" data-slider-id="${item.id}">
                                            </label>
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
                            bindSliderImageInputs();

                            showToast('Konten slider highlight baru berhasil ditambahkan!');
                        } else {
                            alert(data.message || 'Gagal menambahkan slider.');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;
                        alert('Terjadi kesalahan saat menambahkan konten slider.');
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
                            alert(data.message || 'Gagal memperbarui slider.');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        btnApplySliderModal.disabled = false;
                        btnApplySliderModal.innerHTML = originalText;
                        alert('Terjadi kesalahan saat menyimpan pembaruan slider.');
                    });
                }
            });
        }

        // ===== 7. ATUR ULANG GAMBAR SLIDER (DIRECT FILE INPUT) =====
        function bindSliderImageInputs() {
            document.querySelectorAll('.slider-file-input').forEach(function (input) {
                input.onchange = function () {
                    const file = this.files[0];
                    if (!file) return;

                    const sliderId = this.dataset.sliderId;
                    const targetId = this.dataset.target;
                    const card = this.closest('.beranda-content-card');

                    const formData = new FormData();
                    formData.append('image', file);
                    formData.append('_token', csrfToken);

                    fetch(`/editor/beranda/slider/${sliderId}/image`, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: formData,
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const imgEl = document.getElementById(targetId);
                            if (imgEl) imgEl.src = data.image_url;
                            if (card) {
                                card.classList.remove('show-menu');
                                const viewBtn = card.querySelector('.btn-view-img');
                                if (viewBtn) viewBtn.dataset.img = data.image_url;
                            }
                            showToast('Gambar slider berhasil diperbarui!');
                        } else {
                            alert(data.message || 'Gagal mengganti gambar slider.');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Terjadi kesalahan saat mengganti gambar slider.');
                    });
                };
            });
        }
        bindSliderImageInputs();

        // ===== 8. HAPUS SLIDER (DENGAN MODAL KONFIRMASI) =====
        function bindDeleteSliderButtons() {
            document.querySelectorAll('.btn-delete-slider').forEach(function (btn) {
                btn.onclick = function (e) {
                    e.stopPropagation();
                    const card = this.closest('.beranda-content-card');
                    card?.classList.remove('show-menu');

                    deleteType = 'slider';
                    deleteTargetId = this.dataset.id;
                    document.getElementById('deleteCardName').textContent = this.dataset.title || 'Konten Slider';
                    document.getElementById('modalDeleteCard').style.display = 'flex';
                };
            });
        }
        bindDeleteSliderButtons();

        // Hapus Kegiatan
        document.querySelectorAll('.btn-delete-kegiatan').forEach(function (btn) {
            btn.onclick = function (e) {
                e.stopPropagation();
                const card = this.closest('.beranda-content-card');
                card?.classList.remove('show-menu');

                deleteType = 'kegiatan';
                deleteTargetId = this.dataset.cardId;
                document.getElementById('deleteCardName').textContent = this.dataset.title || 'Kegiatan';
                document.getElementById('modalDeleteCard').style.display = 'flex';
            };
        });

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
                        showToast('Konten slider berhasil dihapus.');
                    } else {
                        alert(data.message || 'Gagal menghapus konten slider.');
                    }
                    deleteTargetId = null;
                    deleteType = null;
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('modalDeleteCard').style.display = 'none';
                    alert('Terjadi kesalahan saat menghapus slider.');
                });
            } else if (deleteType === 'kegiatan' && deleteTargetId) {
                const targetCard = document.querySelector(`[data-card-id="${deleteTargetId}"]`);
                if (targetCard) targetCard.remove();
                document.getElementById('modalDeleteCard').style.display = 'none';
                deleteTargetId = null;
                deleteType = null;
                showToast('Item kegiatan berhasil dihapus.');
            }
        });

        // ===== 9. KEGIATAN KAMI: EDIT & GAMBAR =====
        document.querySelectorAll('.kegiatan-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;

                const kegiatanId = this.dataset.kegiatanId;
                const targetId = this.dataset.target;
                const card = this.closest('.beranda-content-card');

                const formData = new FormData();
                formData.append('image', file);
                formData.append('_token', csrfToken);

                fetch(`/editor/beranda/kegiatan/${kegiatanId}/image`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData,
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const imgEl = document.getElementById(targetId);
                        if (imgEl) imgEl.src = data.image_url;
                        if (card) {
                            card.classList.remove('show-menu');
                            const viewBtn = card.querySelector('.btn-view-img');
                            if (viewBtn) viewBtn.dataset.img = data.image_url;
                        }
                        showToast('Gambar kegiatan berhasil diperbarui!');
                    } else {
                        alert(data.message || 'Gagal mengunggah gambar.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi kesalahan saat mengunggah gambar.');
                });
            });
        });

        document.querySelectorAll('.btn-open-edit-kegiatan').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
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
            });
        });

        const formEditKegiatan = document.getElementById('formEditKegiatan');
        if (formEditKegiatan) {
            formEditKegiatan.addEventListener('submit', function (e) {
                e.preventDefault();
                const id = document.getElementById('editKegiatanId').value;
                const title = document.getElementById('editKegiatanTitle').value.trim();
                const desc = document.getElementById('editKegiatanDesc').value.trim();
                const submitBtn = document.getElementById('btnSubmitEditKegiatan');

                if (!title || !desc) {
                    alert('Judul dan deskripsi kegiatan tidak boleh kosong.');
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
                        alert(data.message || 'Gagal memperbarui data.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                    alert('Terjadi kesalahan saat menyimpan data informasi kegiatan.');
                });
            });
        }

        // ===== 10. PREVIEW TOMBOL =====
        const btnPreviewSlider = document.getElementById('btnPreviewSlider');
        if (btnPreviewSlider) {
            btnPreviewSlider.addEventListener('click', function () {
                const firstImg = document.querySelector('#sliderGrid .beranda-card-img');
                if (firstImg) {
                    document.getElementById('previewSimulationImg').src = firstImg.src;
                }
                document.getElementById('previewModalTitle').textContent = 'Pratinjau Slider Highlight Beranda';
                document.getElementById('modalPreviewBeranda').style.display = 'flex';
            });
        }

        const btnPreviewKegiatan = document.getElementById('btnPreviewKegiatan');
        if (btnPreviewKegiatan) {
            btnPreviewKegiatan.addEventListener('click', function () {
                const firstImg = document.querySelector('#kegiatanGrid .beranda-card-img');
                if (firstImg) {
                    document.getElementById('previewSimulationImg').src = firstImg.src;
                }
                document.getElementById('previewModalTitle').textContent = 'Pratinjau Kegiatan Kami Beranda';
                document.getElementById('modalPreviewBeranda').style.display = 'flex';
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
    });
</script>
@endsection
