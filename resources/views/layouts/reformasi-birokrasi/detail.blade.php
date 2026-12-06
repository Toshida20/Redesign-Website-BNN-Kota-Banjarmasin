@extends('layouts.master')

@section('title', $laporan->title . ' - ' . $judulKategori . ' - BNN Kota Banjarmasin')

@section('content')
@php
    use App\Http\Controllers\ReformasiBirokrasiController as Birokrasi;
    use App\Support\AltText;
    use App\Support\BacaJuga;
    use App\Support\KontenAman;

    $penulis = $laporan->user?->name ?? 'Humas BNN Kota';
    $tanggal = Birokrasi::formatTanggal($laporan->published_at ?? $laporan->created_at);
    $lihatPetugas = auth()->check() && auth()->user()->isStaff()
        && (request()->boolean('lihat') || ($pratinjau ?? false));
    $barCatatan = $lihatPetugas;
@endphp

@auth
    @if($barCatatan)
        @include('layouts.reformasi-birokrasi.partials.catatan-laporan')
    @endif
@endauth

@if(session('success') || $errors->has('body'))
    <div class="notif-flash-layer" id="notifFlashLayer">
        <div class="notif-flash-stack">
            @if(session('success'))
                <div class="notif-flash notif-sukses" role="status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->has('body'))
                <div class="notif-flash notif-gagal" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first('body') }}</span>
                </div>
            @endif
        </div>
    </div>
@endif

<div class="berita-page-wrapper berita-detail-wrapper">
    @if(!$lihatPetugas)
        @include('layouts.berita.partials.social-sticky', ['denganTts' => true])
    @endif

