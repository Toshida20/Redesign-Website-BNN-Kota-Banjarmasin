@extends('layouts.author')

@section('title', (isset($report) && $report) ? 'Sunting Postingan PPID - Dashboard Author' : 'Tambah Postingan PPID - Dashboard Author')

@section('content')
@php
    $modeSunting = isset($report) && $report;
    $labelStatus = ['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip'][$report->status ?? 'draft'] ?? 'Draf';
    $statusPrimer = ($report && $report->status === 'archived') ? 'archived' : 'published';
    $labelTombolPrimer = ($report && $report->status === 'published') ? 'Perbarui' : 'Terbitkan';
@endphp
<div class="author-create-wrapper">
    <div class="author-create-scroll-viewport" id="authorCreateScrollViewport">
    <form action="{{ $modeSunting ? route('author.ppid.update', $report->id) : route('author.ppid.store') }}" method="POST" id="formPostinganPpid">
        @csrf
        @if($modeSunting)
            @method('PUT')
        @endif

        <div class="author-create-layout">
            <!-- Kolom Kiri: Form Utama Konten PPID -->
            <div class="author-create-main">
                <div class="author-create-title-row">
                    @if($modeSunting)
                        <a href="{{ route('author.ppid.index') }}" class="admin-back-circle-btn" title="Kembali ke Semua Postingan PPID">
                            <i class="fa-solid fa-circle-arrow-left"></i>
                        </a>
                    @endif
                    <h1 class="author-create-page-title">{{ $modeSunting ? 'Edit Postingan PPID' : 'Tambah Postingan PPID' }}</h1>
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

                <!-- Tanpa kolom judul: heading pertama di dalam editor menjadi nama
                     postingan ini di tabel "Semua Postingan". -->
                <!-- Action Toolbar di atas Editor. Wadah publik /ppid hanya berisi daftar
                     tautan berkas, jadi satu-satunya alat di sini adalah berkas itu sendiri. -->
                <div class="author-editor-toolbar-top">
                    <button type="button" class="btn-editor-addon" onclick="openMediaForEditor()">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Tambahkan File</span>
                    </button>
                </div>

                <!-- Rich Text Editor TinyMCE Wrapper -->
                <div class="author-editor-wrapper">
                    <textarea name="content" id="article-editor">{{ old('content', $report->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- Kolom Kanan: Sidebar Widgets -->
            <div class="author-create-sidebar">
                <!-- WIDGET 1: Kategori (menu sidebar /ppid tempat postingan ini tampil) -->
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
                            $kategoriTerpilih = (string) old('ppid_category_id', $report->ppid_category_id ?? '');
                        @endphp
                        <p class="author-galeri-hint">
                            Postingan hanya tampil di satu menu sidebar halaman PPID, sesuai kategori yang dipilih ini.
                        </p>
                        <div class="author-widget-checklist">
                            @foreach($categories as $cat)
                                <label class="author-checkbox-item" for="create-cat-{{ $cat->id }}">
                                    <input
                                        type="radio"
                                        name="ppid_category_id"
                                        value="{{ $cat->id }}"
                                        id="create-cat-{{ $cat->id }}"
                                        class="author-checkbox-input"
                                        @checked($kategoriTerpilih === (string) $cat->id)
                                    >
                                    <span class="author-checkbox-box author-radio-box">
                                        <span class="author-radio-dot"></span>
                                    </span>
                                    <span class="author-checkbox-text">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- WIDGET 2: Publish (sama persis dengan widget Terbitkan LHKPN) -->
                <div class="author-widget-card" id="widgetTerbitkan">
                    <div class="author-widget-header" onclick="toggleWidget('widgetTerbitkan', event)">
                        <span class="author-widget-title">Publish</span>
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

<dialog id="authorPreview" class="author-preview" aria-label="Pratinjau Postingan PPID"></dialog>

<!-- =========================================================================
     MODAL PUSTAKA BERKAS PPID (dokumen yang disisipkan ke isi postingan)
     ========================================================================= -->
<div id="modalPustakaBerkas" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                <span><i class="fa-solid fa-file-lines me-2 text-primary"></i> <span id="mediaModalTitle">Pustaka Berkas PPID</span></span>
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
            <!-- TAB 1: PUSTAKA BERKAS -->
            <div class="slider-tab-pane active" id="tabPustakaMedia">
                <!-- Filter Bar: Saring Media -->
                <div class="media-filter-bar">
                    <span class="media-filter-label">Saring Berkas</span>
                    <div class="media-filter-controls">
                        <div class="media-select-wrap">
                            <select id="filterMediaTipe" class="media-select">
                                <option value="semua">Semua Jenis Berkas</option>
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
                                <i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka berkas...
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Pratinjau Dokumen & Pengaturan Tambahan -->
                    <div class="media-sidebar-panel">
                        <!-- Pratinjau Dokumen -->
                        <div class="media-sidebar-section">
                            <h4 class="media-sidebar-heading" id="mediaSidebarPreviewHeading">Pratinjau Berkas</h4>
                            <div class="media-preview-box">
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

                        <!-- Aksi berkas terpilih: Buka, Unduh, lalu Hapus; menumpuk dengan spasi seragam. -->
                        <div class="media-sidebar-section">
                            <div class="media-sidebar-actions">
                                <button type="button" class="media-sidebar-delete-link media-sidebar-open-link" id="btnBukaMediaPustaka" onclick="bukaMediaPustaka()" disabled>
                                    <i class="fa-solid fa-eye"></i><span>Buka</span>
                                </button>
                                <button type="button" class="media-sidebar-delete-link media-sidebar-download-link" id="btnUnduhMediaPustaka" onclick="unduhMediaPustaka()" disabled>
                                    <i class="fa-solid fa-download"></i><span>Unduh Berkas</span>
                                </button>
                                <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka" onclick="hapusMediaPustaka()" disabled>
                                    <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Dokumen</span>
                                </button>
                            </div>
                        </div>

                        <!-- Pengaturan hasil sisip: teks tautan dan ikon berkas.
                             Kolom nama hanya tampil setelah "Gunakan Teks Tautan
                             Kustom" dipilih, jadi ia menempel di bawah radionya. -->
                        <div class="media-sidebar-section">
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
                                           placeholder="Contoh: Lihat, Unduh, atau nama bebas lainnya">
                                </div>

                                <label class="media-radio-row" for="namaLinkAsli">
                                    <input type="radio" name="pengaturanNamaLink" id="namaLinkAsli" class="media-radio-input" value="asli" checked>
                                    <span class="media-radio-label">Gunakan Nama File Asli</span>
                                </label>
                            </div>

                            <h4 class="media-sidebar-heading media-setting-group-heading">Pengaturan Icon</h4>
                            <label class="media-radio-row" for="ikonGunakan">
                                <input type="radio" name="pengaturanIkon" id="ikonGunakan" class="media-radio-input" value="ya" checked>
                                <span class="media-radio-label">Gunakan Icon</span>
                            </label>
                            <label class="media-radio-row" for="ikonTanpa">
                                <input type="radio" name="pengaturanIkon" id="ikonTanpa" class="media-radio-input" value="tidak">
                                <span class="media-radio-label">Jangan Gunakan Icon</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: UNGGAH BERKAS -->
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
                Terapkan Perubahan
            </button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS DARI PUSTAKA BERKAS -->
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
                Apakah Anda yakin ingin menghapus dokumen berikut dari Pustaka Berkas?
            </p>
            <p class="fw-bold text-dark fs-6 mb-0" id="hapusPustakaNamaBerkas">-</p>
            <p class="text-muted small mt-2 mb-0">
                Data akan dilepas dari pustaka berkas PPID.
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
    let targetTableCell = null; // Menyimpan referensi element <td> atau <th> saat author menyisipkan berkas ke cell tabel
    let currentActiveCell = null; // Melacak cell tabel aktif secara real-time
    let selectedMediaPath = null;
    let selectedMediaId = null;
    let selectedMediaItemData = null;
    let selectedMediaUrl = null;
    let selectedMediaTitle = null;
    let tautanDiedit = null; // <a> berkas yang sedang disunting lewat menu klik kanan
    let keadaanTautanDiedit = null; // nama + ikon tautan sekarang, dipasang lagi setelah berkasnya terpilih

    // Perilaku khusus wadah PPID: sel tabel aktif dilacak supaya "Tambahkan File"
    // menyisip tautan PDF ke sel yang sedang dipilih, bukan ke kursor.
    function penyetelanEditorEkstra(editor) {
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

        // Tautan berkas PPID diperlakukan sebagai satu kesatuan: kursor di ujung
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
            const mundur = event.key === 'Backspace' || event.keyCode === 8;
            const maju = event.key === 'Delete' || event.keyCode === 46;
            if ((!mundur && !maju) || event.ctrlKey || event.metaKey || event.altKey) return;

            const tautan = tautanBerkasDiUjung(mundur);
            if (!tautan) return;

            // preventDefault saja tidak cukup: handler Backspace internal TinyMCE
            // tetap melihat event yang sama lalu menggabungkan blok yang baru saja
            // ditinggalkan kursor, jadi satu tekanan tombol menghapus dua hal.
            event.preventDefault();
            event.stopImmediatePropagation();
            editor.undoManager.transact(function () {
                buangTautanBerkas(tautan);
            });
            editor.nodeChanged();
        });

        /**
         * Buang satu tautan berkas beserta ikonnya. Pemanggil yang membuka level
         * undo, jadi fungsi ini bisa dipakai berulang dalam satu transact.
         */
        function buangTautanBerkas(tautan) {
            const induk = tautan.parentNode;
            if (!induk) return;
            const posisi = Array.prototype.indexOf.call(induk.childNodes, tautan);
            tautan.remove();

            // Yang dibuang hanya tautannya. Daftar dan butirnya dibiarkan apa adanya,
            // termasuk <li> yang jadi kosong: penulis masih berada di baris itu dan
            // titik bulletnya tetap tampil, siap diisi teks atau berkas lain.
            editor.selection.setCursorLocation(induk, Math.min(posisi, induk.childNodes.length));
        }

        // Menu klik kanan: berkas PPID menawarkan Lihat / Edit Hyperlink / Hapus,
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

        // update() dipanggil sebelum menunya ditempel ke DOM, jadi kelas penanda
        // baru bisa dipasang pada tick berikutnya. CSS memakainya untuk mematikan
        // latar sorot seluruh item dan menandai "Hapus" agar merahnya permanen -
        // penandaan lewat DOM karena item menu tidak bisa diberi kelas dari config.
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

        // Ikon bawaan TinyMCE untuk "Hapus" (remove) adalah tempat sampah berisi dengan
        // garis tebal, jadi tampak menindih teks 13px di sampingnya. Versi garis tipis
        // ini pakai stroke 1.5 dan tiap path diberi fill="none" supaya CSS tidak
        // mengubahnya menjadi bentuk padat saat mewarnai item.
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

        editor.ui.registry.addMenuItem('ppidHapus', {
            text: 'Hapus',
            icon: 'ppidSampah',
            onAction: function () {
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
                tautanMenu = tautanBerkasTerdekat(target) || tautanBerkasTerdekat(editor.selection.getStart(true));
                tandaiMenuKlikKanan();

                if (tautanMenu) return 'ppidLihat ppidSuntingTautan ppidHapus';
                return editor.selection.isCollapsed() ? '' : 'ppidHapus';
            }
        });
    }

    @include('author.partials.editor-tinymce', [
        'gayaKontenEkstra' => file_get_contents(resource_path('css/ppid/dokumen-editor.css')),
        'opsiEditorEkstra' => [
            // Berkas PPID disisip sebagai <a> berisi <i> + teks; filter HTML editor
            // dibiarkan selebar wadah LHKPN supaya struktur daftar dokumen tidak dirombak.
            'extended_valid_elements' => 'div[*],span[*],i[*],button[*],img[*],p[*],a[*],table[*],tr[*],td[*],th[*],tbody[*],thead[*]',
            'valid_children' => '+div[div|span|i|button|img|p],+button[span|i|#text],+span[i|span|#text]',
            // Ikon PDF pada tautan berkas hanya mau tampil jika CSS Font Awesome ikut ke iframe.
            'content_css' => ['https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css'],
            // Menu klik kanan diambil alih bagian PPID saja: daftar bawaan (link,
            // image, table, ...) tidak dipakai lagi di form ini.
            'contextmenu' => 'ppidberkas',
        ],
    ])

    /**
     * Buka Modal Pustaka Berkas PPID untuk "Tambahkan File" (PDF / DOCX)
     */
    function openMediaForEditor() {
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
                ? 'Pustaka Berkas PPID - Sisipkan ke Cell Tabel'
                : 'Pustaka Berkas PPID';
        }

        const btnApply = document.getElementById('btnApplyMedia');
        if (btnApply) {
            btnApply.innerText = targetTableCell ? 'Sisipkan ke Cell' : 'Sisipkan ke Postingan';
        }

        const filterTipe = document.getElementById('filterMediaTipe');
        if (filterTipe) filterTipe.value = 'semua';
        aturTabUnggah();
        bukaModalMedia();
    }

    /**
     * Buka modal pustaka. `keadaanTautan` diisi saat author memilih "Edit
     * Hyperlink": tautan lama diperbarui di tempat, bukan disisip baru, dan
     * pengaturannya dikembalikan seperti kondisi tautan itu sekarang.
     */
    function bukaModalMedia(preSelectPath = null, keadaanTautan = null) {
        tautanDiedit = keadaanTautan ? keadaanTautan.tautan : null;
        keadaanTautanDiedit = keadaanTautan;

        selectedMediaPath = null;
        selectedMediaUrl = null;
        selectedMediaTitle = null;
        selectedMediaId = null;
        selectedMediaItemData = null;

        document.getElementById('modalPustakaBerkas').style.display = 'flex';
        switchMediaTab('pustaka');
        resetSidebarPreview();
        loadMediaList(null, null, null, preSelectPath);

        if (keadaanTautan) {
            const modalTitle = document.getElementById('mediaModalTitle');
            const btnApply = document.getElementById('btnApplyMedia');
            if (modalTitle) modalTitle.innerText = 'Pustaka Berkas PPID - Sunting Tautan Berkas';
            if (btnApply) btnApply.innerText = 'Simpan Perubahan';
        }
    }

    /**
     * href tautan boleh absolute (http://host:8000/storage/...) sedangkan rak
     * menyimpan "storage/...", jadi keduanya disamakan sebelum dicocokkan.
     */
    function jalurAkar(nilai) {
        const akar = typeof srcAkar === 'function' ? srcAkar(nilai) : String(nilai || '');
        return akar.replace(/^\/+/, '').toLowerCase();
    }

    /**
     * Ambil kondisi tautan berkas sekarang (nama + ikon + berkasnya) lalu buka
     * modal pustaka dengan berkas itu sudah terpilih.
     */
    function suntingTautanBerkas(tautan) {
        const editor = tinymce.activeEditor;
        if (!editor) return;

        const href = editor.dom.getAttrib(tautan, 'href');
        const keadaan = {
            tautan: tautan,
            href: href,
            nama: (tautan.textContent || '').replace(/\u00a0/g, ' ').trim(),
            pakaiIkon: !!tautan.querySelector('i')
        };

        aturTabUnggah();
        bukaModalMedia(href, keadaan);
    }

    /**
     * Nama tautan sama dengan nama berkas → "Gunakan Nama File Asli"; beda →
     * "Gunakan Teks Tautan Kustom" terisi nama itu. Tautan tanpa <i> berarti
     * dulu dipilih "Jangan Gunakan Icon".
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

        aturBlokPengaturan(true);
        perbaruiLabelTombolSisip();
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
     * Rak berkas PPID hanya menampung dokumen, jadi tab "Unggah Berkas" dikunci ke
     * format dokumen; gambar tidak punya tempat di wadah /ppid.
     */
    function aturTabUnggah() {
        const fileInput = document.getElementById('authorFileInput');
        const mainText = document.getElementById('mediaDropzoneMainText');
        const footnote = document.getElementById('mediaUploadFootnote');

        if (fileInput) fileInput.setAttribute('accept', '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        if (mainText) mainText.innerText = 'Klik atau tarik dokumen (PDF, Word DOCX, XLSX, PPTX, CSV, TXT) ke area ini untuk diunggah.';
        if (footnote) footnote.innerText = 'Format yang diterima: PDF, DOCX, DOC, XLSX, PPTX, CSV, TXT - dokumen saja, bukan gambar (Maksimal 20 MB per berkas).';
    }

    function closeMediaModal() {
        document.getElementById('modalPustakaBerkas').style.display = 'none';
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
     * Radio "Gunakan Icon" sedang aktif? Selama belum ada radio tercentang
     * (misinya "Gunakan Icon") ikon tetap dipakai.
     */
    function pakaiIconTerkini() {
        const dipilih = document.querySelector('input[name="pengaturanIkon"]:checked');
        return !dipilih || dipilih.value === 'ya';
    }

    /**
     * Teks tautan berkas: nama bikinan author bila "Gunakan Teks Tautan Kustom"
     * terpilih dan kolomnya terisi, selain itu nama asli berkas (fallback).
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
     * Kelompok "Pengaturan Tautan" (judul + radio + kolom nama) hanya dipakai
     * bila ada dokumen terpilih; "Pengaturan Icon" selalu tampil.
     */
    function aturBlokPengaturan(tampilkan) {
        const radios = document.getElementById('sectionNamaLink');
        const wrapper = document.getElementById('wrapperAltText');
        if (!radios || !wrapper) return;

        radios.style.display = tampilkan ? 'block' : 'none';
        wrapper.style.display = tampilkan && namaLinkDipakaiSendiri() ? 'flex' : 'none';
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

        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        const previewEmpty = document.getElementById('mediaPreviewEmpty');
        const altInput = document.getElementById('mediaAltText');
        const btnHapus = document.getElementById('btnHapusMediaPustaka');

        if (previewDoc) previewDoc.style.display = 'none';
        if (previewEmpty) previewEmpty.style.display = 'flex';
        if (altInput) altInput.value = '';
        if (btnHapus) btnHapus.disabled = true;
        const btnBuka = document.getElementById('btnBukaMediaPustaka');
        const btnUnduh = document.getElementById('btnUnduhMediaPustaka');
        if (btnBuka) btnBuka.disabled = true;
        if (btnUnduh) btnUnduh.disabled = true;

        const heading = document.getElementById('mediaSidebarPreviewHeading');
        if (heading) heading.innerText = 'Pratinjau Berkas';
        aturBlokPengaturan(false);
    }

    function selectMediaItem(item, element) {
        document.querySelectorAll('.media-thumb-item').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');

        selectedMediaItemData = item;
        selectedMediaPath = item.file_path;
        selectedMediaUrl = item.file_url;
        selectedMediaTitle = item.file_name;
        selectedMediaId = item.id;

        const previewDoc = document.getElementById('mediaSidebarPreviewDoc');
        const previewEmpty = document.getElementById('mediaPreviewEmpty');
        const btnHapus = document.getElementById('btnHapusMediaPustaka');
        const heading = document.getElementById('mediaSidebarPreviewHeading');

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
            if (docTitle) docTitle.innerText = item.file_name || 'Dokumen PPID';
            if (docMeta) docMeta.innerText = `${(item.file_extension || '').toUpperCase()} Dokumen • ${item.file_size_formatted || ''}`;
        }

        if (heading) heading.innerText = 'Pratinjau Dokumen';
        if (btnHapus) btnHapus.disabled = false;
        const btnBukaSel = document.getElementById('btnBukaMediaPustaka');
        const btnUnduhSel = document.getElementById('btnUnduhMediaPustaka');
        if (btnBukaSel) btnBukaSel.disabled = false;
        if (btnUnduhSel) btnUnduhSel.disabled = false;

        // Kolom nama tautan sengaja dimulai kosong supaya author benar-benar
        // menulis sendiri nama link yang tampil di postingan.
        aturBlokPengaturan(true);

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

    /**
     * Ikon berkas di depan nama tautan, meniru <i> milik .ppid-doc-link pada
     * daftar dokumen halaman publik /ppid.
     */
    function ikonBerkasPpid(isPdf, isDoc) {
        if (isPdf) return '<i class="fa-regular fa-file-pdf"></i>';
        if (isDoc) return '<i class="fa-regular fa-file-word"></i>';
        return '<i class="fa-regular fa-file-lines"></i>';
    }

    /**
     * Satu baris tautan dokumen PPID: ikon di kiri, nama di kanannya.
     * Nama TIDAK dibungkus <span>: TinyMCE 6.8.3 menandai tautan yang anak
     * terdalamnya sebuah span sebagai blok palsu (data-mce-block), dan Enter di
     * belakang tautan itu gagal karena tidak ada simpul teks untuk dibelah.
     */
    function tautanBerkasPpid(namaTautan, ikon) {
        return `<a href="${selectedMediaUrl}" target="_blank" rel="noopener noreferrer" class="ppid-doc-link">${ikon}${namaTautan}</a>`;
    }

    function applySelectedMedia() {
        if (!selectedMediaPath) {
            alert('Silakan pilih salah satu berkas terlebih dahulu.');
            return;
        }

        const isPdf = selectedMediaItemData ? selectedMediaItemData.is_pdf : /\.pdf$/i.test(selectedMediaPath);
        const isDoc = selectedMediaItemData ? selectedMediaItemData.is_doc : /\.(doc|docx|xls|xlsx|ppt|pptx|csv|txt)$/i.test(selectedMediaPath);
        const ikon = pakaiIconTerkini() ? ikonBerkasPpid(isPdf, isDoc) : '';
        const editor = tinymce.activeEditor;
        if (!editor) return;

        // SKENARIO 0: tautan dibuka lewat "Edit Hyperlink". Berkasnya tidak
        // disisip lagi; href, ikon, dan nama tautan lamanya yang diperbarui di
        // tempat supaya posisi dan konteks kalimat penulis tidak berpindah.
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

        // SKENARIO 1: Author menargetkan cell tabel terpilih. Sel terlalu sempit untuk
        // nama berkas penuh, jadi nama aslinya dipotong kecuali author bikin sendiri.
        if (targetTableCell && editor.dom.isChildOf(targetTableCell, editor.getBody())) {
            editor.undoManager.transact(function () {
                targetTableCell.removeAttribute('data-mce-selected');
                targetTableCell.removeAttribute('data-mce-first-selected');
                targetTableCell.removeAttribute('data-mce-last-selected');

                const namaTautan = teksAman(namaLinkTerkini(pangkasNamaTautan(selectedMediaTitle)));
                targetTableCell.innerHTML = tautanBerkasPpid(namaTautan, ikon);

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

        const namaTautan = teksAman(namaLinkTerkini(selectedMediaTitle || 'Dokumen'));

        // Tautan disisipkan apa adanya di posisi kursor, tanpa pembungkus apa pun.
        // Dulu dibungkus <ul class="ppid-doc-list"><li> sehingga langsung muncul
        // bullet yang tidak diminta, sulit dihapus, dan Enter malah menambah ruang
        // di atas berkas.
        editor.insertContent(tautanBerkasPpid(namaTautan, ikon));
        editor.save();
        closeMediaModal();
    }

    function bukaMediaPustaka() {
        if (!selectedMediaUrl) return;
        window.open(selectedMediaUrl, '_blank', 'noopener');
    }

    function unduhMediaPustaka() {
        if (!selectedMediaUrl) return;
        const nama = selectedMediaTitle || selectedMediaUrl.split('/').pop() || 'berkas-ppid';
        const tautan = document.createElement('a');
        tautan.href = selectedMediaUrl;
        tautan.download = nama;
        document.body.appendChild(tautan);
        tautan.click();
        tautan.remove();
    }

    function hapusMediaPustaka() {
        if (!selectedMediaId) return;
        document.getElementById('hapusPustakaNamaBerkas').innerText = selectedMediaTitle || 'Berkas terpilih';
        document.getElementById('modalKonfirmasiHapusPustaka').style.display = 'flex';
    }

    function eksekusiHapusMediaPustaka() {
        if (!selectedMediaId) return;
        const idDihapus = selectedMediaId;

        fetch(`/author/ppid-media/${idDihapus}`, {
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

        grid.innerHTML = '<div class="text-muted p-4 small" id="mediaLoadingIndicator"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat pustaka berkas PPID...</div>';

        const filterTipe = document.getElementById('filterMediaTipe');
        const filterTanggal = document.getElementById('filterMediaTanggal');
        const filterBulan = document.getElementById('filterMediaBulan');
        const filterTahun = document.getElementById('filterMediaTahun');

        const params = new URLSearchParams();
        if (filterTipe && filterTipe.value !== 'semua') params.set('tipe', filterTipe.value);
        if (filterTanggal && filterTanggal.value !== 'semua') params.set('tanggal', filterTanggal.value);
        if (filterBulan && filterBulan.value !== 'semua') params.set('bulan', filterBulan.value);
        if (filterTahun && filterTahun.value !== 'semua') params.set('tahun', filterTahun.value);

        fetch(`/author/ppid-media?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                const data = Array.isArray(res) ? res : (res && res.data ? res.data : []);
                grid.innerHTML = '';

                if (data.length === 0) {
                    grid.innerHTML = '<div class="text-muted p-4 small text-center w-100">'
                        + 'Belum ada berkas dokumen PPID. Silakan unggah dokumen (PDF, DOCX, atau XLSX) di tab Unggah Berkas.'
                        + '</div>';
                    if (keadaanTautanDiedit) batalSuntingTautan();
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
                            <div class="media-thumb-box" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: #f8fafc; color: #64748b; padding: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-file-lines" style="font-size: 34px;"></i>
                                <span style="font-size: 10px; font-weight: 700; margin-top: 4px; padding: 1px 5px; background: #e2e8f0; border-radius: 3px; letter-spacing: 0.5px;">${(item.file_extension || 'FILE').toUpperCase()}</span>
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

                    if (targetPreSelectPath && jalurAkar(item.file_path) === jalurAkar(targetPreSelectPath)) {
                        autoSelectTarget = { item, thumb };
                    }
                });

                if (autoSelectTarget) {
                    selectMediaItem(autoSelectTarget.item, autoSelectTarget.thumb);
                    if (keadaanTautanDiedit) {
                        terapkanKeadaanTautan(autoSelectTarget.item, keadaanTautanDiedit);
                        keadaanTautanDiedit = null;
                    }
                } else if (keadaanTautanDiedit) {
                    batalSuntingTautan();
                }
            })
            .catch(err => {
                console.error(err);
                grid.innerHTML = '<div class="text-danger p-4 small text-center w-100">Gagal memuat pustaka berkas PPID.</div>';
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

        fetch('{{ route('author.ppid.media.upload') }}', {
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
     * Pratinjau Postingan PPID
     */
    const pratinjauDialog = document.getElementById('authorPreview');
    const tombolPratinjau = document.getElementById('btnPreviewArticle');
    let permintaanPratinjau = null;

    async function previewArticle(tambahRiwayat = true) {
        if (pratinjauDialog.open || permintaanPratinjau) return;

        const form = document.getElementById('formPostinganPpid');
        if (!form) return;

        if (tinymce.activeEditor) {
            tinymce.activeEditor.save();
        }

        const data = new FormData(form);
        // Endpoint pratinjau hanya menerima POST; ikut terbawanya _method=PUT dari form
        // sunting membuat permintaan dianggap PUT sehingga berbalas 404.
        data.delete('_method');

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
            const response = await fetch('{{ route('author.ppid.preview') }}', {
                method: 'POST',
                body: data,
                signal: permintaan.signal,
                headers: { 'Accept': 'text/html' }
            });
            if (!response.ok || response.redirected) throw new Error('Pratinjau tidak tersedia');
            const html = await response.text();
            if (permintaan.signal.aborted) return;

            const frame = document.createElement('iframe');
            frame.title = 'Tampilan publik PPID';
            frame.className = 'author-preview-frame';
            frame.addEventListener('load', function () {
                if (permintaan.signal.aborted) return;

                // "Kembali" di bar staf hanya menutup pratinjau. Kalau dibiarkan sebagai
                // tautan, ia mengarah ke halaman form yang baru dimuat ulang sehingga
                // seluruh draf di editor dan berkas yang sudah disisip hilang dari layar.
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

                // Semua tautan berkas di dalam pratinjau dibuka di tab baru supaya
                // draf di tab ini tidak ikut berpindah.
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
                frame.contentWindow.dispatchEvent(new Event('ppid:preview-ready'));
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
            localStorage.setItem('author_ppid_widget_order', JSON.stringify(ids));
        } catch (e) {}
    }

    function restoreWidgetOrder() {
        try {
            const saved = localStorage.getItem('author_ppid_widget_order');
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
     * Inisialisasi Dropzone tab Unggah Berkas PPID
     */
    function initPpidDropzone() {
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
        document.addEventListener('DOMContentLoaded', initPpidDropzone);
    } else {
        initPpidDropzone();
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
