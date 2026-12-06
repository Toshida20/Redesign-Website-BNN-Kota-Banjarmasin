@extends('layouts.editor')

@section('title', 'Pengaturan Menu - Dashboard Editor')

@section('content')
<style>
/* Grid responsif dan rata penuh (spasi kiri dan kanan seimbang) */
.struktur-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 22px;
    width: 100%;
    align-items: start;
}

.struktur-grid > div {
    min-width: 0;
}

.struktur-grid .beranda-content-card,
.struktur-grid .beranda-add-card {
    width: 100%;
    height: 250px !important;
}

.struktur-grid .beranda-content-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}

.member-nama,
.member-pangkat,
.member-nip,
.member-jabatan,
.leader-nama,
.leader-menjabat {
    white-space: normal !important;
    overflow-wrap: anywhere;
    word-break: break-word;
    line-height: 1.35;
}

.satker-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    width: 100%;
}

@media (max-width: 950px) {
    .satker-row {
        flex-wrap: wrap;
        gap: 20px;
        justify-content: flex-start;
    }
}

@media (max-width: 1200px) {
    .struktur-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .struktur-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* Penyesuaian ukuran font dan box dropdown menu floating pada kartu agar pas & tidak terpotong */
.beranda-card-menu {
    padding: 7px 10px 8px 8px !important;
    gap: 4px !important;
    border-bottom-right-radius: 6px !important;
    max-width: 100% !important;
}

.beranda-menu-item {
    font-size: 10px !important;
    font-weight: 500 !important;
    padding: 3px 6px !important;
    gap: 6px !important;
    line-height: 1.3 !important;
    border-radius: 3px !important;
}

.beranda-menu-item i {
    font-size: 9.5px !important;
    width: 12px !important;
}

/* Modal Pratinjau (Lihat) tanpa wadah kartu putih (seamless lightbox) */
#modalLihatGambar {
    background-color: rgba(0, 0, 0, 0.78);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    z-index: 99999;
}

.modal-lihat-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    max-width: 92vw;
    max-height: 90vh;
}

#modalLihatImg {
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

.modal-lihat-overlay {
    position: absolute;
    inset: 0;
    pointer-events: none;
    border-radius: 8px;
}

.modal-lihat-close-btn {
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
}

.modal-lihat-close-btn:hover {
    transform: scale(1.15);
    opacity: 0.85;
}

/* Mode Thumbnail & Skeletal Vertikal (Portrait) khusus Foto Pejabat / Struktur Organisasi */
#modalPustakaMediaOrg.is-portrait-media .media-gallery-grid {
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
}

#modalPustakaMediaOrg.is-portrait-media .media-thumb-item,
#modalPustakaMediaOrg.is-portrait-media .media-thumb-skeleton,
#modalPustakaMediaOrg.is-portrait-media .media-thumb-uploading {
    aspect-ratio: 3 / 4;
}

#modalPustakaMediaOrg.is-portrait-media .media-thumb-img {
    object-fit: cover;
    object-position: top center;
}

#modalPustakaMediaOrg.is-portrait-media .media-sidebar-panel {
    padding: 12px 14px;
    padding-right: 8px;
}

#modalPustakaMediaOrg.is-portrait-media .media-sidebar-heading {
    margin-bottom: 8px;
}

#modalPustakaMediaOrg.is-portrait-media .media-sidebar-section {
    margin-bottom: 8px;
}
</style>

