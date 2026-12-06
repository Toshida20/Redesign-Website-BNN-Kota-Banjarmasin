@extends('layouts.master')

@section('title', 'Katim Bidang Pemberantasan - BNN Kota Banjarmasin')

@section('content')
@php
    $mSatker = \App\Models\OrganizationMember::where('kode', 'satker-pemberantasan')->first();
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
                    <h1>Katim Bidang Pemberantasan</h1>
                    <div class="hero-line-long"></div>
                </div>

                <div class="content-sejarah mt-4">
                    
                    <img src="{{ asset($mSatker->foto ?? 'images/team-member-default.jpg') }}" class="information-profile-picture d-block mx-auto" alt="Foto Katim Pemberantasan">
                    
                    <h2 class="profil-person-name">{{ $mSatker->nama ?? 'Heru Cokro Gati S.' }}</h2>
                    <h5 class="profil-person-position">{{ $mSatker->jabatan ?? 'Katim Pemberantasan' }}</h5>

                    <p class="mb-0" style="text-align: justify; margin-top: 20px;">{{ $mSatker->deskripsi ?? 'Kepala Tim Bidang Pemberantasan Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang pemberantasan, meliputi kegiatan intelijen, penyelidikan, penyidikan, dan pengejaran terhadap jaringan peredaran gelap narkotika, psikotropika, prekursor, dan bahan adiktif lainnya dalam wilayah BNNK/Kota. Seksi Pemberantasan berperan dalam penegakan hukum tindak pidana narkotika melalui operasi interdiksi, pengungkapan kasus, pengawasan distribusi prekursor narkotika, serta pelaksanaan koordinasi dengan instansi penegak hukum terkait guna mewujudkan Indonesia bebas dari penyalahgunaan dan peredaran gelap narkoba.' }}</p>
                
                </div>
            </section>

            <section id="tugas-fungsi" class="profil-panel" aria-hidden="true" hidden>

                <div class="information-header-title">
                    <h1>Tugas dan Fungsi Katim Bidang Pemberantasan</h1>
                </div>

                <div class="content-sejarah mt-4 text-center">
                    <h3 class="fw-bold mb-4" style="color: #444;">Tugas</h3>
                    <p style="text-align: justify; margin-bottom: 30px;">
                        Seksi Pemberantasan mempunyai tugas melaksanakan kebijakan teknis P4GN di bidang pemberantasan dalam wilayah Kota Banjarmasin, meliputi kegiatan intelijen berbasis teknologi informasi, penyelidikan dan penyidikan tindak pidana narkotika, serta pengejaran dan penangkapan jaringan peredaran gelap narkoba.
                    </p>

                    <h3 class="fw-bold mb-4" style="color: #444;">Fungsi</h3>
                    <p style="text-align: left;">
                        Dalam melaksanakan tugas, Seksi Pemberantasan menyelenggarakan fungsi:
                    </p>

                    <ul class="mb-0" style="text-align: left; padding-left: 20px;">
                        <li>Pelaksanaan kegiatan intelijen berbasis teknologi informasi di bidang P4GN;</li>
                        <li>Pelaksanaan penyelidikan dan penyidikan penyalahgunaan dan peredaran gelap narkotika, psikotropika, prekursor, dan bahan adiktif lainnya;</li>
                        <li>Pelaksanaan pengejaran dan penangkapan terhadap jaringan sindikat peredaran gelap narkoba;</li>
                        <li>Pelaksanaan operasi interdiksi di wilayah perbatasan, bandara, pelabuhan, dan jalur distribusi;</li>
                        <li>Pelaksanaan pengawasan distribusi prekursor narkotika;</li>
                        <li>Pelaksanaan koordinasi dengan instansi penegak hukum terkait (Kepolisian, Kejaksaan, Bea Cukai, dan lembaga lainnya);</li>
                        <li>Pelaksanaan pengelolaan barang bukti dan laboratorium uji narkoba;</li>
                        <li>Pelaksanaan penyusunan laporan dan evaluasi kegiatan pemberantasan;</li>
                        <li>Pelaksanaan pemantauan dan analisis perkembangan jaringan peredaran gelap narkoba.</li>
                    </ul>
                </div>
            </section>

            <section id="struktur" class="profil-panel" aria-hidden="true" hidden>

                <div class="information-header-title">
                    <h1>Struktur Bidang Pemberantasan</h1>
                </div>

                <div class="content-sejarah mt-4 text-center">

                    <img src="{{ asset($mSatker->gambar_struktur ?? 'images/organisasi/satuan-kerja/Struktur Seksi PEMBERANTASAN.png') }}" class="struktur-bidang-picture d-block mx-auto mb-0" alt="Foto Katim Pemberantasan">

                </div>
            </section>
        </main>
    </div>

    @include('layouts.organisasi.satuan-kerja.berita-terbaru', ['satker' => 'berantas'])
</div>

@endsection