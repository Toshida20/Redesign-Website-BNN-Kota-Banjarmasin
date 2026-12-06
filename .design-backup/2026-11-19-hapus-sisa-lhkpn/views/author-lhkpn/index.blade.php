@extends('layouts.author')

@section('title', 'Semua Postingan LHKPN - Dashboard Author BNN Kota Banjarmasin')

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
        <h1 class="author-page-title">Semua Postingan LHKPN</h1>

        <form action="{{ route('author.lhkpn.index') }}" method="GET" class="author-search-form">
            @if(request('kategori')) <input type="hidden" name="kategori" value="{{ request('kategori') }}"> @endif
            @if(request('tanggal')) <input type="hidden" name="tanggal" value="{{ request('tanggal') }}"> @endif
            @if(request('bulan')) <input type="hidden" name="bulan" value="{{ request('bulan') }}"> @endif
            @if(request('tahun')) <input type="hidden" name="tahun" value="{{ request('tahun') }}"> @endif

            <input 
                type="text" 
                name="search" 
                value="{{ $searchTerm }}" 
                placeholder="Ketik judul yang ingin anda cari" 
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
        <form action="{{ route('author.lhkpn.index') }}" method="GET" class="author-filter-form">
            @if($searchTerm)
                <input type="hidden" name="search" value="{{ $searchTerm }}">
            @endif

            <!-- Dropdown Kategori / Tag -->
            <div class="author-select-wrapper">
                <select name="kategori" class="author-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" {{ (string)$selectedKategori === (string)$cat->name ? 'selected' : '' }}>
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
            <span class="author-page-count">{{ $reports->total() }} Laporan LHKPN</span>

            @if($reports->onFirstPage())
                <span class="author-page-btn disabled">&laquo;</span>
                <span class="author-page-btn disabled">&lsaquo;</span>
            @else
                <a href="{{ $reports->url(1) }}" class="author-page-btn">&laquo;</a>
                <a href="{{ $reports->previousPageUrl() }}" class="author-page-btn">&lsaquo;</a>
            @endif

            <span class="author-page-indicator">
                <input type="text" value="{{ $reports->currentPage() }}" class="author-page-num" readonly>
                <span class="author-page-total">dari {{ $reports->lastPage() ?: 1 }}</span>
            </span>

            @if($reports->hasMorePages())
                <a href="{{ $reports->nextPageUrl() }}" class="author-page-btn">&rsaquo;</a>
                <a href="{{ $reports->url($reports->lastPage()) }}" class="author-page-btn">&raquo;</a>
            @else
                <span class="author-page-btn disabled">&rsaquo;</span>
                <span class="author-page-btn disabled">&raquo;</span>
            @endif
        </div>
    </div>

    <!-- Table Container Card -->
    <div class="author-table-card">
        <div class="author-table-layout-wrapper">
            <div class="author-table-scroll-viewport" id="authorTableScrollViewport">
                <table class="author-table">
                <thead>
                    <tr>
                        <th class="col-judul">Judul Laporan LHKPN</th>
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
                    @forelse($reports as $rep)
                        @php
                            $publishedDate = $rep->published_at ? \Carbon\Carbon::parse($rep->published_at) : \Carbon\Carbon::parse($rep->created_at);
                            $isPublished = $rep->status === 'published';
                            $statusText = $isPublished ? 'Terbit' : 'Draf';
                            $pillStatus = $isPublished ? 'is-terbit' : 'is-draf';
                            $featuredImg = $rep->thumbnail ? asset(ltrim($rep->thumbnail, '/')) : asset('images/bnn-featured-thumbnail.jpg');

                            $tagList = !empty($rep->tags) ? array_filter(array_map('trim', explode(',', $rep->tags))) : ['Pengadaan Barang dan Jasa'];

                            $editPayload = json_encode([
                                'id' => $rep->id,
                                'title' => $rep->title,
                                'slug' => $rep->slug,
                                'status' => $rep->status,
                                'tags' => $rep->tags,
                                'published_at' => $publishedDate->format('Y-m-d H:i:s'),
                                'bulan' => (int) $publishedDate->format('n'),
                                'tanggal' => (int) $publishedDate->format('j'),
                                'tahun' => (int) $publishedDate->format('Y'),
                                'jam' => $publishedDate->format('H'),
                                'menit' => $publishedDate->format('i'),
                                'featured_image' => $rep->thumbnail,
                                'featured_image_url' => $featuredImg,
                            ]);
                        @endphp
                        <tr id="report-row-{{ $rep->id }}">
                            <!-- Judul Laporan + Aksi dropdown saat hover -->
                            <td class="col-judul">
                                <div class="author-title-block">
                                    <div class="author-title-row">
                                        <a href="{{ route('author.lhkpn.edit', $rep->id) }}" class="author-article-title">
                                            {{ $rep->title }}
                                        </a>
                                    </div>
                                    <div class="author-row-actions">
                                        <a href="{{ route('author.lhkpn.edit', $rep->id) }}">Edit Laporan</a>
                                        <span class="author-row-action-sep">|</span>
                                        <a href="javascript:void(0)" onclick='openEditModal({!! $editPayload !!})'>Edit Cepat Laporan</a>
                                        <span class="author-row-action-sep">|</span>
                                        <a href="{{ route('author.lhkpn.preview.saved', $rep) }}">Lihat</a>
                                        <span class="author-row-action-sep">|</span>
                                        <button type="button" onclick="bukaModalDuplikasi({{ $rep->id }}, {{ json_encode($rep->title) }})">Duplikasi</button>
                                        <span class="author-row-action-sep">|</span>
                                        <button type="button" class="action-danger" onclick="bukaModalHapusLaporan({{ $rep->id }}, {{ json_encode($rep->title) }})">Hapus Laporan</button>
                                    </div>
                                </div>
                            </td>

                            <!-- Diunggah Oleh -->
                            <td class="col-author">
                                <span class="author-name-text">{{ $rep->user->name ?? 'Author BNNK' }}</span>
                            </td>

                            <!-- Kategori / Tag -->
                            <td class="col-kategori">
                                <div class="author-category-list">
                                    @forelse($tagList as $idx => $tag)
                                        <span class="author-category-badge cat-{{ ($idx % 10) + 1 }}">{{ $tag }}</span>
                                    @empty
                                        <span class="author-category-badge cat-1">Pengadaan Barang dan Jasa</span>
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

                            <!-- Gambar Unggulan -->
                            <td class="col-gambar">
                                <div class="author-thumb-wrapper" onclick="openMediaPreview('{{ $featuredImg }}', '{{ addslashes($rep->title) }}')">
                                    <img 
                                        src="{{ $featuredImg }}" 
                                        alt="{{ $rep->title }}" 
                                        class="author-thumb-img"
                                        loading="lazy"
                                    >
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="author-empty-cell">
                                <i class="fa-regular fa-file-lines"></i>
                                <span>Tidak ada postingan LHKPN yang cocok dengan kriteria saringan.</span>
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
</div>