<div class="admin-page-container beranda-page-container">
    <div class="beranda-scroll-layout">
        <!-- Scrollable content viewport -->
        <div class="beranda-scroll-viewport" id="kontenMenuScrollViewport">
            <div class="admin-theme-settings-wrapper">

                <!-- SECTION 1: Pengaturan Struktur Organisasi -->
                <div class="beranda-section-block" id="sectionStruktur">
                    <div class="beranda-section-header">
                        <h1 class="beranda-section-title">Pengaturan Struktur Organisasi</h1>
                        <a href="{{ url('/struktur') }}" target="_blank" class="beranda-preview-btn text-decoration-none" title="Lihat Pratinjau Struktur Organisasi">Preview</a>
                    </div>

                    <div class="admin-table-card beranda-content-box">
                        <div class="beranda-box-body">
                            <div class="struktur-grid">
                                @forelse($strukturMembers as $item)
                                    <div class="d-flex flex-column align-items-center w-100" id="card-member-{{ $item->id }}">
                                        <!-- Label Posisi di Atas Foto -->
                                        <div class="fw-bold text-dark mb-2 text-center text-truncate w-100" title="{{ $item->label }}" style="font-size: 13.5px;">
                                            {{ $item->label }}
                                        </div>

                                        <!-- Kartu Foto dengan Menu Floating (Lebar mengikuti kolom grid, Tinggi 250px) -->
                                        <div class="beranda-content-card position-relative shadow-sm rounded border bg-white overflow-hidden w-100" 
                                             style="height: 250px; cursor: pointer;"
                                             data-card-id="{{ $item->id }}">
                                            
                                            <img src="{{ asset($item->foto ?: 'images/team-member-default.jpg') }}" 
                                                 alt="{{ $item->label }}" 
                                                 class="w-100 h-100 object-fit-cover d-block card-member-img"
                                                 id="img-member-{{ $item->id }}">

                                            <!-- Floating Action Menu -->
                                            <div class="beranda-card-menu">
                                                <button type="button" class="beranda-menu-item btn-action-lihat" 
                                                        data-src="{{ asset($item->foto ?: 'images/team-member-default.jpg') }}" 
                                                        data-title="{{ $item->label }} - {{ $item->nama }}">
                                                    <i class="fa-solid fa-eye"></i>
                                                    <span>Lihat</span>
                                                </button>

                                                <button type="button" class="beranda-menu-item btn-action-atur-ulang" 
                                                        data-id="{{ $item->id }}" 
                                                        data-type="member" 
                                                        data-field="foto"
                                                        data-category="organisasi-struktur-{{ $item->kode }}"
                                                        data-current-image="{{ $item->foto ?? '' }}"
                                                        data-title="{{ $item->label }}">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                    <span>Atur Ulang Gambar</span>
                                                </button>

                                                <button type="button" class="beranda-menu-item btn-action-edit-info" 
                                                        data-id="{{ $item->id }}"
                                                        data-nama="{{ $item->nama }}"
                                                        data-pangkat="{{ $item->pangkat }}"
                                                        data-nip="{{ $item->nip_nrp }}"
                                                        data-jabatan="{{ $item->jabatan }}"
                                                        data-label="{{ $item->label }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                    <span>Edit Data Informasi</span>
                                                </button>

                                                <button type="button" class="beranda-menu-item btn-danger-item btn-action-reset-foto" 
                                                        data-id="{{ $item->id }}" 
                                                        data-field="foto">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Teks Keterangan Singkat di Bawah Foto -->
                                        <div class="mt-2 text-center w-100" id="info-member-{{ $item->id }}">
                                            <div class="fw-semibold text-dark text-truncate member-nama" title="{{ $item->nama }}" style="font-size: 13px;">{{ $item->nama ?? '-' }}</div>
                                            <div class="text-truncate member-pangkat text-muted" style="font-size: 11.5px;">{{ $item->pangkat ?? '' }}</div>
                                            <div class="text-truncate member-nip text-secondary" style="font-size: 11px;">{{ $item->nip_nrp ?? '' }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-3 text-center text-muted w-100">Belum ada data struktur organisasi.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Pengaturan Satuan Kerja -->
                <div class="beranda-section-block" id="sectionSatker">
                    <div class="beranda-section-header">
                        <h1 class="beranda-section-title">Pengaturan Satuan Kerja</h1>
                        <a href="{{ url('/satuan-kerja/kasubbag-umum') }}" target="_blank" class="beranda-preview-btn text-decoration-none" title="Lihat Pratinjau Satuan Kerja">Preview</a>
                    </div>

                    <div class="admin-table-card beranda-content-box">
                        <div class="beranda-box-body">
                            <div class="d-flex flex-column gap-4 w-100">
                                @forelse($satkerMembers->chunk(2) as $satkerPair)
                                    <div class="satker-row">
                                        @foreach($satkerPair as $item)
                                            <!-- Kartu 1: Foto Pejabat Satker (Ukuran Asli 145px x 195px) -->
                                            <div class="d-flex flex-column align-items-center satker-col-item" style="width: 145px;" id="card-member-{{ $item->id }}" data-satker-kode="{{ $item->kode }}">
                                                <div class="fw-bold text-dark mb-2 text-center text-truncate w-100" title="Pengaturan Satuan Kerja - {{ $item->label }}" style="font-size: 12.5px;">
                                                    {{ $item->label }}
                                                </div>

                                                <div class="beranda-content-card position-relative shadow-sm rounded border bg-white overflow-hidden" 
                                                     style="width: 145px; height: 195px; cursor: pointer;">
                                                    
                                                    <img src="{{ asset($item->foto ?? 'images/team-member-default.jpg') }}" 
                                                         alt="Foto Pejabat {{ $item->label }}" 
                                                         class="w-100 h-100 object-fit-cover d-block card-member-img"
                                                         id="img-member-foto-{{ $item->id }}">

                                                    <div class="beranda-card-menu">
                                                        <button type="button" class="beranda-menu-item btn-action-lihat" 
                                                                data-src="{{ asset($item->foto ?? 'images/team-member-default.jpg') }}" 
                                                                data-title="Foto Pejabat {{ $item->label }}">
                                                            <i class="fa-solid fa-eye"></i>
                                                            <span>Lihat</span>
                                                        </button>

                                                        <button type="button" class="beranda-menu-item btn-action-atur-ulang" 
                                                                data-id="{{ $item->id }}" 
                                                                data-type="member" 
                                                                data-field="foto"
                                                                data-category="organisasi-satker-{{ $item->kode }}-pejabat"
                                                                data-current-image="{{ $item->foto ?? '' }}"
                                                                data-title="Foto Pejabat {{ $item->label }}">
                                                            <i class="fa-solid fa-arrows-rotate"></i>
                                                            <span>Atur Ulang Gambar</span>
                                                        </button>

                                                        <button type="button" class="beranda-menu-item btn-action-edit-info" 
                                                                data-id="{{ $item->id }}"
                                                                data-nama="{{ $item->nama }}"
                                                                data-pangkat="{{ $item->pangkat }}"
                                                                data-nip="{{ $item->nip_nrp }}"
                                                                data-jabatan="{{ $item->jabatan }}"
                                                                data-deskripsi="{{ $item->deskripsi }}"
                                                                data-label="{{ $item->label }}">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                            <span>Edit Data Informasi</span>
                                                        </button>

                                                        <button type="button" class="beranda-menu-item btn-danger-item btn-action-reset-foto" 
                                                        data-id="{{ $item->id }}" 
                                                        data-field="foto">
                                                            <i class="fa-solid fa-trash"></i>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="mt-2 text-center w-100" id="info-member-{{ $item->id }}">
                                                    <div class="fw-semibold text-dark text-truncate member-nama" title="{{ $item->nama }}" style="font-size: 11.5px;">{{ $item->nama }}</div>
                                                    <div class="text-truncate member-jabatan text-secondary" style="font-size: 10.5px;">{{ $item->jabatan }}</div>
                                                </div>
                                            </div>

                                            <!-- Kartu 2: Diagram Struktur Bidang Satker (Ukuran Asli 280px x 195px) -->
                                            <div class="d-flex flex-column align-items-center satker-col-item" style="width: 280px;" data-satker-kode="{{ $item->kode }}">
                                                <div class="fw-bold text-dark mb-2 text-center text-truncate w-100" title="Diagram Struktur Bidang {{ $item->label }}" style="font-size: 12.5px;">
                                                    Diagram {{ $item->label }}
                                                </div>

                                                <div class="beranda-content-card position-relative shadow-sm rounded border bg-white overflow-hidden" 
                                                     style="width: 280px; height: 195px; cursor: pointer;">
                                                    
                                                    <img src="{{ asset($item->gambar_struktur ?? 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png') }}" 
                                                         alt="Diagram Struktur Bidang" 
                                                         class="w-100 h-100 object-fit-contain d-block bg-white p-2"
                                                         id="img-member-struktur-{{ $item->id }}">

                                                    <div class="beranda-card-menu">
                                                        <button type="button" class="beranda-menu-item btn-action-lihat" 
                                                                data-src="{{ asset($item->gambar_struktur ?? 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png') }}" 
                                                                data-title="Diagram Struktur {{ $item->label }}">
                                                            <i class="fa-solid fa-eye"></i>
                                                            <span>Lihat</span>
                                                        </button>

                                                        <button type="button" class="beranda-menu-item btn-action-atur-ulang" 
                                                                data-id="{{ $item->id }}" 
                                                                data-type="member" 
                                                                data-field="gambar_struktur"
                                                                data-category="organisasi-satker-{{ $item->kode }}-diagram"
                                                                data-current-image="{{ $item->gambar_struktur ?? '' }}"
                                                                data-title="Diagram Struktur {{ $item->label }}">
                                                            <i class="fa-solid fa-arrows-rotate"></i>
                                                            <span>Atur Ulang Gambar</span>
                                                        </button>

                                                        <button type="button" class="beranda-menu-item btn-danger-item btn-action-reset-foto" 
                                                                data-id="{{ $item->id }}" 
                                                                data-field="gambar_struktur">
                                                            <i class="fa-solid fa-trash"></i>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="mt-2 text-center w-100">
                                                    <span class="badge bg-light text-secondary border" style="font-size: 10px;">Diagram Struktur Bidang</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @empty
                                    <div class="p-3 text-center text-muted w-100">Belum ada data satuan kerja.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: Pengaturan Kepala BNNK dari masa ke masa -->
                <div class="beranda-section-block" id="sectionLeader">
                    <div class="beranda-section-header">
                        <h1 class="beranda-section-title">Pengaturan Kepala BNNK dari Masa Ke Masa</h1>
                        <a href="{{ url('/kepala-bnn-k-dari-masa-ke-masa') }}" target="_blank" class="beranda-preview-btn text-decoration-none" title="Lihat Pratinjau Kepala BNNK dari Masa Ke Masa">Preview</a>
                    </div>

                    <div class="admin-table-card beranda-content-box">
                        <div class="beranda-box-body">
                            <div class="struktur-grid" id="kontenMenuCardRow">
                                @forelse($leaders as $leader)
                                    <div class="d-flex flex-column align-items-center w-100" id="card-leader-{{ $leader->id }}">
                                        <div class="fw-bold text-dark mb-2 text-center text-truncate w-100" title="{{ $leader->periode ?: 'Periode Belum Diatur' }}" style="font-size: 12.5px;">
                                            {{ $leader->periode ?: 'Periode' }}
                                        </div>

                                        <div class="beranda-content-card position-relative shadow-sm rounded border bg-white overflow-hidden w-100" 
                                             style="height: 250px; cursor: pointer;">
                                            
                                            <img src="{{ asset($leader->foto ?: 'images/team-member-default.jpg') }}" 
                                                 alt="{{ $leader->nama_lengkap ?: 'Foto Kepala BNNK' }}" 
                                                 class="w-100 h-100 object-fit-cover d-block"
                                                 id="img-leader-{{ $leader->id }}">

                                            <div class="beranda-card-menu">
                                                <button type="button" class="beranda-menu-item btn-action-lihat" 
                                                        data-src="{{ asset($leader->foto ?: 'images/team-member-default.jpg') }}" 
                                                        data-title="{{ $leader->nama_lengkap ?: 'Kepala BNNK' }} ({{ $leader->periode ?: 'Periode' }})">
                                                    <i class="fa-solid fa-eye"></i>
                                                    <span>Lihat</span>
                                                </button>

                                                <button type="button" class="beranda-menu-item btn-action-atur-ulang" 
                                                        data-id="{{ $leader->id }}" 
                                                        data-type="leader" 
                                                        data-field="foto"
                                                        data-category="organisasi-kepala"
                                                        data-current-image="{{ $leader->foto ?? '' }}"
                                                        data-title="{{ $leader->nama_lengkap ?: 'Foto Kepala BNNK' }}">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                    <span>Atur Ulang Gambar</span>
                                                </button>

                                                <button type="button" class="beranda-menu-item btn-action-edit-leader" 
                                                        data-id="{{ $leader->id }}"
                                                        data-nama="{{ $leader->nama_lengkap }}"
                                                        data-periode="{{ $leader->periode }}"
                                                        data-tempat="{{ $leader->tempat_lahir }}"
                                                        data-tanggal="{{ $leader->tanggal_lahir ? \Illuminate\Support\Carbon::parse($leader->tanggal_lahir)->format('Y-m-d') : '' }}"
                                                        data-agama="{{ $leader->agama }}"
                                                        data-pendidikan="{{ $leader->pendidikan_terakhir }}"
                                                        data-menjabat="{{ $leader->mulai_menjabat }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                    <span>Edit Data Informasi</span>
                                                </button>

                                                <button type="button" class="beranda-menu-item btn-danger-item btn-action-delete-leader" 
                                                        data-id="{{ $leader->id }}">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mt-2 text-center w-100" id="info-leader-{{ $leader->id }}">
                                            <div class="fw-semibold text-dark text-truncate leader-nama" title="{{ $leader->nama_lengkap ?: 'Nama belum diisi' }}" style="font-size: 11.5px;">{{ $leader->nama_lengkap ?: '(Belum diisi)' }}</div>
                                            <div class="text-truncate leader-menjabat text-secondary" style="font-size: 10px;">{{ $leader->mulai_menjabat ?: ($leader->periode ?: 'Klik Edit Data Informasi') }}</div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse

                                <!-- Tombol Tambah Kepala BNNK (Card Kotak Hijau Putus-Putus Sesuai Request di Sebelah Kanan) -->
                                <div class="d-flex flex-column align-items-center w-100" id="card-add-leader-box">
                                    <div class="fw-bold mb-2 text-center text-truncate w-100" style="font-size: 12.5px; visibility: hidden;">Tambah</div>
                                    <div class="beranda-add-card w-100" id="btnAddLeaderCard" role="button" tabindex="0" title="Klik untuk memilih foto dan menambahkan Kepala BNNK baru" style="height: 250px; border-radius: 8px; aspect-ratio: unset;" data-category="organisasi-kepala">
                                        <div class="beranda-add-card-inner">
                                            <img src="{{ asset('images/assets/public/icon/icon-add-images.avif') }}" alt="Tambah Kepala" class="beranda-add-icon-img" style="width: 52px; height: 52px; object-fit: contain;">
                                        </div>
                                    </div>
                                    <div class="mt-2 text-center w-100" style="font-size: 11.5px; color: #16a34a; font-weight: 600;">
                                        Tambah Foto
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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

{{-- ============================================================ --}}
{{-- MODAL PRATINJAU GAMBAR (LIHAT - LIGHTBOX TANPA WADAH KARTU) --}}
{{-- ============================================================ --}}
<div id="modalLihatGambar" class="beranda-modal-backdrop" style="display: none;">
    <div class="modal-lihat-wrapper">
        <img src="" id="modalLihatImg" class="rounded shadow-lg d-block" alt="Pratinjau Foto">
        
        <!-- Filter/layer tak terlihat di atas layer gambar yang otomatis mengikuti ukuran foto -->
        <div class="modal-lihat-overlay">
            <button type="button" class="admin-modal-close-btn modal-lihat-close-btn close-modal-lihat" aria-label="Tutup">
                &times;
            </button>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL PUSTAKA MEDIA KHUSUS (SESUAI DESAIN PUSTAKA MEDIA ROLE AUTHOR) --}}
{{-- ============================================================ --}}
<div id="modalPustakaMediaOrg" class="beranda-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-xl admin-modal-card-flex">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-photo-film me-2 text-primary"></i> <span id="titleModalPustaka">{{ $mediaTitle }}</span>
            </h3>
            <button type="button" class="admin-modal-close-btn close-modal-pustaka" aria-label="Tutup">&times;</button>
        </div>

        <!-- Tabs Modal -->
        <div class="slider-modal-tabs">
            <button type="button" class="slider-tab-btn active" id="tabBtnPustakaMedia">Pustaka Media</button>
            <button type="button" class="slider-tab-btn" id="tabBtnUnggahGambar">Unggah Gambar</button>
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
                        <button type="button" class="admin-modal-btn btn-primary-blue media-filter-btn" id="btnApplyFilterMedia">Saring</button>
                    </div>
                </div>

                <!-- Content Area: Galeri Grid + Sidebar Pratinjau (Wrapped in Cards) -->
                <div class="media-content-split">
                    <!-- Kolom Kiri: Galeri Grid Card dengan Scrollpad di dalamnya -->
                    <div class="media-gallery-card">
                        <div class="media-gallery-scroll" id="mediaGalleryContainer">
                            <div class="media-gallery-grid" id="mediaGrid">
                                <!-- Shimmer skeletal loading atau item pustaka diisi via JavaScript -->
                            </div>
                        </div>

                        <!-- Custom Vertical Scrollpad (Sama Persis Style Role Author) -->
                        <div class="author-modal-scrollpad media-gallery-scrollpad" id="mediaGalleryScrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="mediaGalleryScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track" id="mediaGalleryScrollpadTrack">
                                <div class="scrollpad-thumb" id="mediaGalleryScrollpadThumb"></div>
                            </div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="mediaGalleryScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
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
                                    <div id="mediaPreviewEmpty" class="media-preview-empty">
                                        <i class="fa-regular fa-image"></i>
                                        <span id="mediaPreviewEmptyText">Pilih gambar dari daftar di sebelah kiri</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Buang berkas yang sedang dipilih dari Pustaka Media -->
                            <div class="media-sidebar-section" id="sectionAksiMedia" style="display: none;">
                                <button type="button" class="media-sidebar-delete-link" id="btnHapusMediaPustaka">
                                    <i class="fa-solid fa-trash-can"></i><span id="labelHapusMediaPustaka">Hapus Gambar</span>
                                </button>
                            </div>
                        </div>

                        <!-- Custom Vertical Scrollpad untuk Sidebar Pratinjau -->
                        <div class="author-modal-scrollpad media-sidebar-scrollpad">
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" title="Gulir ke Atas">&#9650;</button>
                            <div class="scrollpad-track">
                                <div class="scrollpad-thumb"></div>
                            </div>
                            <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" title="Gulir ke Bawah">&#9660;</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: UNGGAH GAMBAR (desain sama dengan modal author/slider) -->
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
                            <p class="slider-dropzone-sub-text" id="mediaDropzoneSubText">Pilih satu atau beberapa berkas gambar.</p>
                            <input type="file" id="mediaFileInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" style="display: none;">
                        </div>
                    </div>
                    <p class="slider-dropzone-footer-note" id="mediaUploadFootnote">Ukuran Maksimal Unggahan Berkas: 10mb</p>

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
            <button type="button" class="admin-modal-btn btn-secondary close-modal-pustaka">Batal</button>
            <button type="button" class="admin-modal-btn btn-primary-blue" id="btnTerapkanGambarOrg" disabled>
                Tetapkan Gambar
            </button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS DARI PUSTAKA MEDIA --}}
