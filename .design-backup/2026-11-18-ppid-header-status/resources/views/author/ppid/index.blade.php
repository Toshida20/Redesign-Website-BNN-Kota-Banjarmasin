@extends('layouts.author')

@section('title', 'Semua Postingan PPID - Dashboard Author BNN Kota Banjarmasin')

@section('content')
<div class="author-dashboard-wrapper">

    <!-- Notifikasi mengambang: mengikuti sistem alert tanggapan berita -->
    @if(session('success') || session('error') || $errors->any())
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
                @if($errors->any())
                    <div class="notif-flash notif-gagal" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Header Section: Title & Search -->
    <div class="author-header-row">
        <h1 class="author-page-title">Semua Postingan PPID</h1>

        <form action="{{ route('author.ppid.index') }}" method="GET" class="author-search-form">
            @if(request('kategori')) <input type="hidden" name="kategori" value="{{ request('kategori') }}"> @endif
            @if(request('tanggal')) <input type="hidden" name="tanggal" value="{{ request('tanggal') }}"> @endif
            @if(request('bulan')) <input type="hidden" name="bulan" value="{{ request('bulan') }}"> @endif
            @if(request('tahun')) <input type="hidden" name="tahun" value="{{ request('tahun') }}"> @endif
            @if($sortOrder) <input type="hidden" name="order" value="{{ $sortOrder }}"> @endif

            <input 
                type="text" 
                name="search" 
                value="{{ $searchTerm }}" 
                placeholder="Ketik kategori yang ingin anda cari"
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
        <form action="{{ route('author.ppid.index') }}" method="GET" class="author-filter-form">
            @if($searchTerm)
                <input type="hidden" name="search" value="{{ $searchTerm }}">
            @endif

            @if($sortOrder) <input type="hidden" name="order" value="{{ $sortOrder }}"> @endif
            <div class="author-select-wrapper">
                <select name="kategori" class="author-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$selectedKategori === (string)$cat->id ? 'selected' : '' }}>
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

        <div class="author-pagination-wrapper">
            <span class="author-page-count">{{ $rows->count() }} Kategori PPID</span>
        </div>
    </div>

    <!-- Table Container Card -->
    <div class="author-table-card">
        <div class="author-table-layout-wrapper">
            <div class="author-table-scroll-viewport" id="authorTableScrollViewport">
                <table class="author-table author-table-ppid">
                <thead>
                    <tr>
                        <th class="col-judul">Menu PPID</th>
                        <th class="col-kategori">Kategori</th>
                        <th class="col-tanggal">
                            <div class="th-sort-wrapper" title="Urutkan berdasarkan Tanggal">
                                <span class="th-sort-label">Diperbaharui sejak</span>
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
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $cat)
                        @php
                            $report = $cat->report;
                            $terisi = $report?->isiTerisi() ?? false;
                        @endphp
                        <tr id="category-row-{{ $cat->id }}">
                            <td class="col-judul">
                                <div class="author-title-block">
                                    <div class="author-title-row">
                                        <a href="{{ route('author.ppid.edit', $cat) }}" class="author-article-title">{{ $cat->name }}</a>
                                        @if($terisi)
                                            <span class="catatan-baru-badge badge-diedit" title="Isi kategori ini sudah terisi">
                                                <span class="catatan-baru-teks">Baru saja diedit</span>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="author-row-actions">
                                        <a href="{{ route('author.ppid.edit', $cat) }}">Edit Isi</a>
                                        <span class="author-row-action-sep">|</span>
                                        <a href="{{ route('author.ppid.category.preview', $cat) }}">Lihat</a>
                                    </div>
                                </div>
                            </td>
                            <td class="col-kategori">
                                <div class="author-category-list">
                                    <span class="author-category-badge cat-{{ (($cat->id - 1) % 10) + 1 }}">{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td class="col-tanggal">
                                <div class="author-date-block">
                                    <span class="author-status-pill {{ $terisi ? 'is-terbit' : 'is-draf' }}">{{ $terisi ? 'Diterbitkan' : 'Kosong' }}</span>
                                    <span class="author-time-line">{{ $report?->updated_at ? $report->updated_at->translatedFormat('j M Y') . ' · ' . $report->updated_at->format('H:i') . ' WITA' : 'Belum pernah diedit' }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="author-empty-cell">
                                <i class="fa-regular fa-file-lines"></i>
                                <span>Tidak ada kategori PPID yang cocok dengan kriteria saringan.</span>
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

@endsection

@section('scripts')
<script>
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
</script>
@endsection
