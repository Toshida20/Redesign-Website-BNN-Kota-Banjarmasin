{{-- Bagian Berita Terbaru di halaman bidang: maksimal 6 berita terbaru milik kategori
     bidang ini, ditutup tombol yang menuju daftar berita lengkap bidang tersebut.
     Kartunya memakai komponen .berita-card yang sama dengan halaman daftar berita,
     hanya tag kategorinya dibatasi ke bidang yang sedang dibuka. --}}
@php
    $config = \App\Http\Controllers\BeritaController::satkerConfig($satker);
    $berita = \App\Http\Controllers\BeritaController::beritaTerbaru($satker);
@endphp

@if($berita->isNotEmpty())
    <section class="bidang-berita" aria-labelledby="bidang-berita-judul">
        <header class="bidang-berita-header">
            <h2 id="bidang-berita-judul">Berita Terbaru</h2>
            <p>Berita Harian {{ $config['title'] }}</p>
        </header>

        <div class="row g-4 berita-grid">
            @foreach($berita as $artikel)
                <div class="col-lg-4 col-md-6 col-12">
                    <article class="berita-card">
                        <div class="berita-card-img-wrap">
                            <a href="{{ \App\Http\Controllers\BeritaController::detailUrl($artikel, $satker) }}"
                               class="berita-card-img-link"
                               aria-label="Buka berita {{ $artikel->title }}">
                                <img src="{{ \App\Http\Controllers\BeritaController::gambarUtama($artikel) }}"
                                     alt="{{ \App\Support\AltText::dari($artikel->title) }}"
                                     class="berita-card-img"
                                     loading="lazy">
                            </a>
                        </div>
                        <div class="berita-card-body">
                            <div class="berita-tags">
                                @foreach($artikel->categories->where('slug', $config['category_slug']) as $kategori)
                                    <a href="{{ \App\Http\Controllers\BeritaController::categoryUrl($kategori->slug) }}"
                                       class="berita-tag-item berita-tag-link">{{ $kategori->name }}</a>
                                @endforeach
                            </div>

                            <h2 class="berita-title">
                                <a href="{{ \App\Http\Controllers\BeritaController::detailUrl($artikel, $satker) }}">
                                    {{ $artikel->title }}
                                </a>
                            </h2>

                            <p class="berita-excerpt">
                                {{ \Illuminate\Support\Str::limit(\App\Support\BacaJuga::strip($artikel->excerpt ?: strip_tags($artikel->content)), 150) }}
                            </p>

                            <div class="berita-meta">
                                <div class="berita-author"><i class="fa-solid fa-user" aria-hidden="true"></i>{{ $artikel->user?->name ?? 'Humas BNN Kota' }}</div>
                                <div class="berita-date">{{ \App\Http\Controllers\BeritaController::formatTanggal($artikel->published_at ?? $artikel->created_at) }}</div>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="bidang-berita-aksi">
            <a href="{{ url(\App\Http\Controllers\BeritaController::basePath($satker)) }}" class="btn-lihat-berita">
                Lihat Semua Berita
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </section>
@endif
