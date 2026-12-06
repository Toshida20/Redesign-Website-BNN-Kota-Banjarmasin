@extends('layouts.master')

@section('title', 'Beranda - BNN Kota Banjarmasin')

@section('content')

<div class="pembatas"></div>

<section class="hero-video">
    
    <video autoplay muted loop playsinline class="background-video">
        <source src="{{ asset('videos/assets/dashboard/bg-dna.webm') }}" type="video/mp4">
    </video>

    <div class="video-overlay"></div>

    <div class="hero-content">
        <image src="{{ asset('images/assets/public/logo/bnn-250x250.avif') }}" alt="Logo BNN" width="190" height="190" class="mb-5" id="hero-logo" style="opacity: 0;">
        <p id="hero-subtitle" style="opacity: 0;">Badan Narkotika Nasional Republik Indonesia</p>
        <h1 id="hero-title" style="opacity: 0;">Kota Banjarmasin</h1>
        <div class="hero-line" id="hero-line" style="transform: scaleX(0);"></div>
    </div>
</section>

<!-- gallery foto poster -->
<section class="gallery-section">
    <div class="gallery-container">
        <div class="main-carousel">
            @if(isset($sliderList) && $sliderList->isNotEmpty())
                @foreach($sliderList as $slider)
                    <div class="carousel-cell">
                        <img src="{{ asset($slider->image) }}" alt="{{ $slider->title ?? 'Foto Slider' }}">
                        @if($slider->has_visit_button && !empty($slider->link_url))
                            <div class="carousel-visit-overlay">
                                <a href="{{ $slider->link_url }}" target="_blank" rel="noopener noreferrer" class="carousel-btn-kunjungi">
                                    Kunjungi
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="carousel-cell">
                    <img src="{{ asset('storage/slider/bawaan/content-1-slideshow.avif') }}" alt="Foto kegiatan 1">
                </div>
                <div class="carousel-cell">
                    <img src="{{ asset('storage/slider/bawaan/content-2-slideshow.avif') }}" alt="Foto kegiatan 2">
                </div>
                <div class="carousel-cell">
                    <img src="{{ asset('storage/slider/bawaan/content-3-slideshow.avif') }}" alt="Foto kegiatan 3">
                </div>
            @endif
        </div>
    </div>
</section>

<!-- KEGIATAN KAMI SECTION -->
@php
    $formattedKegiatan = isset($kegiatanList) && $kegiatanList->isNotEmpty()
        ? $kegiatanList->map(function ($k) {
            return [
                'image' => $k->image,
                'title' => $k->title,
                'description' => $k->description,
            ];
        })->values()
        : [
            [
                "image" => "/storage/kegiatan/bawaan/deteksi-dini-supir.jpeg",
                "title" => "Deteksi Dini Soppir Angkutan Dalam Rangka Arus Mudik",
                "description" => "Kegiatan Deteksi Dini Sopir Angkutan dalam Rangka Arus Mudik merupakan pemeriksaan kesehatan bagi sopir angkutan umum menjelang masa mudik, meliputi cek tekanan darah, gula darah, dan kondisi fisik lainnya. Kegiatan ini bertujuan memastikan sopir dalam keadaan sehat dan siap mengemudi, guna mencegah kecelakaan akibat kelelahan atau gangguan kesehatan selama perjalanan mudik."
            ],
            [
                "image" => "/storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg",
                "title" => "Jumat Bersinar di SMPN 3 Banjarmasin",
                "description" => "Kegiatan edukasi dan sosialisasi bahaya narkoba kepada para siswa SMPN 3 Banjarmasin. Diharapkan dengan kegiatan ini, para pelajar dapat menjauhi narkoba dan fokus pada pendidikan mereka untuk masa depan yang lebih baik."
            ],
            [
                "image" => "/storage/kegiatan/bawaan/rapat.jpeg",
                "title" => "Rapat Koordinasi BNN Kota Banjarmasin",
                "description" => "Rapat koordinasi rutin yang diselenggarakan oleh BNN Kota Banjarmasin guna membahas strategi dan evaluasi program Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN) di wilayah Kota Banjarmasin."
            ],
            [
                "image" => "/storage/kegiatan/bawaan/jumat-bersinar-smpn3-foto2.jpeg",
                "title" => "Pelayanan Terpadu Keliling",
                "description" => "Pelayanan Terpadu Keliling Mobil Bungas BNN Kota Banjarmasin dalam rangka memberikan layanan informasi dan konsultasi kepada masyarakat luas secara langsung dan mudah dijangkau."
            ]
        ];
