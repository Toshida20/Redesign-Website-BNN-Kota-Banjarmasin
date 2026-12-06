@extends('layouts.master')

@section('title', $article->title . ' - ' . $category['title'] . ' - BNN Kota Banjarmasin')

@section('content')
@php
    use App\Http\Controllers\BeritaController;
    use App\Support\AltText;
    use App\Support\BacaJuga;
    use App\Support\KontenAman;

    $penulis = $article->user?->name ?? 'Humas BNN Kota';
    $tanggal = BeritaController::formatTanggal($article->published_at ?? $article->created_at);
    $tipe = $article->jenis ?: 'berita';

    // Tampilan pratinjau murni hanya lewat jalur masuk eksplisit: tautan "Lihat"
    // pada tabel petugas (?lihat=1) atau tombol Pratinjau form author (flag pratinjau).
    // Di luar jalur itu petugas melihat halaman publik biasa: navbar, navigasi
    // sebelumnya/berikutnya, dan sidebar berita asli tetap tampil.
    $lihatPetugas = auth()->check() && auth()->user()->isStaff()
        && (request()->boolean('lihat') || ($pratinjau ?? false));

    // Bar staf (nav hitam) tampil pada sesi lihat maupun pratinjau sebagai navigasi
    // petugas (Kembali / Sunting Pos). Drawer catatan hanya untuk pos tersimpan;
    // pada pratinjau partial menyembunyikan Komentar + drawer karena belum ada baris DB.
    $barCatatan = $lihatPetugas;

    $gambarHeader = BeritaController::gambarUtama($article);