<div id="modalKonfirmasiHapusPustaka" class="beranda-modal-backdrop" style="display: none; z-index: 10060;">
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

{{-- ============================================================ --}}
{{-- MODAL EDIT DATA INFORMASI ANGGOTA (STRUKTUR / SATKER) --}}
{{-- ============================================================ --}}
<div id="modalEditMember" class="author-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-md admin-modal-card-flex modal-edit-container">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Edit Data Informasi Pejabat
            </h3>
            <button type="button" class="admin-modal-close-btn close-modal-edit" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditMember" class="author-modal-form">
            @csrf
            <input type="hidden" id="editMemberId">

            <div class="modal-edit-middle-row">
                <div class="admin-modal-body author-modal-body" id="modalMemberScrollViewport">
                    <div class="admin-form-group">
                        <label class="admin-form-label" for="editMemberLabel">Posisi / Label</label>
                        <input type="text" id="editMemberLabel" class="admin-form-input bg-light" readonly>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label" for="editMemberNama">Nama Lengkap Pejabat <span class="text-danger">*</span></label>
                        <input type="text" id="editMemberNama" class="admin-form-input" required>
                    </div>

                    <div class="admin-form-group" id="groupPangkat">
                        <label class="admin-form-label" for="editMemberPangkat">Pangkat / Golongan</label>
                        <input type="text" id="editMemberPangkat" class="admin-form-input" placeholder="Masukkan Pangkat / Golongan">
                    </div>

                    <div class="admin-form-group" id="groupNip">
                        <label class="admin-form-label" for="editMemberNipType">NIP / NRP</label>
                        <select id="editMemberNipType" class="admin-form-select" style="cursor: pointer;">
                            <option value="">-- Pilih Jenis (NIP / NRP) --</option>
                            <option value="NIP">NIP</option>
                            <option value="NRP">NRP</option>
                        </select>

                        <div id="containerNipNomor" class="mt-2" style="display: none;">
                            <label class="admin-form-label" id="labelNipNomor" for="editMemberNipNomor">Nomor</label>
                            <input type="text" id="editMemberNipNomor" class="admin-form-input" placeholder="Masukkan nomor saja (tanpa tulisan NIP / NRP)">
                            <div class="form-text text-muted" id="helpNipNomor" style="font-size: 11.5px; margin-top: 4px;"></div>
                        </div>
                        <input type="hidden" id="editMemberNip">
                    </div>

                    <div class="admin-form-group" id="groupJabatan">
                        <label class="admin-form-label" for="editMemberJabatan">Jabatan</label>
                        <input type="text" id="editMemberJabatan" class="admin-form-input" placeholder="Masukkan Jabatan">
                    </div>

                    <div class="admin-form-group" id="groupDeskripsi" style="display: none;">
                        <label class="admin-form-label" for="editMemberDeskripsi">Deskripsi Profil Satuan Kerja</label>
                        <textarea id="editMemberDeskripsi" class="admin-form-input admin-form-textarea" rows="4"></textarea>
                    </div>
                </div>

                <div class="author-modal-scrollpad" id="modalMemberScrollpad">
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="modalMemberScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                    <div class="scrollpad-track" id="modalMemberScrollpadTrack">
                        <div class="scrollpad-thumb" id="modalMemberScrollpadThumb"></div>
                    </div>
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="modalMemberScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
                </div>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary close-modal-edit">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue" id="btnSimpanMember">
                    Terapkan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL EDIT / TAMBAH KEPALA BNNK DARI MASA KE MASA --}}
{{-- ============================================================ --}}
<div id="modalEditLeader" class="author-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-md admin-modal-card-flex modal-edit-container">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" id="modalLeaderTitle">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Data Kepala BNNK
            </h3>
            <button type="button" class="admin-modal-close-btn close-modal-leader" aria-label="Tutup">&times;</button>
        </div>

        <form id="formLeader" class="author-modal-form">
            @csrf
            <input type="hidden" id="leaderId">
            <input type="hidden" id="leaderFotoPath" value="images/team-member-default.jpg">

            <div class="modal-edit-middle-row">
                <div class="admin-modal-body author-modal-body" id="modalLeaderScrollViewport">
                    <div class="admin-form-group">
                        <label class="admin-form-label" for="leaderNama">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                        <input type="text" id="leaderNama" class="admin-form-input" required placeholder="Masukkan Nama">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label" for="leaderPeriode">Periode Menjabat <span class="text-danger">*</span></label>
                        <input type="text" id="leaderPeriode" class="admin-form-input" required placeholder="Masukkan Periode Menjabat">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label" for="leaderTempat">Tempat Lahir</label>
                        <input type="text" id="leaderTempat" class="admin-form-input" placeholder="Masukkan Tempat Lahir">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label">Tanggal Lahir</label>
                        <input type="hidden" id="leaderLahirBulan">
                        <input type="hidden" id="leaderLahirTanggal">
                        <input type="hidden" id="leaderLahirTahun">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <button type="button" class="btn-picker-trigger" id="btnAturTanggalLahir">
                                <i class="fa-regular fa-calendar"></i>
                                <span>Atur Tanggal Lahir</span>
                            </button>
                            <span class="picker-selected-preview" id="labelTanggalLahirPreview">Belum diatur</span>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <div class="admin-form-group">
                                <label class="admin-form-label" for="leaderAgama">Agama</label>
                                <input type="text" id="leaderAgama" class="admin-form-input" placeholder="Masukkan Agama">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="admin-form-group">
                                <label class="admin-form-label" for="leaderPendidikan">Pendidikan Terakhir</label>
                                <input type="text" id="leaderPendidikan" class="admin-form-input" placeholder="Masukkan Pendidikan Terakhir">
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label" for="leaderMenjabat">Mulai Menjabat</label>
                        <input type="text" id="leaderMenjabat" class="admin-form-input" placeholder="Masukkan Mulai Menjabat">
                    </div>
                </div>

                <div class="author-modal-scrollpad" id="modalLeaderScrollpad">
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="modalLeaderScrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                    <div class="scrollpad-track" id="modalLeaderScrollpadTrack">
                        <div class="scrollpad-thumb" id="modalLeaderScrollpadThumb"></div>
                    </div>
                    <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="modalLeaderScrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
                </div>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary close-modal-leader">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue" id="btnSimpanLeader">
                    Terapkan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let activeMediaCategory = "{{ $mediaCategory }}";
    const defaultMediaTitle = "{{ $mediaTitle }}";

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

    // ===== MAIN SCROLLPAD (DI UJUNG KANAN LAYAR, DARI BAWAH TOPBAR KE BAWAH KELUAR AKUN) =====
    const mainViewport = document.getElementById('kontenMenuScrollViewport');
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

    // Context aktif untuk Atur Ulang Gambar atau Tambah Kepala
    let currentTarget = {
        type: null,           // 'member', 'leader', atau 'add-leader'
        id: null,
        field: 'foto',        // 'foto' atau 'gambar_struktur'
        selectedPath: null,
        selectedMediaId: null,
    };

    // ===== 1. TOGGLE MENU DROPDOWN PADA KARTU (Hanya Muncul Saat Gambar Diklik) =====
    document.addEventListener('click', function (e) {
        const card = e.target.closest('.beranda-content-card');
        const menu = e.target.closest('.beranda-card-menu');

        // Jika mengklik menu aksi di dalam kartu
        if (menu) {
            // Tutup dropdown setelah aksi diklik jika bukan klik di celah menu
            if (e.target.closest('.beranda-menu-item')) {
                card?.classList.remove('show-menu');
            }
            return;
        }

        // Jika mengklik kartu (area gambar)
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

        // Jika mengklik di luar kartu manapun
        document.querySelectorAll('.beranda-content-card.show-menu').forEach(function (c) {
            c.classList.remove('show-menu');
        });
    });

    // ===== 3. AKSI LIHAT GAMBAR (MODAL PRATINJAU LIGHTBOX TANPA WADAH KARTU) =====
    const modalLihat = document.getElementById('modalLihatGambar');
    const modalLihatImg = document.getElementById('modalLihatImg');

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-action-lihat');
        if (btn) {
            e.stopPropagation();
            modalLihatImg.src = btn.dataset.src || btn.getAttribute('data-src');
            modalLihat.style.display = 'flex';
        }
    });

    document.querySelectorAll('.close-modal-lihat').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            modalLihat.style.display = 'none';
        });
    });

    // Menutup modal jika area gelap di luar gambar diklik
    if (modalLihat) {
        modalLihat.addEventListener('click', function (e) {
            if (e.target === modalLihat) {
                modalLihat.style.display = 'none';
            }
        });
    }

    // ===== 4. MODAL PUSTAKA MEDIA KHUSUS (STANDAR ROLE AUTHOR) =====
    const modalPustaka = document.getElementById('modalPustakaMediaOrg');
    const titleModalPustaka = document.getElementById('titleModalPustaka');
    const tabBtnPustaka = document.getElementById('tabBtnPustakaMedia');
    const tabBtnUnggah = document.getElementById('tabBtnUnggahGambar');
    const tabPanePustaka = document.getElementById('tabPustakaMedia');
    const tabPaneUnggah = document.getElementById('tabUnggahGambar');
    const mediaGrid = document.getElementById('mediaGrid');
    const mediaPreviewSkeleton = document.getElementById('mediaPreviewSkeleton');
    const mediaSidebarPreviewImg = document.getElementById('mediaSidebarPreviewImg');
    const mediaPreviewEmpty = document.getElementById('mediaPreviewEmpty');
    const sectionAksiMedia = document.getElementById('sectionAksiMedia');
    const btnHapusMediaPustaka = document.getElementById('btnHapusMediaPustaka');
    const btnTerapkanGambarOrg = document.getElementById('btnTerapkanGambarOrg');

    // Switch Tabs
    function switchMediaTab(tab) {
        if (tab === 'pustaka') {
            tabBtnPustaka.classList.add('active');
            tabBtnUnggah.classList.remove('active');
            tabPanePustaka.style.display = 'flex';
            tabPaneUnggah.style.display = 'none';
            setTimeout(() => { if (typeof updateMediaGalleryScrollpad === 'function') updateMediaGalleryScrollpad(); }, 50);
        } else {
            tabBtnUnggah.classList.add('active');
            tabBtnPustaka.classList.remove('active');
            tabPaneUnggah.style.display = 'flex';
            tabPanePustaka.style.display = 'none';
        }
    }
    if (tabBtnPustaka && tabBtnUnggah) {
        tabBtnPustaka.addEventListener('click', () => switchMediaTab('pustaka'));
        tabBtnUnggah.addEventListener('click', () => switchMediaTab('unggah'));
    }

    // Buka Modal Pustaka Media
    function openMediaModal(title = null, preSelectPath = null) {
        titleModalPustaka.textContent = title || defaultMediaTitle;
        switchMediaTab('pustaka');
        currentTarget.selectedPath = null;
        currentTarget.selectedMediaId = null;
        btnTerapkanGambarOrg.disabled = true;

        if (currentTarget.field === 'gambar_struktur') {
            modalPustaka.classList.remove('is-portrait-media');
        } else {
            modalPustaka.classList.add('is-portrait-media');
        }

        if (mediaSidebarPreviewImg) mediaSidebarPreviewImg.style.display = 'none';
        if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'flex';
        if (sectionAksiMedia) sectionAksiMedia.style.display = 'none';
        const sidebarPanel = modalPustaka.querySelector('.media-sidebar-panel');
        if (sidebarPanel) sidebarPanel.classList.remove('has-selection');

        modalPustaka.style.display = 'flex';
        setTimeout(() => { if (typeof updateMediaGalleryScrollpad === 'function') updateMediaGalleryScrollpad(); }, 50);
        loadMediaList(null, null, null, preSelectPath);
    }

    function closeMediaModal() {
        modalPustaka.style.display = 'none';
    }

    document.querySelectorAll('.close-modal-pustaka').forEach(function (btn) {
        btn.addEventListener('click', closeMediaModal);
    });

    modalPustaka.addEventListener('click', function(e) {
        if (e.target === this) {
            closeMediaModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalPustaka.style.display === 'flex') {
            closeMediaModal();
        }
    });

    // Memuat Daftar Media dengan Skeletal Shimmer Screen
    function loadMediaList(tanggal = null, bulan = null, tahun = null, preSelectPath = null) {
        if (!mediaGrid) return;

        if (modalPustaka) modalPustaka.classList.add('is-loading-media');

        // Injeksi 8 kotak skeleton shimmer
        let skeletonHtml = '';
        for (let i = 0; i < 8; i++) {
            skeletonHtml += `
                <div class="media-thumb-item media-thumb-skeleton">
                    <div class="media-thumb-skeleton-box media-skeleton-shimmer"></div>
                    <div class="media-thumb-skeleton-bar media-skeleton-shimmer"></div>
                </div>
            `;
        }
        mediaGrid.innerHTML = skeletonHtml;

        if (mediaPreviewSkeleton) mediaPreviewSkeleton.style.display = 'flex';
        if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'none';
        if (mediaSidebarPreviewImg) mediaSidebarPreviewImg.style.display = 'none';
        if (sectionAksiMedia) sectionAksiMedia.style.display = 'none';

        const tglVal = tanggal ?? document.getElementById('filterMediaTanggal').value;
        const blnVal = bulan ?? document.getElementById('filterMediaBulan').value;
        const thnVal = tahun ?? document.getElementById('filterMediaTahun').value;

        const params = new URLSearchParams({
            category: activeMediaCategory,
            tanggal: tglVal,
            bulan: blnVal,
            tahun: thnVal,
        });

        fetch(`{{ route('editor.konten-menu.media.list') }}?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                if (modalPustaka) modalPustaka.classList.remove('is-loading-media');
                if (mediaPreviewSkeleton) mediaPreviewSkeleton.style.display = 'none';
                const items = Array.isArray(res) ? res : (res && res.data ? res.data : []);
                mediaGrid.innerHTML = '';

                if (items.length === 0) {
                    const adaFilter = [tglVal, blnVal, thnVal].some(v => v && v !== 'semua');
                    const pesanKosong = adaFilter
                        ? 'Tidak ada gambar yang cocok dengan filter saringan.'
                        : 'Belum ada gambar di pustaka ini. Gunakan tab Unggah Gambar untuk menambah.';
                    mediaGrid.innerHTML = `<div class="text-muted p-4 small text-center w-100">${pesanKosong}</div>`;
                    if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'flex';
                    setTimeout(() => { if (typeof updateMediaGalleryScrollpad === 'function') updateMediaGalleryScrollpad(); }, 60);
                    return;
                }

                let autoSelectedItem = null;
                const normalizeMediaPath = (p) => String(p || '')
                    .replace(/^https?:\/\/[^/]+/i, '')
                    .replace(/^\/+/, '')
                    .replace(/^storage\//, '');

                items.forEach(item => {
                    const isSelected = Boolean(preSelectPath) && (
                        item.file_path === preSelectPath
                        || item.file_url === preSelectPath
                        || normalizeMediaPath(item.file_path) === normalizeMediaPath(preSelectPath)
                        || normalizeMediaPath(item.file_url) === normalizeMediaPath(preSelectPath)
                    );
                    if (isSelected && !autoSelectedItem) {
                        autoSelectedItem = item;
                    }

                    const thumb = document.createElement('div');
                    thumb.className = `media-thumb-item ${isSelected ? 'selected' : ''}`;
                    thumb.dataset.path = item.file_path;
                    thumb.dataset.url = item.file_url;
                    thumb.dataset.id = item.id;

                    thumb.innerHTML = `
                        <img src="${item.file_url}" alt="${item.file_name}" class="media-thumb-img">
                        <div class="media-selected-badge" style="display: ${isSelected ? 'flex' : 'none'};">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    `;

                    thumb.addEventListener('click', function () {
                        mediaGrid.querySelectorAll('.media-thumb-item').forEach(el => {
                            el.classList.remove('selected');
                            const badge = el.querySelector('.media-selected-badge');
                            if (badge) badge.style.display = 'none';
                        });

                        this.classList.add('selected');
                        const b = this.querySelector('.media-selected-badge');
                        if (b) b.style.display = 'flex';

                        currentTarget.selectedPath = item.file_path;
                        currentTarget.selectedMediaId = item.id;
                        btnTerapkanGambarOrg.disabled = false;

                        if (mediaSidebarPreviewImg) {
                            mediaSidebarPreviewImg.src = item.file_url;
                            mediaSidebarPreviewImg.style.display = 'block';
                        }
                        if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'none';
                        if (sectionAksiMedia) sectionAksiMedia.style.display = 'block';
                        const sidebarPanel = modalPustaka.querySelector('.media-sidebar-panel');
                        if (sidebarPanel) sidebarPanel.classList.add('has-selection');
                    });

                    mediaGrid.appendChild(thumb);
                });

                if (autoSelectedItem) {
                    currentTarget.selectedPath = autoSelectedItem.file_path;
                    currentTarget.selectedMediaId = autoSelectedItem.id;
                    btnTerapkanGambarOrg.disabled = false;
                    if (mediaSidebarPreviewImg) {
                        mediaSidebarPreviewImg.src = autoSelectedItem.file_url;
                        mediaSidebarPreviewImg.style.display = 'block';
                    }
                    if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'none';
                    if (sectionAksiMedia) sectionAksiMedia.style.display = 'block';
                    const sidebarPanel = modalPustaka.querySelector('.media-sidebar-panel');
                    if (sidebarPanel) sidebarPanel.classList.add('has-selection');
                } else if (!preSelectPath) {
                    if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'flex';
                    const sidebarPanel = modalPustaka.querySelector('.media-sidebar-panel');
                    if (sidebarPanel) sidebarPanel.classList.remove('has-selection');
                }
                setTimeout(() => { if (typeof updateMediaGalleryScrollpad === 'function') updateMediaGalleryScrollpad(); }, 60);
            })
            .catch(() => {
                if (modalPustaka) modalPustaka.classList.remove('is-loading-media');
                if (mediaPreviewSkeleton) mediaPreviewSkeleton.style.display = 'none';
                mediaGrid.innerHTML = '<div class="text-danger p-4 small text-center w-100">Gagal memuat pustaka media.</div>';
                if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'flex';
                setTimeout(() => { if (typeof updateMediaGalleryScrollpad === 'function') updateMediaGalleryScrollpad(); }, 60);
            });
    }

    // Tombol Saring Filter
    const btnApplyFilterMedia = document.getElementById('btnApplyFilterMedia');
    if (btnApplyFilterMedia) {
        btnApplyFilterMedia.addEventListener('click', function () {
            loadMediaList();
        });
    }

    // Dropzone Upload Drag & Drop & File Input
    const dropzone = document.getElementById('sliderDropzone');
    const fileInput = document.getElementById('mediaFileInput');
    const uploadProgressContainer = document.getElementById('uploadProgressContainer');
    const uploadProgressBar = document.getElementById('uploadProgressBar');
    const uploadProgressText = document.getElementById('uploadProgressText');

    if (dropzone && fileInput) {
        dropzone.addEventListener('click', () => fileInput.click());

        dropzone.addEventListener('dragover', function (e) {
            e.preventDefault();
            this.classList.add('drag-over');
        });

        ['dragleave', 'dragend'].forEach(ev => {
            dropzone.addEventListener(ev, function () {
                this.classList.remove('drag-over');
            });
        });

        dropzone.addEventListener('drop', function (e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                handleMediaUpload(e.dataTransfer.files);
            }
        });

        fileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                handleMediaUpload(this.files);
                this.value = '';
            }
        });
    }

    function handleMediaUpload(fileList) {
        if (!fileList || fileList.length === 0) return;

        if (fileList.length > 10) {
            showToast('Anda hanya dapat mengunggah maksimal 10 berkas sekaligus.', false);
            return;
        }

        const batasUkuranBytes = 10 * 1024 * 1024;
        for (let i = 0; i < fileList.length; i++) {
            if (fileList[i].size > batasUkuranBytes) {
                showToast(`Ukuran berkas "${fileList[i].name}" terlalu besar! Maksimal 10 MB per berkas.`, false);
                return;
            }
        }

        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('category', activeMediaCategory);

        for (let i = 0; i < fileList.length; i++) {
            formData.append('files[]', fileList[i]);
        }

        // Beralih ke tab pustaka agar progress upload terlihat langsung di dalam grid
        switchMediaTab('pustaka');

        // Tampilkan Skeleton di sidebar preview selama proses unggah
        if (mediaPreviewSkeleton) mediaPreviewSkeleton.style.display = 'flex';
        if (mediaPreviewEmpty) mediaPreviewEmpty.style.display = 'none';
        if (mediaSidebarPreviewImg) mediaSidebarPreviewImg.style.display = 'none';
        if (sectionAksiMedia) sectionAksiMedia.style.display = 'none';
        const panel = document.querySelector('#modalPustakaMediaOrg .media-sidebar-panel');
        if (panel) {
            panel.classList.remove('has-selection');
            panel.scrollTop = 0;
        }

        // Buat box uploading dengan progress bar di awal mediaGrid (Sama persis Author & Beranda Slider)
        const existingCard = document.getElementById('mediaUploadingCard');
        if (existingCard) existingCard.remove();
        if (mediaGrid) {
            const loadingOrEmpty = mediaGrid.querySelector('.text-muted, #mediaLoadingIndicator');
            if (loadingOrEmpty) loadingOrEmpty.remove();
        }

        const firstFile = fileList[0];
        const uploadTitle = fileList.length > 1
            ? `${fileList.length} berkas gambar diunggah...`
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
        if (mediaGrid) {
            mediaGrid.prepend(uploadCard);
            setTimeout(() => { if (typeof updateMediaGalleryScrollpad === 'function') updateMediaGalleryScrollpad(); }, 30);
        }

        if (uploadProgressContainer) {
            uploadProgressContainer.style.display = 'block';
            if (uploadProgressBar) uploadProgressBar.style.width = '10%';
            if (uploadProgressText) uploadProgressText.textContent = `Mengunggah ${fileList.length} berkas gambar...`;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', "{{ route('editor.konten-menu.media.upload') }}", true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                const percent = Math.min(98, Math.round((e.loaded / e.total) * 100));
                const thumbBar = document.getElementById('thumbUploadBar');
                const thumbTxt = document.getElementById('thumbUploadPercent');
                if (thumbBar) thumbBar.style.width = percent + '%';
                if (thumbTxt) thumbTxt.textContent = percent + '%';
                if (uploadProgressBar) uploadProgressBar.style.width = percent + '%';
            }
        };

        xhr.onload = function () {
            const thumbBar = document.getElementById('thumbUploadBar');
            const thumbTxt = document.getElementById('thumbUploadPercent');
            if (thumbBar) thumbBar.style.width = '100%';
            if (thumbTxt) thumbTxt.textContent = '100%';
            if (uploadProgressBar) uploadProgressBar.style.width = '100%';

            let data = null;
            try {
                data = JSON.parse(xhr.responseText);
            } catch (err) {}

            setTimeout(() => {
                const card = document.getElementById('mediaUploadingCard');
                if (card) card.remove();
                if (uploadProgressContainer) uploadProgressContainer.style.display = 'none';
                if (uploadProgressBar) uploadProgressBar.style.width = '0%';
                if (fileInput) fileInput.value = '';

                if (data && data.success) {
                    showToast(data.message || 'Berkas berhasil diunggah!');
                    const lastPath = data.data ? data.data.file_path : null;
                    loadMediaList(null, null, null, lastPath);
                } else {
                    if (mediaPreviewSkeleton) mediaPreviewSkeleton.style.display = 'none';
                    showToast((data && data.message) ? data.message : 'Gagal mengunggah berkas.', false);
                    loadMediaList();
                }
            }, 400);
        };

        xhr.onerror = function () {
            const card = document.getElementById('mediaUploadingCard');
            if (card) card.remove();
            if (uploadProgressContainer) uploadProgressContainer.style.display = 'none';
            if (mediaPreviewSkeleton) mediaPreviewSkeleton.style.display = 'none';
            if (fileInput) fileInput.value = '';
            showToast('Terjadi kesalahan koneksi saat mengunggah berkas gambar.', false);
            loadMediaList();
        };

        xhr.send(formData);
    }

    // Hapus Berkas dari Pustaka Media (menggunakan modal konfirmasi standar)
    const modalKonfirmasiHapusPustaka = document.getElementById('modalKonfirmasiHapusPustaka');
    const btnYaHapusPustaka = document.getElementById('btnYaHapusPustaka');

    function tutupModalHapusPustaka() {
        if (modalKonfirmasiHapusPustaka) {
            modalKonfirmasiHapusPustaka.style.display = 'none';
        }
    }

    document.querySelectorAll('[data-modal-close="modalKonfirmasiHapusPustaka"]').forEach(function (el) {
        el.addEventListener('click', tutupModalHapusPustaka);
    });

    if (modalKonfirmasiHapusPustaka) {
        modalKonfirmasiHapusPustaka.addEventListener('click', function (e) {
            if (e.target === modalKonfirmasiHapusPustaka) {
                tutupModalHapusPustaka();
            }
        });
    }

    if (btnHapusMediaPustaka) {
        btnHapusMediaPustaka.addEventListener('click', function () {
            if (!currentTarget.selectedMediaId) return;
            if (modalKonfirmasiHapusPustaka) {
                modalKonfirmasiHapusPustaka.style.display = 'flex';
            }
        });
    }

    if (btnYaHapusPustaka) {
        btnYaHapusPustaka.addEventListener('click', function () {
            if (!currentTarget.selectedMediaId) return;
            btnYaHapusPustaka.disabled = true;

            fetch(`/editor/konten-menu/media/${currentTarget.selectedMediaId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            })
            .then(res => res.json())
            .then(data => {
                tutupModalHapusPustaka();
                btnYaHapusPustaka.disabled = false;
                if (data.success) {
                    currentTarget.selectedPath = null;
                    currentTarget.selectedMediaId = null;
                    btnTerapkanGambarOrg.disabled = true;
                    loadMediaList();
                    showToast('Gambar berhasil dihapus dari pustaka media.');
                } else {
                    showToast(data.message || 'Gagal menghapus gambar.', false);
                }
            })
            .catch(() => {
                tutupModalHapusPustaka();
                btnYaHapusPustaka.disabled = false;
                showToast('Terjadi kesalahan saat menghapus gambar.', false);
            });
        });
    }

    // ===== 5. KLIK ATUR ULANG GAMBAR PADA KARTU =====
    document.querySelectorAll('.btn-action-atur-ulang').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            currentTarget.type = this.dataset.type;
            currentTarget.id = this.dataset.id;
            currentTarget.field = this.dataset.field || 'foto';
            currentTarget.triggerBtn = this;
            currentTarget.selectedPath = null;
            currentTarget.selectedMediaId = null;

            if (this.dataset.category) {
                activeMediaCategory = this.dataset.category;
            }

            openMediaModal(
                `Pustaka Media - ${this.dataset.title || 'Atur Ulang Gambar'}`,
                this.dataset.currentImage || null
            );
        });
    });

    // ===== 6. KLIK TOMBOL KOTAK HIJAU "+ TAMBAH KEPALA BNNK" =====
    const btnAddLeaderCard = document.getElementById('btnAddLeaderCard');
    if (btnAddLeaderCard) {
        btnAddLeaderCard.addEventListener('click', function () {
            currentTarget.type = 'add-leader';
            currentTarget.id = null;
            currentTarget.field = 'foto';
            currentTarget.selectedPath = null;
            currentTarget.selectedMediaId = null;

            if (this.dataset.category) {
                activeMediaCategory = this.dataset.category;
            }

            openMediaModal('Pustaka Media - Tambah Kepala BNNK');
        });
    }

    // ===== 7. TETAPKAN GAMBAR / SIMPAN GAMBAR KE KARTU =====
    if (btnTerapkanGambarOrg) {
        btnTerapkanGambarOrg.addEventListener('click', function () {
            if (!currentTarget.selectedPath) return;

            btnTerapkanGambarOrg.disabled = true;
            btnTerapkanGambarOrg.textContent = 'Menerapkan...';

            // ALUR 1: TAMBAH KEPALA BNNK BARU DARI GAMBAR
            if (currentTarget.type === 'add-leader') {
                fetch("{{ route('editor.konten-menu.leader.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        foto_path: currentTarget.selectedPath,
                        nama_lengkap: '',
                        periode: '',
                    }),
                })
                .then(res => res.json())
                .then(data => {
                    btnTerapkanGambarOrg.disabled = false;
                    btnTerapkanGambarOrg.textContent = 'Tetapkan Gambar';

                    if (data.success) {
                        closeMediaModal();
                        showToast('Foto Kepala BNNK berhasil ditambahkan! Silakan lengkapi data informasinya.');
                        setTimeout(() => window.location.reload(), 1200);
                    } else {
                        showToast(data.message || 'Gagal menambahkan Kepala BNNK.', false);
                    }
                })
                .catch(() => {
                    btnTerapkanGambarOrg.disabled = false;
                    btnTerapkanGambarOrg.textContent = 'Tetapkan Gambar';
                    showToast('Terjadi kesalahan saat menambahkan Kepala BNNK.', false);
                });
                return;
            }

            // ALUR 2: ATUR ULANG GAMBAR PADA ANGGOTA STRUKTUR / SATKER
            let url = '';
            if (currentTarget.type === 'member') {
                url = `/editor/konten-menu/member/${currentTarget.id}/image`;
            } else if (currentTarget.type === 'leader') {
                url = `/editor/konten-menu/leader/${currentTarget.id}/image`;
            }

            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('image_path', currentTarget.selectedPath);
            formData.append('field_type', currentTarget.field);
            formData.append('category', activeMediaCategory);

            fetch(url, {
                method: 'POST',
                body: formData,
            })
            .then(res => res.json())
            .then(data => {
                btnTerapkanGambarOrg.disabled = false;
                btnTerapkanGambarOrg.textContent = 'Tetapkan Gambar';

                if (data.success) {
                    let cardElement = null;
                    if (currentTarget.type === 'member') {
                        if (currentTarget.field === 'gambar_struktur') {
                            const img = document.getElementById(`img-member-struktur-${currentTarget.id}`);
                            if (img) {
                                img.src = data.image_url;
                                cardElement = img.closest('.beranda-content-card') || document.getElementById(`card-member-${currentTarget.id}`);
                            }
                        } else {
                            const img = document.getElementById(`img-member-${currentTarget.id}`) || document.getElementById(`img-member-foto-${currentTarget.id}`);
                            if (img) {
                                img.src = data.image_url;
                                cardElement = img.closest('.beranda-content-card') || document.getElementById(`card-member-${currentTarget.id}`);
                            }
                        }
                    } else if (currentTarget.type === 'leader') {
                        const img = document.getElementById(`img-leader-${currentTarget.id}`);
                        if (img) {
                            img.src = data.image_url;
                            cardElement = img.closest('.beranda-content-card') || document.getElementById(`card-leader-${currentTarget.id}`);
                        }
                    }

                    if (cardElement) {
                        const lihatBtn = cardElement.querySelector('.btn-action-lihat');
                        if (lihatBtn) {
                            lihatBtn.dataset.src = data.image_url;
                            lihatBtn.setAttribute('data-src', data.image_url);
                        }
                    }
                    if (currentTarget.triggerBtn) {
                        currentTarget.triggerBtn.dataset.currentImage = currentTarget.selectedPath || data.image_url;
                    }

                    closeMediaModal();
                    showToast('Gambar berhasil diperbarui!');
                } else {
                    showToast(data.message || 'Gagal memperbarui gambar.', false);
                }
            })
            .catch(() => {
                btnTerapkanGambarOrg.disabled = false;
                btnTerapkanGambarOrg.textContent = 'Tetapkan Gambar';
                showToast('Terjadi kesalahan saat menerapkan gambar.', false);
            });
        });
    }

    // ===== 8. RESET FOTO ANGGOTA KE DEFAULT =====
    document.querySelectorAll('.btn-action-reset-foto').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (!confirm('Apakah Anda yakin ingin mengatur ulang gambar ini ke default?')) return;

            const id = this.dataset.id;
            const field = this.dataset.field || 'foto';

            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('field_type', field);

            fetch(`/editor/konten-menu/member/${id}/reset`, {
                method: 'POST',
                body: formData,
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    let cardElement = null;
                    if (field === 'gambar_struktur') {
                        const img = document.getElementById(`img-member-struktur-${id}`);
                        if (img) {
                            img.src = data.image_url;
                            cardElement = img.closest('.beranda-content-card') || document.getElementById(`card-member-${id}`);
                        }
                    } else {
                        const img = document.getElementById(`img-member-${id}`) || document.getElementById(`img-member-foto-${id}`);
                        if (img) {
                            img.src = data.image_url;
                            cardElement = img.closest('.beranda-content-card') || document.getElementById(`card-member-${id}`);
                        }
                    }
                    if (cardElement) {
                        const lihatBtn = cardElement.querySelector('.btn-action-lihat');
                        if (lihatBtn) {
                            lihatBtn.dataset.src = data.image_url;
                            lihatBtn.setAttribute('data-src', data.image_url);
                        }
                    }
                    if (currentTarget.triggerBtn) {
                        currentTarget.triggerBtn.dataset.currentImage = currentTarget.selectedPath || data.image_url;
                    }
                    showToast('Gambar berhasil diatur ulang ke default!');
                } else {
                    showToast(data.message || 'Gagal mereset gambar.', false);
                }
            })
            .catch(() => {
                showToast('Terjadi kesalahan saat mereset gambar.', false);
            });
        });
    });

    // ===== 9. EDIT DATA INFORMASI ANGGOTA (MODAL FORM) =====
    const modalEditMember = document.getElementById('modalEditMember');
    const formEditMember = document.getElementById('formEditMember');
    const editMemberId = document.getElementById('editMemberId');
    const editMemberLabel = document.getElementById('editMemberLabel');
    const editMemberNama = document.getElementById('editMemberNama');
    const editMemberPangkat = document.getElementById('editMemberPangkat');
    const editMemberNip = document.getElementById('editMemberNip');
    const editMemberNipType = document.getElementById('editMemberNipType');
    const containerNipNomor = document.getElementById('containerNipNomor');
    const labelNipNomor = document.getElementById('labelNipNomor');
    const editMemberNipNomor = document.getElementById('editMemberNipNomor');
    const helpNipNomor = document.getElementById('helpNipNomor');
    const editMemberJabatan = document.getElementById('editMemberJabatan');
    const editMemberDeskripsi = document.getElementById('editMemberDeskripsi');
    const groupDeskripsi = document.getElementById('groupDeskripsi');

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

    const updateMemberScrollpad = setupModalScrollpad(
        'modalMemberScrollViewport',
        'modalMemberScrollpadTrack',
        'modalMemberScrollpadThumb',
        'modalMemberScrollUpBtn',
        'modalMemberScrollDownBtn'
    );

    const updateLeaderScrollpad = setupModalScrollpad(
        'modalLeaderScrollViewport',
        'modalLeaderScrollpadTrack',
        'modalLeaderScrollpadThumb',
        'modalLeaderScrollUpBtn',
        'modalLeaderScrollDownBtn'
    );

    const updateMediaGalleryScrollpad = setupModalScrollpad(
        'mediaGalleryContainer',
        'mediaGalleryScrollpadTrack',
        'mediaGalleryScrollpadThumb',
        'mediaGalleryScrollUpBtn',
        'mediaGalleryScrollDownBtn'
    );
    window.updateMediaGalleryScrollpad = updateMediaGalleryScrollpad;

    window.addEventListener('resize', function () {
        if (updateMemberScrollpad) updateMemberScrollpad();
        if (updateLeaderScrollpad) updateLeaderScrollpad();
        if (updateMediaGalleryScrollpad) updateMediaGalleryScrollpad();
    });

    function formatNipNrpJs(type, rawNumber) {
        if (!type || !rawNumber) return '';
        const cleanType = type.toUpperCase().trim();
        const num = rawNumber.trim();
        const digits = num.replace(/\D/g, '');

        if (cleanType === 'NIP') {
            if (digits.length === 18) {
                return 'NIP. ' + digits.substring(0, 8) + ' ' + digits.substring(8, 14) + ' ' + digits.substring(14, 15) + ' ' + digits.substring(15, 18);
            } else if (digits.length > 0) {
                return 'NIP. ' + digits;
            } else {
                return 'NIP. ' + num;
            }
        }

        if (cleanType === 'NRP') {
            const nrpClean = digits.length > 0 ? digits : num.replace(/^NRP[\.\s:]*/i, '').trim();
            return 'NRP. ' + nrpClean;
        }

        return num;
    }

    function updateNipTypeState(type, initialNumber = '') {
        if (type === 'NIP') {
            containerNipNomor.style.display = 'block';
            labelNipNomor.textContent = 'Nomor NIP';
            editMemberNipNomor.placeholder = 'Contoh: 196906201992032008';
            helpNipNomor.textContent = 'Nomor saja tanpa tulisan NIP. Spasi otomatis disesuaikan menjadi NIP. 19690620 199203 2 008';
            if (initialNumber !== undefined) editMemberNipNomor.value = initialNumber;
        } else if (type === 'NRP') {
            containerNipNomor.style.display = 'block';
            labelNipNomor.textContent = 'Nomor NRP';
            editMemberNipNomor.placeholder = 'Contoh: 75050790';
            helpNipNomor.textContent = 'Nomor saja tanpa tulisan NRP. Otomatis diformat menjadi NRP. [nomor]';
            if (initialNumber !== undefined) editMemberNipNomor.value = initialNumber;
        } else {
            containerNipNomor.style.display = 'none';
            editMemberNipNomor.value = '';
            helpNipNomor.textContent = '';
        }
    }

    if (editMemberNipType) {
        editMemberNipType.addEventListener('change', function () {
            updateNipTypeState(this.value, editMemberNipNomor.value.replace(/^(NIP|NRP)[\.\s:]*/i, '').trim());
            if (this.value) {
                editMemberNipNomor.focus();
            }
            setTimeout(() => {
                if (updateMemberScrollpad) updateMemberScrollpad();
            }, 50);
        });
    }

    document.querySelectorAll('.btn-action-edit-info').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            editMemberId.value = this.dataset.id;
            editMemberLabel.value = this.dataset.label || '';
            editMemberNama.value = this.dataset.nama || '';
            editMemberPangkat.value = this.dataset.pangkat || '';
            editMemberJabatan.value = this.dataset.jabatan || '';

            const rawNip = (this.dataset.nip || '').trim();
            editMemberNip.value = rawNip;

            if (/^NIP/i.test(rawNip)) {
                editMemberNipType.value = 'NIP';
                const nomor = rawNip.replace(/^NIP[\.\s:]*/i, '').replace(/\s+/g, '');
                updateNipTypeState('NIP', nomor);
            } else if (/^NRP/i.test(rawNip)) {
                editMemberNipType.value = 'NRP';
                const nomor = rawNip.replace(/^NRP[\.\s:]*/i, '').trim();
                updateNipTypeState('NRP', nomor);
            } else if (rawNip !== '') {
                const digitsOnly = rawNip.replace(/\D/g, '');
                if (digitsOnly.length === 18) {
                    editMemberNipType.value = 'NIP';
                    updateNipTypeState('NIP', digitsOnly);
                } else {
                    editMemberNipType.value = 'NRP';
                    updateNipTypeState('NRP', rawNip);
                }
            } else {
                editMemberNipType.value = '';
                updateNipTypeState('', '');
            }

            if (this.dataset.deskripsi !== undefined) {
                editMemberDeskripsi.value = this.dataset.deskripsi || '';
                groupDeskripsi.style.display = 'block';
            } else {
                groupDeskripsi.style.display = 'none';
            }

            modalEditMember.style.display = 'flex';
            const memberViewport = document.getElementById('modalMemberScrollViewport');
            if (memberViewport) memberViewport.scrollTop = 0;
            setTimeout(() => {
                if (updateMemberScrollpad) updateMemberScrollpad();
            }, 50);
        });
    });

    if (formEditMember) {
        formEditMember.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = editMemberId.value;
            const btnSimpan = document.getElementById('btnSimpanMember');
            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';

            const tipe = editMemberNipType ? editMemberNipType.value : '';
            const nomor = editMemberNipNomor ? editMemberNipNomor.value.trim() : '';
            const formattedNipNrp = formatNipNrpJs(tipe, nomor);
            editMemberNip.value = formattedNipNrp;

            const payload = {
                _token: csrfToken,
                nama: editMemberNama.value,
                pangkat: editMemberPangkat.value,
                nip_nrp: formattedNipNrp,
                nip_type: tipe,
                nip_nomor: nomor,
                jabatan: editMemberJabatan.value,
                deskripsi: editMemberDeskripsi.value,
            };

            fetch(`/editor/konten-menu/member/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            })
            .then(res => res.json())
            .then(data => {
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Terapkan Perubahan';

                if (data.success) {
                    const infoBox = document.getElementById(`info-member-${id}`);
                    if (infoBox) {
                        const namaEl = infoBox.querySelector('.member-nama');
                        const pangkatEl = infoBox.querySelector('.member-pangkat');
                        const nipEl = infoBox.querySelector('.member-nip');
                        const jabatanEl = infoBox.querySelector('.member-jabatan');

                        if (namaEl) namaEl.textContent = data.data.nama;
                        if (pangkatEl) pangkatEl.textContent = data.data.pangkat || '';
                        if (nipEl) nipEl.textContent = data.data.nip_nrp || '';
                        if (jabatanEl) jabatanEl.textContent = data.data.jabatan || '';
                    }

                    // Perbarui juga dataset tombol trigger
                    const activeBtn = document.querySelector(`.btn-action-edit-info[data-id="${id}"]`);
                    if (activeBtn) {
                        activeBtn.dataset.nama = data.data.nama;
                        activeBtn.dataset.pangkat = data.data.pangkat || '';
                        activeBtn.dataset.nip = data.data.nip_nrp || '';
                        activeBtn.dataset.jabatan = data.data.jabatan || '';
                        if (data.data.deskripsi !== undefined) activeBtn.dataset.deskripsi = data.data.deskripsi || '';
                    }

                    modalEditMember.style.display = 'none';
                    showToast('Data informasi berhasil disimpan!');
                } else {
                    showToast(data.message || 'Gagal menyimpan data.', false);
                }
            })
            .catch(() => {
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Terapkan Perubahan';
                showToast('Terjadi kesalahan saat menyimpan data.', false);
            });
        });
    }

    document.querySelectorAll('.close-modal-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            modalEditMember.style.display = 'none';
        });
    });

    // ===== 10. EDIT DATA KEPALA BNNK DARI MASA KE MASA =====
    const modalLeader = document.getElementById('modalEditLeader');
    const formLeader = document.getElementById('formLeader');
    const leaderId = document.getElementById('leaderId');
    const leaderFotoPath = document.getElementById('leaderFotoPath');
    const leaderNama = document.getElementById('leaderNama');
    const leaderPeriode = document.getElementById('leaderPeriode');
    const leaderTempat = document.getElementById('leaderTempat');
    const leaderLahirBulan = document.getElementById('leaderLahirBulan');
    const leaderLahirTanggal = document.getElementById('leaderLahirTanggal');
    const leaderLahirTahun = document.getElementById('leaderLahirTahun');
    const btnAturTanggalLahir = document.getElementById('btnAturTanggalLahir');
    const labelTanggalLahirPreview = document.getElementById('labelTanggalLahirPreview');
    const leaderAgama = document.getElementById('leaderAgama');
    const leaderPendidikan = document.getElementById('leaderPendidikan');
    const leaderMenjabat = document.getElementById('leaderMenjabat');
    const modalLeaderTitle = document.getElementById('modalLeaderTitle');

    const namaBulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function updateTanggalLahirPreview() {
        if (!labelTanggalLahirPreview) return;
        const b = Number(leaderLahirBulan?.value);
        const t = Number(leaderLahirTanggal?.value);
        const y = Number(leaderLahirTahun?.value);
        if (b >= 1 && b <= 12 && t >= 1 && t <= 31 && y >= 1900) {
            labelTanggalLahirPreview.textContent = `${t} ${namaBulanIndo[b - 1]} ${y}`;
        } else {
            labelTanggalLahirPreview.textContent = 'Belum diatur';
        }
    }

    if (btnAturTanggalLahir) {
        btnAturTanggalLahir.addEventListener('click', function () {
            if (typeof window.openCustomDatePicker !== 'function') return;
            window.openCustomDatePicker({
                title: 'Atur Tanggal Lahir',
                year: Number(leaderLahirTahun?.value) || 1980,
                month: Number(leaderLahirBulan?.value) || 1,
                day: Number(leaderLahirTanggal?.value) || 1,
                onConfirm: function ({ year, month, day }) {
                    if (leaderLahirTahun) leaderLahirTahun.value = String(year);
                    if (leaderLahirBulan) leaderLahirBulan.value = String(month);
                    if (leaderLahirTanggal) leaderLahirTanggal.value = String(day).padStart(2, '0');
                    updateTanggalLahirPreview();
                },
            });
        });
    }

    document.querySelectorAll('.btn-action-edit-leader').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            leaderId.value = this.dataset.id;
            leaderNama.value = this.dataset.nama || '';
            leaderPeriode.value = this.dataset.periode || '';
            leaderTempat.value = this.dataset.tempat || '';
            leaderAgama.value = this.dataset.agama || '';
            leaderPendidikan.value = this.dataset.pendidikan || '';
            leaderMenjabat.value = this.dataset.menjabat || '';

            const rawTgl = (this.dataset.tanggal || '').trim();
            if (/^\d{4}-\d{2}-\d{2}$/.test(rawTgl)) {
                const [thn, bln, tgl] = rawTgl.split('-');
                leaderLahirTahun.value = thn;
                leaderLahirBulan.value = String(parseInt(bln, 10));
                leaderLahirTanggal.value = tgl;
            } else {
                leaderLahirTahun.value = '';
                leaderLahirBulan.value = '';
                leaderLahirTanggal.value = '';
            }
            updateTanggalLahirPreview();

            const imgCard = document.getElementById(`img-leader-${this.dataset.id}`);
            if (imgCard) {
                leaderFotoPath.value = imgCard.getAttribute('src');
            }

            modalLeaderTitle.innerHTML = '<i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Edit Data Kepala BNNK';
            modalLeader.style.display = 'flex';
            const leaderViewport = document.getElementById('modalLeaderScrollViewport');
            if (leaderViewport) leaderViewport.scrollTop = 0;
            setTimeout(() => {
                if (updateLeaderScrollpad) updateLeaderScrollpad();
            }, 50);
        });
    });

    if (formLeader) {
        formLeader.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = leaderId.value;
            const btnSimpan = document.getElementById('btnSimpanLeader');
            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';

            const payload = {
                _token: csrfToken,
                nama_lengkap: leaderNama.value,
                periode: leaderPeriode.value,
                tempat_lahir: leaderTempat.value,
                lahir_bulan: leaderLahirBulan.value || null,
                lahir_tanggal: leaderLahirTanggal.value || null,
                lahir_tahun: leaderLahirTahun.value || null,
                agama: leaderAgama.value,
                pendidikan_terakhir: leaderPendidikan.value,
                mulai_menjabat: leaderMenjabat.value,
                foto_path: leaderFotoPath.value,
            };

            fetch(`/editor/konten-menu/leader/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            })
            .then(res => res.json())
            .then(data => {
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Terapkan Perubahan';

                if (data.success) {
                    showToast('Data Kepala BNNK berhasil disimpan!');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(data.message || 'Gagal menyimpan data.', false);
                }
            })
            .catch(() => {
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Terapkan Perubahan';
                showToast('Terjadi kesalahan saat menyimpan data.', false);
            });
        });
    }

    document.querySelectorAll('.btn-action-delete-leader').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (!confirm('Apakah Anda yakin ingin menghapus data Kepala BNNK ini?')) return;

            const id = this.dataset.id;
            fetch(`/editor/konten-menu/leader/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const card = document.getElementById(`card-leader-${id}`);
                    if (card) card.remove();
                    showToast('Data Kepala BNNK berhasil dihapus!');
                } else {
                    showToast(data.message || 'Gagal menghapus data.', false);
                }
            })
            .catch(() => {
                showToast('Terjadi kesalahan saat menghapus data.', false);
            });
        });
    });

    document.querySelectorAll('.close-modal-leader').forEach(function (btn) {
        btn.addEventListener('click', function () {
            modalLeader.style.display = 'none';
        });
    });
});
</script>
@endsection
