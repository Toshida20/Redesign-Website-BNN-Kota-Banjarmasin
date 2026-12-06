@extends('layouts.admin')

@section('title', 'Laporan Kontak BNN Kota Banjarmasin - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

    @if(session('success'))
        <div class="admin-alert admin-alert-success mb-3">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="admin-alert-close">&times;</button>
        </div>
    @endif

    <div class="admin-header-controls">
        <form action="{{ route('admin.layanan-kontak.index') }}" method="GET" id="filter-kontak-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">

            <div class="admin-controls-top-row">
                <h1 class="admin-page-heading">Laporan Kontak BNN Kota Banjarmasin</h1>

                <div class="admin-search-wrapper">
                    <input type="text" 
                           name="search" 
                           id="search-input"
                           value="{{ $searchTerm }}" 
                           placeholder="Ketik yang ingin anda cari" 
                           class="admin-search-input">
                    <button type="submit" class="admin-search-btn">
                        <span>Cari</span>
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </div>

            <div class="admin-controls-bottom-row">
                <div class="admin-filters-group">
                
                    <div class="admin-select-wrapper">
                        <select name="bulan" id="bulan-select" class="admin-select">
                            @foreach($bulanList as $num => $namaBulan)
                                <option value="{{ $num }}" {{ $selectedBulan === $num ? 'selected' : '' }}>{{ $namaBulan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-select-wrapper">
                        <select name="tahun" id="tahun-select" class="admin-select">
                            @for($y = 2024; $y <= 2027; $y++)
                                <option value="{{ $y }}" {{ $selectedTahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <button type="submit" class="admin-filter-btn">
                        Saring
                    </button>
                </div>

                {{-- Pagination Controls (Kanan Atas) Sesuai Mockup --}}
                <div class="admin-pagination-group">
                    <a href="{{ $contacts->url(1) }}" class="admin-page-nav-btn {{ $contacts->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $contacts->previousPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ $contacts->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>
                    
                    <div class="admin-page-current-box">{{ $contacts->currentPage() }}</div>
                    <span class="admin-page-total-label">dari {{ max(1, $contacts->lastPage()) }}</span>

                    <a href="{{ $contacts->nextPageUrl() ?? 'javascript:void(0)' }}" class="admin-page-nav-btn {{ !$contacts->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $contacts->url($contacts->lastPage()) }}" class="admin-page-nav-btn {{ !$contacts->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card dengan Dukungan Scrollpad Vertikal & Horizontal --}}
    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <table class="admin-data-table table-layanan-kontak" id="layananKontakTable">
                    <thead>
                        <tr>
                            <th class="col-kontak-nama">Nama</th>
                            <th class="col-kontak-email">Alamat Email</th>
                            <th class="col-kontak-subyek">Subyek</th>
                            <th class="col-kontak-pesan">Pesan</th>
                            <th class="col-kontak-date">
                                <div class="th-sort-wrapper" id="sortDateWrapper" title="Urutkan berdasarkan Tanggal (Terlama / Terbaru)">
                                    <span class="th-sort-label">Dibuat sejak</span>
                                    <div class="sort-arrows-group">
                                        <button type="button" 
                                                class="sort-arrow-btn sort-arrow-up {{ $sortOrder === 'asc' ? 'active' : '' }}" 
                                                data-sort-order="asc"
                                                title="Saring dari yang terlama">&#9650;</button>
                                        <button type="button" 
                                                class="sort-arrow-btn sort-arrow-down {{ $sortOrder === 'desc' ? 'active' : '' }}" 
                                                data-sort-order="desc"
                                                title="Saring dari yang terbaru">&#9660;</button>
                                    </div>
                                </div>
                            </th>
                            <th class="col-kontak-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @php $rowIndex = 0; @endphp
                        @forelse($contacts as $item)
                            <tr class="{{ $rowIndex % 2 === 0 ? 'row-odd' : 'row-even' }}" data-timestamp="{{ $item->raw_timestamp ?? 0 }}">
                                <td class="cell-kontak-nama">{{ $item->name }}</td>
                                <td class="cell-kontak-email">{{ $item->email }}</td>
                                <td class="cell-kontak-subyek">{{ $item->subyek }}</td>
                                <td class="cell-kontak-pesan">{{ $item->pesan }}</td>
                                <td class="cell-kontak-date">{{ $item->formatted_date }}</td>
                                <td class="cell-kontak-aksi">
                                    <button type="button" 
                                            class="admin-action-btn btn-delete btn-delete-kontak" 
                                            title="Hapus Pesan Kontak"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}"
                                            data-subyek="{{ $item->subyek }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                    <a href="mailto:{{ $item->email }}?subject={{ rawurlencode('Balasan: ' . $item->subyek) }}" 
                                       class="admin-action-btn btn-pink-mail" 
                                       title="Kirim Balasan Email ke {{ $item->email }}">
                                        <i class="fa-solid fa-envelope"></i>
                                    </a>
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @empty
                            <tr class="row-odd">
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada data pesan kontak yang cocok dengan kriteria pencarian / filter.
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @endforelse

                        {{-- Baris Filler Zebra Striping untuk Menjaga Kerapian Tampilan Sesuai Mockup --}}
                        @for($i = $rowIndex; $i < max(8, $rowIndex + 4); $i++)
                            <tr class="filler-row {{ $i % 2 === 0 ? 'row-odd' : 'row-even' }}">
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            {{-- Custom Vertical Scrollpad --}}
            <div class="admin-table-scrollpad" id="adminScrollpad">
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="scrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                <div class="scrollpad-track" id="scrollpadTrack">
                    <div class="scrollpad-thumb" id="scrollpadThumb"></div>
                </div>
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="scrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
            </div>
        </div>

        {{-- Custom Horizontal Scrollpad (Bawah) --}}
        <div class="admin-table-hscrollpad" id="adminHScrollpad">
            <button type="button" class="hscrollpad-arrow-btn hscrollpad-arrow-left" id="scrollLeftBtn" title="Geser ke Kiri">&#9664;</button>
            <div class="hscrollpad-track" id="hscrollpadTrack">
                <div class="hscrollpad-thumb" id="hscrollpadThumb"></div>
            </div>
            <button type="button" class="hscrollpad-arrow-btn hscrollpad-arrow-right" id="scrollRightBtn" title="Geser ke Kanan">&#9654;</button>
            <div class="hscrollpad-corner"></div>
        </div>
    </div>

</div>

<!-- MODAL HAPUS PESAN KONTAK -->
<div id="modalHapusKontak" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Pesan Kontak
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalHapusKontak">&times;</button>
        </div>

        <form id="formHapusKontak" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus pesan kontak dari:</p>
                <p class="fw-bold text-dark fs-6 mb-1" id="hapus_kontak_name">-</p>
                <p class="text-muted small mb-0" id="hapus_kontak_subyek">-</p>
                <p class="text-danger small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusKontak">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya, Hapus Pesan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tombol Hapus Pesan Kontak (Buka Modal)
        const modalHapus = document.getElementById('modalHapusKontak');
        const formHapus = document.getElementById('formHapusKontak');
        const nameText = document.getElementById('hapus_kontak_name');
        const subyekText = document.getElementById('hapus_kontak_subyek');

        document.querySelectorAll('.btn-delete-kontak').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const subyek = this.getAttribute('data-subyek');

                if (formHapus) {
                    formHapus.action = `/admin/layanan-kontak/${id}`;
                }
                if (nameText) nameText.textContent = name;
                if (subyekText) subyekText.textContent = subyek;
                if (modalHapus) modalHapus.style.display = 'flex';
            });
        });

        // Tutup Modal
        document.querySelectorAll('[data-modal-close]').forEach(btn => {
            btn.addEventListener('click', function () {
                const modalId = this.getAttribute('data-modal-close');
                const modal = document.getElementById(modalId);
                if (modal) modal.style.display = 'none';
            });
        });

        if (modalHapus) {
            modalHapus.addEventListener('click', function (e) {
                if (e.target === modalHapus) {
                    modalHapus.style.display = 'none';
                }
            });
        }

        // Pengurutan Tanggal (Asc/Desc)
        const sortOrderInput = document.getElementById('sort-order-input');
        const filterForm = document.getElementById('filter-kontak-form');

        document.querySelectorAll('.sort-arrow-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const order = this.getAttribute('data-sort-order');
                if (sortOrderInput && filterForm) {
                    sortOrderInput.value = order;
                    filterForm.submit();
                }
            });
        });

        // Inisialisasi awal Scrollpad
        const viewport = document.getElementById('tableScrollViewport');
        if (viewport) {
            viewport.dispatchEvent(new Event('scroll'));
        }
    });
</script>
@endsection
