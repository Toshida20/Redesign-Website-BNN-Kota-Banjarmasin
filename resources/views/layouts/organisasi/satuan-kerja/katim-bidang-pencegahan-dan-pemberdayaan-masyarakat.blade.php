@extends('layouts.master')

@section('title', 'Katim Bidang Pencegahan dan Pemberdayaan Masyarakat - BNN Kota Banjarmasin')

@section('content')
@php
    $mSatker = \App\Models\OrganizationMember::where('kode', 'satker-p2m')->first();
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
                    <h2>Katim Bidang Pencegahan dan Pemberdayaan Masyarakat (P2M)</h2>
                    <div class="hero-line-long"></div>
                </div>

                <div class="content-sejarah mt-4">
                    
                    <img src="{{ asset($mSatker->foto ?? 'images/team-member-default.jpg') }}" class="information-profile-picture d-block mx-auto" alt="Foto Katim P2M">
                    
                    <h2 class="profil-person-name">{{ $mSatker->nama ?? 'Farida Apriana, SKM.' }}</h2>
                    <h5 class="profil-person-position">{{ $mSatker->jabatan ?? 'Katim Pencegahan dan Pemberdayaan Masyarakat (P2M)' }}</h5>

                    <p class="mb-0" style="text-align: justify; margin-top: 20px;">{{ $mSatker->deskripsi ?? 'Kepala Tim Bidang Pencegahan dan Pemberdayaan Masyarakat (P2M) Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang pencegahan, meliputi kegiatan diseminasi informasi, advokasi, dan pemberdayaan masyarakat secara alternatif melalui peran serta masyarakat dalam wilayah BNNK/Kota. Seksi P2M berperan dalam upaya pencegahan penyalahgunaan dan peredaran gelap narkoba melalui sosialisasi bahaya narkoba kepada seluruh lapisan masyarakat, pembentukan dan pembinaan kader anti narkoba, serta penguatan ketahanan masyarakat agar terhindar dari ancaman penyalahgunaan narkotika.' }}</p>
                
                </div>
            </section>

            <section id="tugas-fungsi" class="profil-panel" aria-hidden="true" hidden>

                <div class="information-header-title">
                    <h1>Tugas dan Fungsi Katim Bidang P2M</h1>
                </div>

                <div class="content-sejarah mt-4 text-center">
                    <h3 class="fw-bold mb-4" style="color: #444;">Tugas</h3>
                    <p style="text-align: justify; margin-bottom: 30px;">
                        Seksi Pencegahan dan Pemberdayaan Masyarakat mempunyai tugas melaksanakan kebijakan teknis P4GN di bidang pencegahan dan pemberdayaan masyarakat dalam wilayah Kota Banjarmasin, meliputi kegiatan diseminasi informasi, advokasi, pemberdayaan alternatif, dan peningkatan peran serta masyarakat dalam upaya pencegahan penyalahgunaan dan peredaran gelap narkoba.
                    </p>

                    <h3 class="fw-bold mb-4" style="color: #444;">Fungsi</h3>
                    <p style="text-align: left;">
                        Dalam melaksanakan tugas, Seksi Pencegahan dan Pemberdayaan Masyarakat menyelenggarakan fungsi:
                    </p>

                    <ul class="mb-0" style="text-align: left; padding-left: 20px;">
                        <li>Pelaksanaan diseminasi informasi P4GN kepada masyarakat, instansi pemerintah, dan swasta;</li>
                        <li>Pelaksanaan advokasi P4GN di lingkungan pendidikan, pemerintahan, swasta, dan masyarakat;</li>
                        <li>Pelaksanaan sosialisasi bahaya penyalahgunaan narkoba melalui media cetak, elektronik, dan media sosial;</li>
                        <li>Pelaksanaan pemberdayaan masyarakat dan pemberdayaan alternatif melalui program pencegahan berbasis masyarakat;</li>
                        <li>Pelaksanaan pembentukan, pembinaan, dan pengembangan kader anti narkoba;</li>
                        <li>Pelaksanaan penguatan kelembagaan dan ketahanan keluarga dalam pencegahan penyalahgunaan narkoba;</li>
                        <li>Pelaksanaan koordinasi dan kerja sama dengan instansi terkait, organisasi masyarakat, dan lembaga swadaya masyarakat;</li>
                        <li>Pelaksanaan tes urine dan deteksi dini penyalahgunaan narkoba di lingkungan kerja dan masyarakat;</li>
                        <li>Pelaksanaan penyusunan laporan dan evaluasi kegiatan pencegahan dan pemberdayaan masyarakat.</li>
                    </ul>
                </div>
            </section>

            <section id="struktur" class="profil-panel" aria-hidden="true" hidden>

                <div class="information-header-title">
                    <h1>Struktur Bidang Pencegahan dan Pemberdayaan Masyarakat</h1>
                </div>

                <div class="content-sejarah mt-4 text-center">

                    <img src="{{ asset($mSatker->gambar_struktur ?? 'images/organisasi/satuan-kerja/Struktur-Seksi-P2M.png') }}" class="struktur-bidang-picture d-block mx-auto mb-0" alt="Foto Katim P2M">

                </div>
            </section>
        </main>
    </div>

    @include('layouts.organisasi.satuan-kerja.berita-terbaru', ['satker' => 'dayamas'])
</div>

@endsection