<!-- =========================================================================
     MODAL EDIT CEPAT POSTINGAN LHKPN
========================================================================= -->
<div id="modalEditCepat" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card author-quick-edit-modal">
        <!-- Header Modal -->
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Edit Cepat Laporan LHKPN
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="closeEditModal()" aria-label="Tutup">&times;</button>
        </div>

        <!-- Body Form Modal -->
        <form id="formEditCepat" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="admin-modal-body author-quick-edit-body">
                <div class="author-quick-edit-grid">
                    <!-- Kolom Kiri: Judul, Slug, Tag/Kategori -->
                    <div class="author-quick-edit-col">
                        <div class="author-field-group">
                            <label for="edit_title" class="author-field-label">Judul Laporan LHKPN <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="edit_title" class="author-text-input" required>
                        </div>

                        <div class="author-field-group">
                            <label for="edit_slug" class="author-field-label">Slug / Tautan Permanen</label>
                            <input type="text" name="slug" id="edit_slug" class="author-text-input">
                        </div>

                        <div class="author-field-group">
                            <label for="edit_tags" class="author-field-label">Kategori / Tag (pisahkan dengan koma)</label>
                            <input type="text" name="tags" id="edit_tags" class="author-text-input" placeholder="Pengadaan Barang dan Jasa, Tahap Pemilihan">
                        </div>
                    </div>

                    <!-- Kolom Kanan: Status & Waktu Terbit -->
                    <div class="author-quick-edit-col">
                        <div class="author-field-group">
                            <label for="edit_status" class="author-field-label">Status Postingan</label>
                            <div class="author-select-wrapper w-100">
                                <select name="action" id="edit_status" class="author-select w-100">
                                    <option value="publish">Terbitkan</option>
                                    <option value="draft">Draf</option>
                                </select>
                                <i class="fa-solid fa-chevron-down author-select-icon"></i>
                            </div>
                        </div>

                        <div class="author-field-group">
                            <label class="author-field-label">Waktu Diterbitkan</label>
                            <div class="author-datetime-grid">
                                <input type="number" name="tanggal" id="edit_tgl" min="1" max="31" class="author-datetime-input" placeholder="Tgl">
                                <div class="author-select-wrapper">
                                    <select name="bulan" id="edit_bln" class="author-select">
                                        @foreach($bulanList as $k => $v)
                                            <option value="{{ $k }}">{{ $v }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fa-solid fa-chevron-down author-select-icon"></i>
                                </div>
                                <input type="number" name="tahun" id="edit_thn" min="2020" max="2035" class="author-datetime-input" placeholder="Tahun">
                                <input type="number" name="jam" id="edit_jam" min="0" max="23" class="author-datetime-input" placeholder="Jam">
                                <span class="datetime-colon">:</span>
                                <input type="number" name="menit" id="edit_menit" min="0" max="59" class="author-datetime-input" placeholder="Mnt">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL DUPLIKASI POSTINGAN LHKPN
========================================================================= -->
<div id="modalDuplikasiLaporan" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card author-confirm-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-copy me-2 text-primary"></i> Duplikasi Laporan LHKPN
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="tutupModalDuplikasi()" aria-label="Tutup">&times;</button>
        </div>
        <form id="formDuplikasiLaporan" method="POST" action="">
            @csrf
            <div class="admin-modal-body text-start">
                <p>Apakah Anda yakin ingin menduplikasi laporan LHKPN ini?</p>
                <p class="fw-bold text-dark mt-2" id="duplikasiNamaLaporan"></p>
                <p class="text-muted small mt-2">Salinan akan dibuat dalam status <strong>Draf</strong>.</p>
            </div>
            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" onclick="tutupModalDuplikasi()">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue">Ya, Duplikasi</button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL HAPUS POSTINGAN LHKPN
========================================================================= -->
<div id="modalHapusLaporan" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card author-confirm-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i> Hapus Laporan LHKPN
            </h3>
            <button type="button" class="admin-modal-close-btn" onclick="tutupModalHapusLaporan()" aria-label="Tutup">&times;</button>
        </div>
        <form id="formHapusLaporan" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body text-start">
                <p>Apakah Anda yakin ingin menghapus laporan LHKPN ini secara permanen?</p>
                <p class="fw-bold text-danger mt-2" id="hapusNamaLaporan"></p>
                <p class="text-muted small mt-2">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" onclick="tutupModalHapusLaporan()">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya, Hapus Laporan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pratinjau Gambar -->
<div id="modalPratinjauGambar" class="admin-modal-backdrop" style="display: none;" onclick="tutupPratinjauGambar(event)">
    <div class="admin-modal-card" style="max-width: 720px; padding: 12px; background: #ffffff;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <h4 id="pratinjauGambarJudul" style="font-size: 14px; font-weight: 600; margin: 0; color: #1e293b;"></h4>
            <button type="button" class="admin-modal-close-btn" onclick="document.getElementById('modalPratinjauGambar').style.display='none'">&times;</button>
        </div>
        <img id="pratinjauGambarSrc" src="" alt="Pratinjau" style="width: 100%; height: auto; border-radius: 4px;">
    </div>
</div>

@endsection

@section('scripts')
<script>
    function openEditModal(payload) {
        document.getElementById('formEditCepat').action = '/author/lhkpn/' + payload.id;
        document.getElementById('edit_title').value = payload.title || '';
        document.getElementById('edit_slug').value = payload.slug || '';
        document.getElementById('edit_tags').value = payload.tags || '';
        document.getElementById('edit_status').value = payload.status === 'published' ? 'publish' : 'draft';
        document.getElementById('edit_tgl').value = payload.tanggal || '';
        document.getElementById('edit_bln').value = payload.bulan || 1;
        document.getElementById('edit_thn').value = payload.tahun || '';
        document.getElementById('edit_jam').value = payload.jam || '';
        document.getElementById('edit_menit').value = payload.menit || '';
        document.getElementById('modalEditCepat').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('modalEditCepat').style.display = 'none';
    }

    function bukaModalDuplikasi(id, title) {
        document.getElementById('formDuplikasiLaporan').action = '/author/lhkpn/' + id + '/duplicate';
        document.getElementById('duplikasiNamaLaporan').innerText = title;
        document.getElementById('modalDuplikasiLaporan').style.display = 'flex';
    }

    function tutupModalDuplikasi() {
        document.getElementById('modalDuplikasiLaporan').style.display = 'none';
    }

    function bukaModalHapusLaporan(id, title) {
        document.getElementById('formHapusLaporan').action = '/author/lhkpn/' + id;
        document.getElementById('hapusNamaLaporan').innerText = title;
        document.getElementById('modalHapusLaporan').style.display = 'flex';
    }

    function tutupModalHapusLaporan() {
        document.getElementById('modalHapusLaporan').style.display = 'none';
    }

    function openMediaPreview(src, title) {
        document.getElementById('pratinjauGambarSrc').src = src;
        document.getElementById('pratinjauGambarJudul').innerText = title;
        document.getElementById('modalPratinjauGambar').style.display = 'flex';
    }

    function tutupPratinjauGambar(e) {
        if (e.target.id === 'modalPratinjauGambar') {
            document.getElementById('modalPratinjauGambar').style.display = 'none';
        }
    }

    /**
     * Custom Scrollpad tabel (Sama persis dengan Dashboard Admin dan Editor)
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
            const trackH = track.clientHeight;
            const thumbH = thumb.clientHeight;
            const scrollableTrackHeight = trackH - thumbH;
            if (scrollableTrackHeight <= 0) return;

            const scrollRatio = (e.clientY - startY) / scrollableTrackHeight;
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
</script>
@endsection
