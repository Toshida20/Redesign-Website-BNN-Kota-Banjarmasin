@extends('layouts.master')

@section('title', 'PPID - BNN Kota Banjarmasin')

@section('content')

<div class="container mt-5 mb-5" style="padding-top: 40px;">

    @include('layouts.main.navigation-bar.main-ppid')

    <div class="profil-wrapper ppid-wrapper">

        <nav class="profil-sidebar ppid-sidebar" aria-label="Navigasi informasi PPID">

            <div class="sidebar-buttons-container">
                {{-- Halaman 1 (Item 1 - 4) --}}
                <div class="sidebar-page active" data-page="1">
                    <button type="button"
                        class="btn-menu active"
                        data-target="peraturan"
                        aria-controls="peraturan"
                        aria-selected="true">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Peraturan</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="renja-rkt"
                        aria-controls="renja-rkt"
                        aria-selected="false">
                        <i class="fa-regular fa-lightbulb"></i>
                        <span>Renja / RKT</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="rencana-strategi"
                        aria-controls="rencana-strategi"
                        aria-selected="false">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Rencana Strategi</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="rencana-aksi"
                        aria-controls="rencana-aksi"
                        aria-selected="false">
                        <i class="fa-solid fa-bullseye"></i>
                        <span>Rencana Aksi</span>
                    </button>
                </div>

                {{-- Halaman 2 (Item 5 - 8) --}}
                <div class="sidebar-page" data-page="2" style="display: none;">
                    <button type="button"
                        class="btn-menu"
                        data-target="laporan-kinerja"
                        aria-controls="laporan-kinerja"
                        aria-selected="false">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Laporan Kinerja</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="laporan-keuangan"
                        aria-controls="laporan-keuangan"
                        aria-selected="false">
                        <i class="fa-solid fa-coins"></i>
                        <span>Laporan Keuangan</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="iku"
                        aria-controls="iku"
                        aria-selected="false">
                        <i class="fa-solid fa-award"></i>
                        <span>IKU</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="ikk"
                        aria-controls="ikk"
                        aria-selected="false">
                        <i class="fa-solid fa-key"></i>
                        <span>IKK</span>
                    </button>
                </div>

                {{-- Halaman 3 (Item 9 - 12) --}}
                <div class="sidebar-page" data-page="3" style="display: none;">
                    <button type="button"
                        class="btn-menu"
                        data-target="indonesian-drug-report"
                        aria-controls="indonesian-drug-report"
                        aria-selected="false">
                        <i class="fa-solid fa-book-medical"></i>
                        <span>Indonesia Drug Report</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="infografis-triwulan"
                        aria-controls="infografis-triwulan"
                        aria-selected="false">
                        <i class="fa-solid fa-chart-simple"></i>
                        <span>Infografis Triwulan</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="perjanjian-kinerja"
                        aria-controls="perjanjian-kinerja"
                        aria-selected="false">
                        <i class="fa-solid fa-handshake"></i>
                        <span>Perjanjian Kinerja</span>
                    </button>

                    <button type="button"
                        class="btn-menu"
                        data-target="bahan-ajar"
                        aria-controls="bahan-ajar"
                        aria-selected="false">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Bahan Ajar</span>
                    </button>
                </div>
            </div>

            {{-- Bulir-bulir Navigasi Pagination Sidebar --}}
            <div class="sidebar-pagination" id="sidebarPagination" aria-label="Navigasi halaman menu sidebar">
                <button type="button" class="sidebar-pill active" data-page="1" aria-label="Halaman 1" aria-selected="true"></button>
                <button type="button" class="sidebar-pill" data-page="2" aria-label="Halaman 2" aria-selected="false"></button>
                <button type="button" class="sidebar-pill" data-page="3" aria-label="Halaman 3" aria-selected="false"></button>
            </div>

        </nav>

        <main class="profil-content ppid-content">

            {{-- 1. Peraturan --}}
            <section id="peraturan" class="profil-panel active" aria-hidden="false">
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['peraturan'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. INPRES NO. 2 TAHUN 2020</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Tindak Lanjut Inpres No. 2 Tahun 2020 Bagi Kementerian / Lembaga</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>SE Pedoman Pelaksanaan Inpres No. 2 Tahun 2020 di Lingkungan BNN</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Peraturan Karyawan BNN Kota Banjarmasin 2018-Sekarang</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Peraturan Disiplin dan Tata Tertib Kerja Pegawai BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Petunjuk Teknis Pembinaan Karir dan Kode Etik Pegawai</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">3. Peraturan Ambatron</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Peraturan Disiplin dan Tata Tertib Kerja Pegawai BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Petunjuk Teknis Pembinaan Karir dan Kode Etik Pegawai</span>
                            </a>
                        </li>
                    </ul>
                    
                    <h3 style="text-align: left;">4. Peraturan Ambasing</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Peraturan Disiplin dan Tata Tertib Kerja Pegawai BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Petunjuk Teknis Pembinaan Karir dan Kode Etik Pegawai</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">5. Peraturan Ambasing</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Peraturan Disiplin dan Tata Tertib Kerja Pegawai BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Petunjuk Teknis Pembinaan Karir dan Kode Etik Pegawai</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">6. Peraturan Ambasing</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Peraturan Disiplin dan Tata Tertib Kerja Pegawai BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Petunjuk Teknis Pembinaan Karir dan Kode Etik Pegawai</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 2. Renja / RKT --}}
            <section id="renja-rkt" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['renja-rkt'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Rencana Kinerja Tahunan (RKT) 2024</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Dokumen Penetapan RKT BNN Kota Banjarmasin Tahun 2024</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Target Capaian Output Prioritas Program P4GN</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Rencana Kerja (RENJA) Satuan Kerja</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Dokumen Renja BNN Kota Banjarmasin Periode Berjalan</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 3. Rencana Strategi --}}
            <section id="rencana-strategi" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['rencana-strategi'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Rencana Strategis (RENSTRA) 2020-2024</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Rencana Strategis BNN Kota Banjarmasin Tahun 2020-2024</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Matriks Kerangka Regulasi dan Kebijakan Renstra Satker</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Kerangka Strategis Jangka Menengah</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Arah Kebijakan dan Peta Jalan Pencegahan Narkotika Daerah</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 4. Rencana Aksi --}}
            <section id="rencana-aksi" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['rencana-aksi'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Rencana Aksi Nasional (RAN) P4GN</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Matriks Pelaksanaan Rencana Aksi Nasional P4GN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Panduan Teknis Pelaksanaan Aksi Tanggap Narkoba Instansi Pemerintah</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Rencana Aksi Kelurahan Bersinar (Bersih Narkoba)</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Program Aksi Terpadu Intervensi Berbasis Komunitas Kelurahan</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 5. Laporan Kinerja --}}
            <section id="laporan-kinerja" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['laporan-kinerja'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Laporan Kinerja Instansi Pemerintah (LKjIP) 2024</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Laporan Kinerja Akuntabilitas Instansi Pemerintah (LKjIP) Tahun 2024</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Ringkasan Eksekutif LKjIP BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Laporan Kinerja Triwulan</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Laporan Progres Capaian Kinerja Program Triwulan I & II</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 6. Laporan Keuangan --}}
            <section id="laporan-keuangan" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['laporan-keuangan'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Laporan Realisasi Anggaran (LRA) TA 2024</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Laporan Realisasi Penyerapan Anggaran DIPA BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Catatan Atas Laporan Keuangan (CaLK) Satuan Kerja</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Neraca dan Laporan Arus Kas</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Neraca Posisi Keuangan dan Arus Kas Tahun Anggaran Berjalan</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 7. IKU --}}
            <section id="iku" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['iku'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Penetapan Indikator Kinerja Utama (IKU)</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Keputusan Penetapan Indikator Kinerja Utama BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Formulasi dan Definisi Operasional Pengukuran Indikator Kinerja Utama</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Evaluasi Capaian Indikator Kinerja Utama</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Laporan Evaluasi Pengukuran Capaian IKU Semester I & II</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 8. IKK --}}
            <section id="ikk" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['ikk'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Indikator Kinerja Kunci (IKK) Pelayanan</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Daftar Indikator Kinerja Kunci Pelayanan Publik BNN Kota Banjarmasin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Target dan Realisasi IKK Bidang Pencegahan & Pemberantasan</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Standar Evaluasi Kinerja Kunci</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Pedoman Teknis Pengukuran Indikator Kunci Pegawai dan Unit Kerja</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 9. Indonesia Drug Report --}}
            <section id="indonesian-drug-report" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['indonesian-drug-report'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Indonesia Drugs Report 2024</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Indonesia Drugs Report 2024 (Puslitdatin BNN RI)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Executive Summary: Tren Ancaman dan Data Peredaran Gelap Narkotika</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Pemetaan Kerawanan Narkoba Daerah</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Laporan Pemetaan Kawasan Rawan Narkotika Kota Banjarmasin</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 10. Infografis Triwulan --}}
            <section id="infografis-triwulan" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['infografis-triwulan'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Infografis Capaian Program Triwulan I & II</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Infografis Layanan SKHPN & Program Rehabilitasi Rawat Jalan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Infografis Sosialisasi dan Edukasi Kampanye Anti Narkoba</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Infografis Tindak Pidana Narkotika</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Infografis Penindakan Kasus dan Pemusnahan Barang Bukti</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 11. Perjanjian Kinerja --}}
            <section id="perjanjian-kinerja" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['perjanjian-kinerja'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Perjanjian Kinerja (PK) Tahun 2024</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Perjanjian Kinerja Kepala BNN Kota Banjarmasin Tahun 2024</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Perjanjian Kinerja Pejabat Struktural dan Koordinator Tim Satker</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Perjanjian Kinerja Perubahan</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Adendum Perjanjian Kinerja atas Perubahan Target dan Alokasi Anggaran</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

            {{-- 12. Bahan Ajar --}}
            <section id="bahan-ajar" class="profil-panel" aria-hidden="true" hidden>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['bahan-ajar'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post">
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <h3 style="text-align: left;">1. Modul dan Bahan Ajar P4GN untuk Masyarakat</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Buku Saku Edukasi Bahaya Narkoba bagi Generasi Muda</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Modul Pelatihan Kader dan Relawan Anti Narkoba</span>
                            </a>
                        </li>
                    </ul>

                    <h3 style="text-align: left;">2. Materi Sosialisasi Lingkungan Pendidikan</h3>
                    <ul class="ppid-doc-list mb-0" style="text-align: left;">
                        <li>
                            <a href="{{ asset('pdf/ppid/peraturan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf') }}" target="_blank" class="ppid-doc-link">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span>Panduan Kurikulum Muatan Lokal Pencegahan Narkoba di Sekolah</span>
                            </a>
                        </li>
                    </ul>
                @endif
                </div>
            </section>

        </main>
    </div>
</div>

{{-- Skrip Kontrol Pagination Bulir-bulir Sidebar PPID --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pages = document.querySelectorAll('.ppid-sidebar .sidebar-page');
    const pills = document.querySelectorAll('#sidebarPagination .sidebar-pill');

    function goToPage(pageNum) {
        pages.forEach(p => {
            const isTarget = p.dataset.page === String(pageNum);
            p.classList.toggle('active', isTarget);
            p.style.display = isTarget ? 'flex' : 'none';
        });

        pills.forEach(pill => {
            const isTarget = pill.dataset.page === String(pageNum);
            pill.classList.toggle('active', isTarget);
            pill.setAttribute('aria-selected', String(isTarget));
        });
    }

    pills.forEach(pill => {
        pill.addEventListener('click', function (e) {
            e.preventDefault();
            const targetPage = this.dataset.page;
            goToPage(targetPage);
        });
    });

    // Otomatis sinkronkan halaman sidebar dengan tombol menu yang sedang aktif
    const activeBtn = document.querySelector('.ppid-sidebar .btn-menu.active');
    if (activeBtn) {
        const parentPage = activeBtn.closest('.sidebar-page');
        if (parentPage && parentPage.dataset.page) {
            goToPage(parentPage.dataset.page);
        }
    }
});
</script>

@endsection