<div class="container {{ $lihatPetugas ? 'mt-0' : 'mt-5' }} mb-5" style="padding-top: {{ $lihatPetugas ? '0' : '110px' }};">

    <div class="text-center mt-5 mb-4">
        <div class="article-tags">
            @foreach($laporan->kategoris as $menu)
                @php $menuUrl = Birokrasi::kategoriUrl($menu->kategori); @endphp
                @if($menuUrl)
                    <a href="{{ $menuUrl }}" class="article-tag">{{ Birokrasi::judulKategori($menu->kategori) }}</a>
                @else
                    <span class="article-tag">{{ $menu->kategori }}</span>
                @endif
            @endforeach
        </div>

        <h1 class="article-title px-md-4">{{ $laporan->title }}</h1>

        <div class="article-meta">
            <span class="meta-author">Oleh {{ $penulis }}</span>
            <span class="meta-separator">|</span>
            <span class="meta-date">{{ $tanggal }}</span>
        </div>
    </div>

    <div class="row">
        {{-- Isi laporan --}}
        <div class="col-lg-8 mb-4">
            <div class="text-center">
                <div class="article-main-img-wrap">
                    <img src="{{ Birokrasi::gambarUtama($laporan) }}"
                         alt="{{ AltText::dari($laporan->title) }}"
                         class="article-main-img mb-3"
                         id="articleMainImg">
                </div>

                <div class="article-share mb-5">
                    <div class="hashtags">#BNN #StopNarkoba #CegahNarkoba</div>
                    <div class="media-social">
                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://www.twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="twitter">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="https://www.whatsapp.com/" target="_blank" rel="noopener noreferrer" aria-label="Whatsapp" class="whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="https://www.telegram.com/" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="telegram">
                            <i class="fa-brands fa-telegram"></i>
                        </a>
                    </div>
                </div>
            </div>

            @if(trim((string) $laporan->content) !== '')
                <div class="article-body">{!! KontenAman::saring(BacaJuga::render($laporan->content)) !!}</div>
            @else
                <p class="article-empty">Isi laporan belum tersedia.</p>
            @endif
        </div>

        {{-- Sidebar: Terkini & Populer --}}
        <div class="col-lg-4 px-lg-4 text-start">
            @if($lihatPetugas)
                @foreach(['Terkini', 'Populer'] as $judulSidebar)
                    <h4 class="lkhpn-report-tagline {{ $loop->first ? '' : 'mt-4' }}">{{ $judulSidebar }}</h4>
                    @for($i = 0; $i < 3; $i++)
                        <div class="thumbnail-skeleton" aria-hidden="true">
                            <span class="skeleton-line skeleton-judul"></span>
                            <span class="skeleton-line skeleton-tanggal"></span>
                        </div>
                    @endfor
                @endforeach
            @else
                <h4 class="lkhpn-report-tagline">Terkini</h4>
                @forelse($terkini as $item)
                    <a href="{{ Birokrasi::detailUrl($item) }}" class="thumbnail-lhkpn-report">
                        <img src="{{ Birokrasi::gambarUtama($item) }}" alt="{{ AltText::dari($item->title) }}">
                        <div class="thumbnail-overlay">
                            <h4>{{ $item->title }}</h4>
                            <p>{{ Birokrasi::formatTanggal($item->published_at ?? $item->created_at) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="sidebar-empty">Belum ada laporan lain.</p>
                @endforelse

                <h4 class="lkhpn-report-tagline mt-4">Populer</h4>
                @forelse($populer as $item)
                    <a href="{{ Birokrasi::detailUrl($item) }}" class="thumbnail-lhkpn-report">
                        <img src="{{ Birokrasi::gambarUtama($item) }}" alt="{{ AltText::dari($item->title) }}">
                        <div class="thumbnail-overlay">
                            <h4>{{ $item->title }}</h4>
                            <p>{{ Birokrasi::formatTanggal($item->published_at ?? $item->created_at) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="sidebar-empty">Belum ada laporan lain.</p>
                @endforelse
            @endif
        </div>
    </div>

    @if(!$lihatPetugas)
        {{-- Ikuti Kami --}}
        <div class="article-follow">
            <h4 class="lkhpn-report-tagline">Ikuti Kami</h4>
            <div class="media-social">
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://www.twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="twitter">
                    <i class="fa-brands fa-twitter"></i>
                </a>
                <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="Youtube" class="youtube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>
        </div>
    @endif

    {{-- Dua kotak gambar: laporan terdahulu dan berikutnya, sama seperti halaman berita. --}}
    @if(!$lihatPetugas && ($sebelumnya || $sesudahnya))
        @php
            $kolomNavigasi = ($sebelumnya && $sesudahnya) ? 'col-md-6' : 'col-12';

            // Judul yang terlalu panjang diperkecil supaya tidak luber dari thumbnail.
            $batasJudulPanjang = ($sebelumnya && $sesudahnya) ? 80 : 200;
            $kelasJudul = fn ($item) => mb_strlen(trim($item->title)) > $batasJudulPanjang ? 'is-panjang' : '';
        @endphp
        <div class="berita-navigasi">
            <div class="row g-0">
                @if($sebelumnya)
                    <div class="{{ $kolomNavigasi }}">
                        <a href="{{ Birokrasi::detailUrl($sebelumnya) }}"
                           class="navigasi-thumb nav-prev"
                           aria-label="Laporan sebelumnya: {{ $sebelumnya->title }}">
                            <img src="{{ Birokrasi::gambarUtama($sebelumnya) }}" alt="{{ AltText::dari($sebelumnya->title) }}">
                            <div class="navigasi-caption">
                                <h3 class="navigasi-title {{ $kelasJudul($sebelumnya) }}">{{ $sebelumnya->title }}</h3>
                                <i class="fa-solid fa-arrow-left navigasi-arrow" aria-hidden="true"></i>
                            </div>
                        </a>
                    </div>
                @endif

                @if($sesudahnya)
                    <div class="{{ $kolomNavigasi }}">
                        <a href="{{ Birokrasi::detailUrl($sesudahnya) }}"
                           class="navigasi-thumb nav-next"
                           aria-label="Laporan berikutnya: {{ $sesudahnya->title }}">
                            <img src="{{ Birokrasi::gambarUtama($sesudahnya) }}" alt="{{ AltText::dari($sesudahnya->title) }}">
                            <div class="navigasi-caption">
                                <h3 class="navigasi-title {{ $kelasJudul($sesudahnya) }}">{{ $sesudahnya->title }}</h3>
                                <i class="fa-solid fa-arrow-right navigasi-arrow" aria-hidden="true"></i>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if(!$lihatPetugas)
    <section class="tanggapan-section" id="tanggapan">
        <h3 class="tanggapan-title">Kirim Tanggapan</h3>

        <div class="form-container tanggapan-form-container">
            @if($pratinjau ?? false)
                {{-- Pratinjau: laporan belum diterbitkan/mode pratinjau, jadi tanggapan dinonaktifkan. --}}
                <div class="blurred-overlay">
                    <div class="blurred-overlay-content">
                        <h3>Mode Pratinjau</h3>
                        <p>Tanggapan Baru Bisa Dikirim Setelah Laporan Ini Diterbitkan.</p>
                    </div>
                </div>

                <form action="#" method="POST" class="tanggapan-form form-blurred" onsubmit="return false">
                    <label>
                        <textarea rows="6" name="body" placeholder="Tulis tanggapan..." disabled></textarea>
                    </label>
                </form>
            @else
                @guest
                    <div class="blurred-overlay">
                        <div class="blurred-overlay-content">
                            <h3>Masuk Untuk Mengirim Tanggapan</h3>
                            <p>Untuk Menjaga Keamanan Dan Memudahkan Pengelolaan Tanggapan, Anda Perlu Masuk Ke Akun Terlebih Dahulu.</p>
                            <a href="{{ url('/login') }}" class="button-masuk">Masuk</a>
                        </div>
                    </div>
                @endguest

                <form action="{{ Birokrasi::tanggapanUrl($kategoriKunci, $laporan->slug) }}"
                      method="POST"
                      class="tanggapan-form @guest form-blurred @endguest">
                    @csrf
                    <label>
                        <textarea rows="6" name="body" placeholder="Tulis tanggapan..." @guest disabled @endguest>{{ old('body') }}</textarea>
                    </label>
                    @auth
                        @php
                            $captchaPertanyaan = session('captcha_question')
                                ?? \App\Support\TanggapanAntiSpam::currentCaptchaPrompt(request(), auth()->user());
                        @endphp
                        <div class="tanggapan-captcha-box" data-tanggapan="captcha-box" @if(!$captchaPertanyaan) hidden @endif>
                            <label class="tanggapan-captcha-label" data-tanggapan="captcha-question">{{ $captchaPertanyaan ?: '' }}</label>
                            <input type="text"
                                   name="captcha_answer"
                                   class="tanggapan-captcha-input"
                                   data-tanggapan="captcha-input"
                                   placeholder="Masukkan jawaban angka"
                                   autocomplete="off"
                                   inputmode="numeric">
                        </div>
                        <div class="form-submit-wrapper">
                            <button type="submit" class="button-kirim">Kirim</button>
                        </div>
                    @endauth
                </form>
            @endif
        </div>
    </section>
    @endif
</div>
</div>
@endsection
