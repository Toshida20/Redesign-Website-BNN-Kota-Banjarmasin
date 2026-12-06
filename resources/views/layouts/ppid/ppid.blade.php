@extends('layouts.master')

@section('title', 'PPID - BNN Kota Banjarmasin')

@section('content')

@php
    $pratinjau = $pratinjau ?? false;
    $lihatPetugas = auth()->check() && auth()->user()->isStaff() && ($pratinjau || ($modeLihat ?? false));
    $panelAktif = $lihatPetugas ? ($report->category?->slug ?? 'peraturan') : 'peraturan';
    $aktif = fn (string $panel): bool => $panel === $panelAktif;
@endphp

@if($lihatPetugas)
    @include('layouts.ppid.catatan-ppid')
@endif

<div class="container mt-5 mb-5" style="padding-top: 40px;">

    @if(!$lihatPetugas)
        @include('layouts.main.navigation-bar.main-ppid')
    @endif

    <div class="profil-wrapper ppid-wrapper">

        <nav class="profil-sidebar ppid-sidebar" aria-label="Navigasi informasi PPID">

            <div class="sidebar-buttons-container">
                {{-- Halaman 1 (Item 1 - 4) --}}
                <div class="sidebar-page active" data-page="1">
                    <button type="button"
                        class="btn-menu{{ $aktif('peraturan') ? ' active' : '' }}"
                        data-target="peraturan"
                        aria-controls="peraturan"
                        aria-selected="{{ $aktif('peraturan') ? 'true' : 'false' }}">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Peraturan</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('renja-rkt') ? ' active' : '' }}"
                        data-target="renja-rkt"
                        aria-controls="renja-rkt"
                        aria-selected="{{ $aktif('renja-rkt') ? 'true' : 'false' }}">
                        <i class="fa-regular fa-lightbulb"></i>
                        <span>Renja / RKT</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('rencana-strategi') ? ' active' : '' }}"
                        data-target="rencana-strategi"
                        aria-controls="rencana-strategi"
                        aria-selected="{{ $aktif('rencana-strategi') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Rencana Strategi</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('rencana-aksi') ? ' active' : '' }}"
                        data-target="rencana-aksi"
                        aria-controls="rencana-aksi"
                        aria-selected="{{ $aktif('rencana-aksi') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-bullseye"></i>
                        <span>Rencana Aksi</span>
                    </button>
                </div>

                {{-- Halaman 2 (Item 5 - 8) --}}
                <div class="sidebar-page" data-page="2" style="display: none;">
                    <button type="button"
                        class="btn-menu{{ $aktif('laporan-kinerja') ? ' active' : '' }}"
                        data-target="laporan-kinerja"
                        aria-controls="laporan-kinerja"
                        aria-selected="{{ $aktif('laporan-kinerja') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Laporan Kinerja</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('laporan-keuangan') ? ' active' : '' }}"
                        data-target="laporan-keuangan"
                        aria-controls="laporan-keuangan"
                        aria-selected="{{ $aktif('laporan-keuangan') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-coins"></i>
                        <span>Laporan Keuangan</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('iku') ? ' active' : '' }}"
                        data-target="iku"
                        aria-controls="iku"
                        aria-selected="{{ $aktif('iku') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-award"></i>
                        <span>IKU</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('ikk') ? ' active' : '' }}"
                        data-target="ikk"
                        aria-controls="ikk"
                        aria-selected="{{ $aktif('ikk') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-key"></i>
                        <span>IKK</span>
                    </button>
                </div>

                {{-- Halaman 3 (Item 9 - 12) --}}
                <div class="sidebar-page" data-page="3" style="display: none;">
                    <button type="button"
                        class="btn-menu{{ $aktif('indonesian-drug-report') ? ' active' : '' }}"
                        data-target="indonesian-drug-report"
                        aria-controls="indonesian-drug-report"
                        aria-selected="{{ $aktif('indonesian-drug-report') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-book-medical"></i>
                        <span>Indonesia Drug Report</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('infografis-triwulan') ? ' active' : '' }}"
                        data-target="infografis-triwulan"
                        aria-controls="infografis-triwulan"
                        aria-selected="{{ $aktif('infografis-triwulan') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-chart-simple"></i>
                        <span>Infografis Triwulan</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('perjanjian-kinerja') ? ' active' : '' }}"
                        data-target="perjanjian-kinerja"
                        aria-controls="perjanjian-kinerja"
                        aria-selected="{{ $aktif('perjanjian-kinerja') ? 'true' : 'false' }}">
                        <i class="fa-solid fa-handshake"></i>
                        <span>Perjanjian Kinerja</span>
                    </button>

                    <button type="button"
                        class="btn-menu{{ $aktif('bahan-ajar') ? ' active' : '' }}"
                        data-target="bahan-ajar"
                        aria-controls="bahan-ajar"
                        aria-selected="{{ $aktif('bahan-ajar') ? 'true' : 'false' }}">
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
            <section id="peraturan" class="profil-panel{{ $aktif('peraturan') ? ' active' : '' }}" aria-hidden="{{ $aktif('peraturan') ? 'false' : 'true' }}"{{ $aktif('peraturan') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['peraturan'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 2. Renja / RKT --}}
            <section id="renja-rkt" class="profil-panel{{ $aktif('renja-rkt') ? ' active' : '' }}" aria-hidden="{{ $aktif('renja-rkt') ? 'false' : 'true' }}"{{ $aktif('renja-rkt') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['renja-rkt'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 3. Rencana Strategi --}}
            <section id="rencana-strategi" class="profil-panel{{ $aktif('rencana-strategi') ? ' active' : '' }}" aria-hidden="{{ $aktif('rencana-strategi') ? 'false' : 'true' }}"{{ $aktif('rencana-strategi') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['rencana-strategi'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 4. Rencana Aksi --}}
            <section id="rencana-aksi" class="profil-panel{{ $aktif('rencana-aksi') ? ' active' : '' }}" aria-hidden="{{ $aktif('rencana-aksi') ? 'false' : 'true' }}"{{ $aktif('rencana-aksi') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['rencana-aksi'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 5. Laporan Kinerja --}}
            <section id="laporan-kinerja" class="profil-panel{{ $aktif('laporan-kinerja') ? ' active' : '' }}" aria-hidden="{{ $aktif('laporan-kinerja') ? 'false' : 'true' }}"{{ $aktif('laporan-kinerja') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['laporan-kinerja'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 6. Laporan Keuangan --}}
            <section id="laporan-keuangan" class="profil-panel{{ $aktif('laporan-keuangan') ? ' active' : '' }}" aria-hidden="{{ $aktif('laporan-keuangan') ? 'false' : 'true' }}"{{ $aktif('laporan-keuangan') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['laporan-keuangan'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 7. IKU --}}
            <section id="iku" class="profil-panel{{ $aktif('iku') ? ' active' : '' }}" aria-hidden="{{ $aktif('iku') ? 'false' : 'true' }}"{{ $aktif('iku') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['iku'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 8. IKK --}}
            <section id="ikk" class="profil-panel{{ $aktif('ikk') ? ' active' : '' }}" aria-hidden="{{ $aktif('ikk') ? 'false' : 'true' }}"{{ $aktif('ikk') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['ikk'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 9. Indonesia Drug Report --}}
            <section id="indonesian-drug-report" class="profil-panel{{ $aktif('indonesian-drug-report') ? ' active' : '' }}" aria-hidden="{{ $aktif('indonesian-drug-report') ? 'false' : 'true' }}"{{ $aktif('indonesian-drug-report') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['indonesian-drug-report'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 10. Infografis Triwulan --}}
            <section id="infografis-triwulan" class="profil-panel{{ $aktif('infografis-triwulan') ? ' active' : '' }}" aria-hidden="{{ $aktif('infografis-triwulan') ? 'false' : 'true' }}"{{ $aktif('infografis-triwulan') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['infografis-triwulan'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 11. Perjanjian Kinerja --}}
            <section id="perjanjian-kinerja" class="profil-panel{{ $aktif('perjanjian-kinerja') ? ' active' : '' }}" aria-hidden="{{ $aktif('perjanjian-kinerja') ? 'false' : 'true' }}"{{ $aktif('perjanjian-kinerja') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['perjanjian-kinerja'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
                @endif
                </div>
            </section>

            {{-- 12. Bahan Ajar --}}
            <section id="bahan-ajar" class="profil-panel{{ $aktif('bahan-ajar') ? ' active' : '' }}" aria-hidden="{{ $aktif('bahan-ajar') ? 'false' : 'true' }}"{{ $aktif('bahan-ajar') ? '' : ' hidden' }}>
                <div class="content-sejarah mt-4">
                {{-- Postingan PPID buatan Author (menu Postingan PPID di backoffice). --}}
                @php $isiPpid = $postinganPpid['bahan-ajar'] ?? collect(); @endphp
                @foreach($isiPpid as $postPpid)
                    <div class="ppid-post" @if($lihatPetugas) data-catatan-body @endif>
                        {!! \App\Support\KontenAman::saring($postPpid->content) !!}
                    </div>
                @endforeach
                @if($isiPpid->isEmpty())
                    <p class="ppid-kosong">Belum ada postingan untuk menu ini.</p>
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

    @if($lihatPetugas)
        function arahkanKePostingan() {
            const wrapper = document.querySelector('.ppid-wrapper');
            const bar = document.getElementById('catatanBar');
            const top = wrapper.getBoundingClientRect().top + window.scrollY - bar.offsetHeight - 20;
            window.scrollTo({ top: Math.max(0, top), behavior: 'instant' });
        }

        document.getElementById('catatanList').addEventListener('click', function (event) {
            if (!event.target.closest('.catatan-lihat-tanda:not(.catatan-pill-selesai)') || !activeBtn) return;
            if (!activeBtn.classList.contains('active')) {
                goToPage(activeBtn.closest('.sidebar-page').dataset.page);
                activeBtn.click();
            }
        }, true);

        window.addEventListener('load', arahkanKePostingan, { once: true });
        window.addEventListener('ppid:preview-ready', arahkanKePostingan);
    @endif
});
</script>

@endsection