@endphp
<div class="kegiatan-kami" data-kegiatan='@json($formattedKegiatan)'>
    
    <div id="kegiatan-bg" class="kegiatan-bg"></div>
    <div class="kegiatan-overlay"></div>
    
    <div class="kegiatan-wrapper">
        <div class="kegiatan-row" style="align-items: stretch;">
            <div class="kegiatan-col-left">
                <button id="slider-up" class="slider-btn slider-btn-up">
                    <img src="{{ asset('images/assets/public/button/arrow.png') }}" alt="Arrow Up">
                </button>
                
                <div id="activity-slider-images" class="slider-images-container"></div>

                <button id="slider-down" class="slider-btn slider-btn-down">
                    <img src="{{ asset('images/assets/public/button/arrow.png') }}" alt="Arrow Down">
                </button>
            </div>
            <div class="kegiatan-col-right">
                <h1 class="kegiatan-title">Kegiatan Kami</h1>
                <div class="kegiatan-text-wrapper">
                    <h4 id="activity-title" class="transition-text kegiatan-subtitle"></h4>
                    <p id="activity-desc" class="transition-text kegiatan-desc"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DIVISI CARD SECTION -->
<section class="division-grid">

    <div class="division-card">
        <img src="{{ asset('images/background/public/bg-inspektorat.avif') }}" alt="BNNP & BNNK">
        <div class="overlay"></div>

        <div class="division-content">
            <h3>Bidang Umum</h3>
            <a href="{{ url('/satuan-kerja/kasubbag-umum') }}" class="btn-kunjungi">Kunjungi</a>
        </div>
    </div>

    <div class="division-card">
        <img src="{{ asset('images/background/public/bg-cegah.jpg') }}" alt="Bidang Pencegahan">
        <div class="overlay"></div>

        <div class="division-content">
            <h3>Bidang Pencegahan dan<br>Pemberdayaan Masyarakat</h3>
            <a href="{{ url('/satuan-kerja/katim-bidang-pencegahan-dan-pemberdayaan-masyarakat') }}" class="btn-kunjungi">Kunjungi</a>
        </div>
    </div>

    <div class="division-card">
        <img src="{{ asset('images/background/public/bg-rehabilitasi.jpg') }}" alt="BNNP & BNNK">
        <div class="overlay"></div>

        <div class="division-content">
            <h3>Bidang Rehabilitasi</h3>
            <a href="{{ url('/satuan-kerja/katim-bidang-rehabilitasi') }}" class="btn-kunjungi">Kunjungi</a>
        </div>
    </div>

    <div class="division-card">
        <img src="{{ asset('images/background/public/bg-pemberantasan.jpg') }}" alt="Bidang Pemberantasan">
        <div class="overlay"></div>

        <div class="division-content">
            <h3>Bidang Pemberantasan</h3>
            <a href="{{ url('/satuan-kerja/katim-bidang-pemberantasan') }}" class="btn-kunjungi">Kunjungi</a>
        </div>
    </div>

    <div class="division-card">
        <img src="{{ asset('images/background/public/bg-loker.jpg') }}" alt="Lowongan Kerja">
        <div class="overlay"></div>

        <div class="division-content">
            <h3>Lowongan Kerja</h3>
            <a href="#" class="btn-kunjungi">Kunjungi</a>
        </div>
    </div>

    <div class="division-card">
        <img src="{{ asset('images/background/public/bg-edukasi.jpg') }}" alt="Edukasi">
        <div class="overlay"></div>

        <div class="division-content">
            <h3>Edukasi</h3>
            <a href="#" class="btn-kunjungi">Kunjungi</a>
        </div>
    </div>

</section>

<!-- NEWS HIGHLIGHT SECTION -->
@php
    $sorotan = $sorotanList ?? collect();
    $sorotanUtama = $sorotan->first();
