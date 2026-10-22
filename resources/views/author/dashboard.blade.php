@extends('layouts.master')

@section('title', 'Halaman Staff - BNN Kota Banjarmasin')

@section('content')
<div class="container py-5" style="margin-top: 80px; min-height: 70vh;">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-user-shield fa-2x"></i>
                    </div>
                </div>

                <h1 class="fw-bold text-dark mb-2">ini halaman staff</h1>
                <p class="text-muted mb-4">
                    Selamat datang di panel internal BNN Kota Banjarmasin. Fitur autentikasi telah berhasil terhubung.
                </p>

                <!-- Informasi Akun yang Sedang Login -->
                <div class="p-3 bg-light rounded-3 mb-4 text-start mx-auto" style="max-width: 480px;">
                    <div class="d-flex align-items-center gap-3">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset(Auth::user()->avatar) }}" alt="Avatar" class="rounded-circle object-fit-cover" width="54" height="54">
                        @else
                            <img src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Avatar" class="rounded-circle object-fit-cover" width="54" height="54">
                        @endif
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h5>
                            <div class="text-muted small mb-1">{{ Auth::user()->email }}</div>
                            <span class="badge bg-primary px-3 py-1 text-uppercase" style="letter-spacing: 0.5px;">
                                Role: {{ Auth::user()->role->name ?? 'Staff' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="fa-solid fa-arrow-left me-1"></i> Ke Beranda
                    </a>
                    <form action="{{ route('masuk.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger px-4 py-2">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar (Logout)
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
