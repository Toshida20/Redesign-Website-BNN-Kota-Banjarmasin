@extends('layouts.admin')

@section('title', 'Kelola Akun Petugas - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

    @if(session('success'))
        <div class="admin-alert admin-alert-success mb-3">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="admin-alert-close">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="admin-alert admin-alert-error mb-3">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
            <button type="button" class="admin-alert-close">&times;</button>
        </div>
    @endif

    <div class="admin-header-controls">
        <form action="{{ route('admin.dashboard') }}" method="GET" id="filter-petugas-form" class="w-100">
            
            <input type="hidden" name="order" id="sort-order-input" value="{{ $sortOrder }}">

            <div class="admin-controls-top-row">
                <h1 class="admin-page-heading">Kelola Akun Petugas</h1>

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
                        <select name="role" id="role-select" class="admin-select">
                            <option value="Semua Akun Petugas" {{ $selectedRole === 'Semua Akun Petugas' || $selectedRole === 'all' ? 'selected' : '' }}>Semua Akun Petugas</option>
                            <option value="admin" {{ strtolower($selectedRole) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="editor" {{ strtolower($selectedRole) === 'editor' ? 'selected' : '' }}>Editor</option>
                            <option value="author" {{ strtolower($selectedRole) === 'author' ? 'selected' : '' }}>Author</option>
                        </select>
                    </div>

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

                <button type="button" class="admin-add-account-btn" id="btnTambahAkun">
                    <span class="admin-btn-text">Tambah Akun Petugas</span>
                    <span class="admin-btn-plus">+</span>
                </button>
            </div>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-layout-wrapper">
            <div class="admin-table-scroll-viewport" id="tableScrollViewport">
                <table class="admin-data-table" id="adminDataTable">
                    <thead>
                        <tr>
                            <th class="col-nama">Nama</th>
                            <th class="col-email">Alamat Email</th>
                            <th class="col-role">Role</th>
                            <th class="col-date">
                                <div class="th-sort-wrapper" id="thSortWrapper" title="Klik untuk mengurutkan (Terlama / Terbaru)">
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
                            <th class="col-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyContent">
                        @php $rowIndex = 0; @endphp
                        @forelse($users as $user)
                            <tr class="{{ $rowIndex % 2 === 0 ? 'row-odd' : 'row-even' }}" data-timestamp="{{ $user->raw_timestamp ?? 0 }}">
                                <td class="cell-nama">{{ $user->name }}</td>
                                <td class="cell-email">{{ $user->email }}</td>
                                <td class="cell-role">{{ ucfirst($user->role->name ?? 'Staff') }}</td>
                                <td class="cell-date">{{ $user->formatted_created_at ?? $user->created_at->format('d F Y') }}</td>
                                <td class="cell-aksi">
                                    <button type="button" 
                                            class="admin-action-btn btn-edit" 
                                            title="Edit Akun"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-user-email="{{ $user->email }}"
                                            data-user-role="{{ strtolower($user->role->name ?? 'author') }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button type="button" 
                                            class="admin-action-btn btn-delete" 
                                            title="Hapus Akun"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @empty
                            <tr class="row-odd">
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Tidak ada akun petugas yang cocok dengan kriteria pencarian / filter.
                                </td>
                            </tr>
                            @php $rowIndex++; @endphp
                        @endforelse

                        {{-- Baris Filler Zebra Striping untuk Menjaga Kerapian Tampilan Persis Sesuai Mockup (Total 8 Baris) --}}
                        @for($i = $rowIndex; $i < max(8, $rowIndex + 4); $i++)
                            <tr class="filler-row {{ $i % 2 === 0 ? 'row-odd' : 'row-even' }}">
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

<!-- MODAL TAMBAH AKUN PETUGAS -->
<div id="modalTambahAkun" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-user-plus me-2 text-success"></i> Tambah Akun Petugas
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalTambahAkun">&times;</button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="admin-modal-body">
                <div class="admin-form-group">
                    <label for="create_name" class="admin-form-label">Nama Petugas</label>
                    <input type="text" name="name" id="create_name" class="admin-form-input" required placeholder="Contoh: Author BNNK">
                </div>

                <div class="admin-form-group">
                    <label for="create_email" class="admin-form-label">Alamat Email</label>
                    <input type="email" name="email" id="create_email" class="admin-form-input" required placeholder="Contoh: authorbnnk@gmail.com">
                </div>

                <div class="admin-form-group">
                    <label for="create_role" class="admin-form-label">Role Akun</label>
                    <select name="role" id="create_role" class="admin-form-select" required>
                        <option value="admin">Admin</option>
                        <option value="editor">Editor</option>
                        <option value="author" selected>Author</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label for="create_password" class="admin-form-label">Kata Sandi (Password)</label>
                    <input type="password" name="password" id="create_password" class="admin-form-input" required minlength="8" placeholder="Minimal 8 karakter">
                </div>

                <div class="admin-form-group">
                    <label for="create_password_confirmation" class="admin-form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="create_password_confirmation" class="admin-form-input" required minlength="8" placeholder="Ulangi kata sandi">
                </div>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalTambahAkun">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-green">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT AKUN PETUGAS -->
<div id="modalEditAkun" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Edit Akun Petugas
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalEditAkun">&times;</button>
        </div>

        <form id="formEditAkun" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="admin-modal-body">
                <div class="admin-form-group">
                    <label for="edit_name" class="admin-form-label">Nama Petugas</label>
                    <input type="text" name="name" id="edit_name" class="admin-form-input" required>
                </div>

                <div class="admin-form-group">
                    <label for="edit_email" class="admin-form-label">Alamat Email</label>
                    <input type="email" name="email" id="edit_email" class="admin-form-input" required>
                </div>

                <div class="admin-form-group">
                    <label for="edit_role" class="admin-form-label">Role Akun</label>
                    <select name="role" id="edit_role" class="admin-form-select" required>
                        <option value="admin">Admin</option>
                        <option value="editor">Editor</option>
                        <option value="author">Author</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label for="edit_password" class="admin-form-label">Ganti Kata Sandi (Opsional)</label>
                    <input type="password" name="password" id="edit_password" class="admin-form-input" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>

                <div class="admin-form-group">
                    <label for="edit_password_confirmation" class="admin-form-label">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" id="edit_password_confirmation" class="admin-form-input" minlength="8" placeholder="Ulangi kata sandi baru">
                </div>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalEditAkun">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-blue">Perbarui Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL HAPUS AKUN PETUGAS -->
<div id="modalHapusAkun" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-card admin-modal-card-sm">
        <div class="admin-modal-header border-0 pb-0">
            <h3 class="admin-modal-title text-danger">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus Akun Petugas
            </h3>
            <button type="button" class="admin-modal-close-btn" data-modal-close="modalHapusAkun">&times;</button>
        </div>

        <form id="formHapusAkun" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="admin-modal-body py-3">
                <p class="text-secondary mb-1">Apakah Anda yakin ingin menghapus akun petugas berikut?</p>
                <p class="fw-bold text-dark fs-5 mb-0" id="hapus_user_name">-</p>
                <p class="text-muted small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-modal-close="modalHapusAkun">Batal</button>
                <button type="submit" class="admin-modal-btn btn-primary-red">Ya, Hapus Akun</button>
            </div>
        </form>
    </div>
</div>

@endsection