@endphp

@if($sorotan->isNotEmpty())
<section class="news-highlight">
    <div id="news-bg-layer-old" class="news-highlight-bg" style="background-image: url('{{ \App\Http\Controllers\BeritaController::gambarUtama($sorotanUtama) }}');"></div>
    <div id="news-bg-layer" class="news-highlight-bg" style="background-image: url('{{ \App\Http\Controllers\BeritaController::gambarUtama($sorotanUtama) }}'); transition: opacity 0.5s ease-in-out;"></div>
    <div class="news-highlight-overlay"></div>

    <div class="news-highlight-wrapper">
        <div class="news-main-content">
            <p class="news-author">
                Oleh
                <a href="#" class="news-author-name" title="Profil penulis segera hadir">{{ $sorotanUtama->user?->name ?? 'Humas BNN Kota' }}</a>
                in
                <a href="{{ url('/unggulan') }}" class="news-unggulan-link">Unggulan</a>
            </p>
            <h1 id="news-main-title" class="news-title" style="transition: opacity 0.3s, transform 0.3s; transform: translateY(0);">{{ $sorotanUtama->title }}</h1>
            <a id="news-main-link" href="{{ \App\Http\Controllers\BeritaController::detailUrl($sorotanUtama) }}" class="btn-baca-selengkapnya">Baca Selengkapnya</a>
        </div>

        <div class="news-bottom-row">
            @foreach($sorotan as $berita)
                <div class="news-bottom-item {{ $loop->first ? 'active' : '' }}"
                     data-bg="{{ \App\Http\Controllers\BeritaController::gambarUtama($berita) }}"
                     data-title="{{ $berita->title }}"
                     data-link="{{ \App\Http\Controllers\BeritaController::detailUrl($berita) }}"
                     data-author="{{ $berita->user?->name ?? 'Humas BNN Kota' }}">
                    <p>{{ $berita->title }}</p>
                    <div class="news-line"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="news-page">
    <div id="news-page-bg" class="news-page-bg" style="background-image: url('{{ asset('images/background/public/bg-newspaper-1300x700.avif') }}');"></div>
    <div class="news-page-overlay"></div>
    <div class="news-page-container">

        @forelse($newsSections ?? [] as $section)
            <div class="news-section">
                <div class="news-section-header">
                    <h2>{{ $section['category']->name }}</h2>
                    <p>{{ $section['category']->description ?: ($section['category']->name . ' Badan Narkotika Nasional') }}</p>
                </div>
                
                {{-- 3 CARD BESAR TERBARU DARI KATEGORI INI --}}
                @if($section['topPosts']->isNotEmpty())
                    <div class="news-grid">
                        @foreach($section['topPosts'] as $article)
                            <div class="news-card">
                                <a href="{{ \App\Http\Controllers\BeritaController::detailUrl($article) }}" class="post-link">
                                    <div class="news-card-img">
                                        <img src="{{ \App\Http\Controllers\BeritaController::gambarUtama($article) }}" alt="{{ $article->title }}">
                                    </div>
                                    <div class="news-card-content">
                                        <span class="news-category">{{ $article->categories->first()?->name ?? $section['category']->name }}</span>
                                        <h3 class="news-title">{{ $article->title }}</h3>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                {{-- 6 CARD KECIL (REKOMENDASI BERITA LAINNYA) --}}
                @if($section['bottomPosts']->isNotEmpty())
                    <div class="news-small-grid">
                        @foreach($section['bottomPosts'] as $article)
                            <div class="news-small-item">
                                <a href="{{ \App\Http\Controllers\BeritaController::detailUrl($article) }}" class="news-small-link">
                                    <div class="news-small-img">
                                        <img src="{{ \App\Http\Controllers\BeritaController::gambarUtama($article) }}" alt="{{ $article->title }}">
                                    </div>
                                    <div class="news-small-content">
                                        <span class="news-small-category">{{ $article->categories->first()?->name ?? $section['category']->name }}</span>
                                        <h4 class="news-small-title">{{ $article->title }}</h4>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
        @endforelse
    </div>
</section>

@endsection