@endphp
@auth
    @if($barCatatan)
        @include('layouts.berita.partials.catatan-pos')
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
            @foreach($article->categories as $tagCategory)
                @php $tagUrl = BeritaController::categoryUrl($tagCategory->slug); @endphp
                @if($tagUrl)
                    <a href="{{ $tagUrl }}" class="article-tag">{{ $tagCategory->name }}</a>
                @else
                    <span class="article-tag">{{ $tagCategory->name }}</span>
                @endif
            @endforeach
        </div>

        <h1 class="article-title px-md-4">{{ $article->title }}</h1>

        <div class="article-meta">
            <span class="meta-author">Oleh {{ $penulis }}</span>
            <span class="meta-separator">|</span>
            <span class="meta-date">{{ $tanggal }}</span>
        </div>
    </div>

    <div class="row">
        {{-- Isi berita --}}
        <div class="col-lg-8 mb-4">
            <div class="text-center">
                @if($tipe === 'video')
                    <div class="article-video-frame mb-3">
                        @if($article->featured_video)
                            <video class="article-main-img"
                                   id="articleVideoPlayer"
                                   src="{{ BeritaController::videoStreamUrl($article) }}"
                                   poster="{{ BeritaController::gambarUtama($article) }}"
                                   controls
                                   controlsList="nodownload"
                                   oncontextmenu="return false;"
                                   playsinline
                                   preload="auto"></video>
                        @else
                            <img src="{{ BeritaController::videoUtama($article) }}" alt="Video {{ AltText::dari($article->title) }}" class="article-main-img">
                            <span class="article-video-play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                        @endif
                    </div>
                @else
                    <div class="article-main-img-wrap">
                        <img src="{{ $gambarHeader }}" alt="{{ AltText::dari($article->title) }}" class="article-main-img mb-3" id="articleMainImg">
                    </div>
                @endif

                {{-- Strip galeri tampil di jalur kategori mana pun selama berita punya rangkaian foto,
                     bukan hanya saat dibuka lewat /satker/foto. --}}
                @if($tipe !== 'video' && $article->images->isNotEmpty())
                    <div class="article-gallery" aria-label="Galeri gambar pendukung">
                        <div class="article-gallery-track">
                            @foreach($article->images as $index => $gambar)
                                <button type="button"
                                        class="article-gallery-item{{ $index === 0 ? ' is-active' : '' }}"
                                        data-full="{{ $gambar->url }}"
                                        data-image-key="galeri-{{ $gambar->id }}">
                                    <img src="{{ $gambar->url }}"
                                         alt="{{ $gambar->alt_text ?: AltText::dari($article->title) }}"
                                         class="article-gallery-img"
                                         loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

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

            @if(trim($article->content) !== '')
                <div class="article-body">{!! KontenAman::saring(BacaJuga::render($article->content)) !!}</div>
            @else
                <p class="article-empty">Isi berita belum tersedia.</p>
            @endif
        </div>

        {{-- Sidebar: Terkini & Populer --}}
        <div class="col-lg-4 px-lg-4 text-start">
            @if($lihatPetugas)
                {{-- Sesi "lihat": sidebar hanya thumbnail dummy + teks skeleton,
                     bukan daftar berita asli, supaya halaman murni pratinjau. --}}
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
                    <a href="{{ BeritaController::detailUrl($item) }}" class="thumbnail-lhkpn-report">
                        <img src="{{ BeritaController::gambarUtama($item) }}" alt="{{ AltText::dari($item->title) }}">
                        <div class="thumbnail-overlay">
                            <h4>{{ $item->title }}</h4>
                            <p>{{ BeritaController::formatTanggal($item->published_at ?? $item->created_at) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="sidebar-empty">Belum ada berita lain.</p>
                @endforelse

                <h4 class="lkhpn-report-tagline mt-4">Populer</h4>
                @forelse($populer as $item)
                    <a href="{{ BeritaController::detailUrl($item) }}" class="thumbnail-lhkpn-report">
                        <img src="{{ BeritaController::gambarUtama($item) }}" alt="{{ AltText::dari($item->title) }}">
                        <div class="thumbnail-overlay">
                            <h4>{{ $item->title }}</h4>
                            <p>{{ BeritaController::formatTanggal($item->published_at ?? $item->created_at) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="sidebar-empty">Belum ada berita lain.</p>
                @endforelse
            @endif
        </div>
    </div>

    @if(!$lihatPetugas)
        {{-- Ikuti Kami --}}
        <div class="article-follow">
            <h4 class="lkhpn-report-tagline">Ikuti Kami</h4>
            <div class="media-social">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="instagram">
                    <i class="fa-brands fa-instagram"></i>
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

    {{-- Dua kotak gambar: kiri berita terdahulu, kanan berita berikutnya. Bila hanya satu sisi,
         kotaknya dilebarkan memenuhi kontainer supaya posisinya di tengah.
         Sesi "lihat" petugas: pratinjau murni, navigasi antar berita disembunyikan. --}}
    @if(!$lihatPetugas && ($sebelumnya || $sesudahnya))
        @php
            $kolomNavigasi = ($sebelumnya && $sesudahnya) ? 'col-md-6' : 'col-12';

            // Judul yang terlalu panjang diperkecil supaya tidak luber dari thumbnail.
            // Kotak satu kolom jauh lebih lebar, jadi ambangnya dinaikkan.
            $batasJudulPanjang = ($sebelumnya && $sesudahnya) ? 80 : 200;
            $kelasJudul = fn ($judul) => mb_strlen(trim($judul->title)) > $batasJudulPanjang ? 'is-panjang' : '';
        @endphp
        <div class="berita-navigasi">
            <div class="row g-0">
                @if($sebelumnya)
                    <div class="{{ $kolomNavigasi }}">
                        <a href="{{ BeritaController::detailUrl($sebelumnya) }}"
                           class="navigasi-thumb nav-prev"
                           aria-label="Berita sebelumnya: {{ $sebelumnya->title }}">
                            <img src="{{ BeritaController::gambarUtama($sebelumnya) }}" alt="{{ AltText::dari($sebelumnya->title) }}">
                            <div class="navigasi-caption">
                                <h3 class="navigasi-title {{ $kelasJudul($sebelumnya) }}">{{ $sebelumnya->title }}</h3>
                                <i class="fa-solid fa-arrow-left navigasi-arrow" aria-hidden="true"></i>
                            </div>
                        </a>
                    </div>
                @endif

                @if($sesudahnya)
                    <div class="{{ $kolomNavigasi }}">
                        <a href="{{ BeritaController::detailUrl($sesudahnya) }}"
                           class="navigasi-thumb nav-next"
                           aria-label="Berita berikutnya: {{ $sesudahnya->title }}">
                            <img src="{{ BeritaController::gambarUtama($sesudahnya) }}" alt="{{ AltText::dari($sesudahnya->title) }}">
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

    {{-- Kirim Tanggapan: disembunyikan pada sesi "lihat" dan pratinjau petugas. --}}
    @if(!$lihatPetugas)
    <section class="tanggapan-section" id="tanggapan">
        <h3 class="tanggapan-title">Kirim Tanggapan</h3>

        <div class="form-container tanggapan-form-container">
            @if($pratinjau ?? false)
                {{-- Pratinjau: berita belum tersimpan, jadi tidak ada tempat menampung tanggapan. --}}
                <div class="blurred-overlay">
                    <div class="blurred-overlay-content">
                        <h3>Mode Pratinjau</h3>
                        <p>Tanggapan Baru Bisa Dikirim Setelah Berita Ini Diterbitkan.</p>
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

                <form action="{{ BeritaController::tanggapanUrl($satker, $article->slug) }}"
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

@if($tipe === 'video' && $article->featured_video)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('articleVideoPlayer');
    if (!video) return;

    // Saat video selesai diputar, kembalikan posisi ke awal (0:00) dan tetap terpause.
    video.addEventListener('ended', function () {
        video.pause();
        video.currentTime = 0;
    });
});
</script>
@endif
@endsection
