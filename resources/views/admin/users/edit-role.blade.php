@extends('layouts.admin')

@section('title', 'Edit Akun Petugas - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="admin-page-heading mb-1">Edit Akun Petugas</h1>
            <p class="text-muted small mb-0">Perbarui identitas, hak akses/role, atau kata sandi petugas internal BNN.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Akun
        </a>
    </div>

    @if($errors->any())
        <div class="admin-alert admin-alert-error mb-4">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 p-4" style="max-width: 650px; background: #ffffff;">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="admin-form-label">Nama Petugas</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="admin-form-input" required>
            </div>

            <div class="mb-3">
                <label for="email" class="admin-form-label">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="admin-form-input" required>
            </div>

            <div class="mb-3">
                <label for="role" class="admin-form-label">Role Akun</label>
                <select name="role" id="role" class="admin-form-select" required>
                    <option value="admin" {{ old('role', strtolower($user->role->name ?? '')) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="editor" {{ old('role', strtolower($user->role->name ?? '')) === 'editor' ? 'selected' : '' }}>Editor</option>
                    <option value="author" {{ old('role', strtolower($user->role->name ?? '')) === 'author' ? 'selected' : '' }}>Author</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="password" class="admin-form-label">Ganti Kata Sandi (Opsional)</label>
                <input type="password" name="password" id="password" class="admin-form-input" minlength="8" placeholder="Kosongkan bila tidak ingin mengganti password">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="admin-form-label">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="admin-form-input" minlength="8" placeholder="Ulangi kata sandi baru">
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.dashboard') }}" class="admin-modal-btn btn-secondary">Batal</a>
                <button type="submit" class="admin-modal-btn btn-primary-blue">Perbarui Data Petugas</button>
            </div>
        </form>
    </div>
</div>
@endsection
