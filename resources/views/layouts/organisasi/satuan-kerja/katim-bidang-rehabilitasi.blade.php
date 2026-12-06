@extends('layouts.master')

@section('title', 'Katim Bidang Rehabilitasi - BNN Kota Banjarmasin')

@section('content')
@php
    $mSatker = \App\Models\OrganizationMember::where('kode', 'satker-rehabilitasi')->first();
@endphp

<div class="container mt-5 mb-5" style="padding-top: 40px;">

    @include('layouts.main.navigation-bar.main-media-social-no-title')

    <div class="profil-wrapper">

        <nav class="profil-sidebar" aria-label="Navigasi informasi profil">

            <button type="button"
                class="btn-menu active"
                data-target="profil"
                aria-controls="profil"
                aria-selected="true">
                <i class="fa-regular fa-file-lines"></i>
                <span>Profil</span>
            </button>

            <button type="button"
                class="btn-menu"
                data-target="tugas-fungsi"
                aria-controls="tugas-fungsi"
                aria-selected="false">
                <i class="fa-regular fa-lightbulb"></i>
                <span>Tugas dan Fungsi</span>
            </button>

            <button type="button"
                class="btn-menu"
                data-target="struktur"
                aria-controls="struktur"
                aria-selected="false">
                <i class="fa-solid fa-gear"></i>
                <span>Struktur Bidang</span>
            </button>

        </nav>

        <main class="profil-content">

            <section id="profil" class="profil-panel active" aria-hidden="false">

                <div class="information-header-title">
                    <h1>Katim Bidang Rehabilitasi</h1>
                    <div class="hero-line-long"></div>
                </div>

                <div class="content-sejarah mt-4">
                    
                    <img src="{{ asset($mSatker->foto ?? 'images/team-member-default.jpg') }}" class="information-profile-picture d-block mx-auto" alt="Foto Katim Rehabilitasi">
                    
                    <h2 class="profil-person-name">{{ $mSatker->nama ?? 'Eka Fitriana Y.S.R., S.E.' }}</h2>
                    <h5 class="profil-person-position">{{ $mSatker->jabatan ?? 'Katim Rehabilitasi' }}</h5>

                    <p class="mb-0" style="text-align: justify; margin-top: 20px;">{{ $mSatker->deskripsi ?? 'Kepala Tim Bidang Rehabilitasi Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang rehabilitasi, meliputi kegiatan asesmen, perencanaan terapi dan rehabilitasi, penyelenggaraan rehabilitasi rawat jalan, penguatan lembaga rehabilitasi, serta pascarehabilitasi bagi penyalah guna dan/atau pecandu narkotika dalam wilayah BNNK/Kota. Seksi Rehabilitasi berperan dalam pemulihan korban penyalahgunaan narkoba melalui layanan konseling, terapi medis dan sosial, pembinaan lanjutan, serta pendampingan reintegrasi sosial agar mantan penyalah guna dapat kembali produktif dan diterima di tengah masyarakat.' }}</p>
                
                </div>
            </section>

            <section id="tugas-fungsi" class="profil-panel" aria-hidden="true" hidden>

                <div class="information-header-title">
                    <h1>Tugas dan Fungsi Katim Bidang Rehabilitasi</h1>
                </div>

                <div class="content-sejarah mt-4 text-center">
                    <h3 class="fw-bold mb-4" style="color: #444;">Tugas</h3>
                    <p style="text-align: justify; margin-bottom: 30px;">
                        Seksi Rehabilitasi mempunyai tugas melaksanakan kebijakan teknis P4GN di bidang rehabilitasi dalam wilayah Kota Banjarmasin, meliputi kegiatan asesmen, perencanaan terapi, penyelenggaraan rehabilitasi medis dan sosial, serta pembinaan lanjutan (pascarehabilitasi) bagi penyalah guna dan/atau pecandu narkotika.
                    </p>

                    <h3 class="fw-bold mb-4" style="color: #444;">Fungsi</h3>
                    <p style="text-align: left;">
                        Dalam melaksanakan tugas, Seksi Rehabilitasi menyelenggarakan fungsi:
                    </p>

                    <ul class="mb-0" style="text-align: left; padding-left: 20px;">
                        <li>Pelaksanaan asesmen penyalah guna dan/atau pecandu narkotika yang meliputi asesmen medis dan asesmen sosial;</li>
                        <li>Pelaksanaan perencanaan terapi dan rehabilitasi bagi penyalah guna dan/atau pecandu narkotika;</li>
                        <li>Penyelenggaraan rehabilitasi rawat jalan bagi penyalah guna dan/atau pecandu narkotika;</li>
                        <li>Pelaksanaan layanan konseling, terapi individu, dan terapi kelompok;</li>
                        <li>Pelaksanaan penguatan lembaga rehabilitasi instansi pemerintah dan komponen masyarakat;</li>
                        <li>Pelaksanaan pembinaan lanjutan (pascarehabilitasi) dan pendampingan reintegrasi sosial;</li>
                        <li>Pelaksanaan koordinasi dengan instansi terkait dan lembaga rehabilitasi dalam penyelenggaraan program rehabilitasi;</li>
                        <li>Pelaksanaan pemantauan dan evaluasi terhadap perkembangan pemulihan klien rehabilitasi;</li>
                        <li>Pelaksanaan penyusunan laporan dan evaluasi kegiatan rehabilitasi.</li>
                    </ul>
                </div>
            </section>

            <section id="struktur" class="profil-panel" aria-hidden="true" hidden>

                <div class="information-header-title">
                    <h1>Struktur Bidang Rehabilitasi</h1>
                </div>

                <div class="content-sejarah mt-4 text-center">

                    <img src="{{ asset($mSatker->gambar_struktur ?? 'images/organisasi/satuan-kerja/Struktur Seksi REHABILITASI.png') }}" class="struktur-bidang-picture d-block mx-auto mb-0" alt="Foto Katim Rehabilitasi">

                </div>
            </section>
        </main>
    </div>

    @include('layouts.organisasi.satuan-kerja.berita-terbaru', ['satker' => 'rehab'])
</div>

@endsection