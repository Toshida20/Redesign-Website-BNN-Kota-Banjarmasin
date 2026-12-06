@extends('layouts.admin')

@section('title', 'Laporan Kontak BNN Kota Banjarmasin - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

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

                {{-- Paginasi standar author --}}
                <div class="author-pagination-wrapper">
                    <span class="author-page-count">{{ $contacts->total() }} Pesan</span>

                    <a href="{{ $contacts->onFirstPage() ? 'javascript:void(0)' : $contacts->url(1) }}" class="author-page-btn {{ $contacts->onFirstPage() ? 'disabled' : '' }}" title="Halaman Pertama">&laquo;</a>
                    <a href="{{ $contacts->previousPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ $contacts->onFirstPage() ? 'disabled' : '' }}" title="Halaman Sebelumnya">&lsaquo;</a>

                    <span class="author-page-indicator">
                        <input type="text" value="{{ $contacts->currentPage() }}" class="author-page-num" readonly>
                        <span class="author-page-total">dari {{ max(1, $contacts->lastPage()) }}</span>
                    </span>

                    <a href="{{ $contacts->nextPageUrl() ?? 'javascript:void(0)' }}" class="author-page-btn {{ !$contacts->hasMorePages() ? 'disabled' : '' }}" title="Halaman Selanjutnya">&rsaquo;</a>
                    <a href="{{ $contacts->hasMorePages() ? $contacts->url($contacts->lastPage()) : 'javascript:void(0)' }}" class="author-page-btn {{ !$contacts->hasMorePages() ? 'disabled' : '' }}" title="Halaman Terakhir">&raquo;</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card dengan Scrollpad Vertikal (standar tabel author) --}}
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
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @forelse($contacts as $item)
                            <tr data-timestamp="{{ $item->raw_timestamp ?? 0 }}">
                                <td class="cell-kontak-nama">
                                    <div class="author-title-block">
                                        <span class="admin-cell-title">{{ $item->name }}</span>
                                        <div class="author-row-actions">
                                            <a href="mailto:{{ $item->email }}?subject={{ rawurlencode('Balasan: ' . $item->subyek) }}">Balas Email</a>
                                            <span class="author-row-action-sep">|</span>
                                            <button type="button"
                                                    class="btn-delete-kontak action-danger"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name }}"
                                                    data-subyek="{{ $item->subyek }}">Hapus Pesan</button>
                                        </div>
                                    </div>
                                </td>
                                <td class="cell-kontak-email">{{ $item->email }}</td>
                                <td class="cell-kontak-subyek">{{ $item->subyek }}</td>
                                <td class="cell-kontak-pesan">{{ $item->pesan }}</td>
                                <td class="cell-kontak-date">{{ $item->formatted_date }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="author-empty-cell">
                                    <i class="fa-regular fa-envelope"></i>
                                    <span>Tidak ada data pesan kontak yang cocok dengan kriteria pencarian / filter.</span>
                                </td>
                            </tr>
                        @endforelse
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
                <p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus pesan kontak ini?</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusKontak">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya</button>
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
