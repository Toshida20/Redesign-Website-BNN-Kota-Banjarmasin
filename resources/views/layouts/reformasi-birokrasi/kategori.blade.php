@extends('layouts.master')

@section('title', $judulKategori . ' - BNN Kota Banjarmasin')

@section('content')
@php
    use App\Http\Controllers\ReformasiBirokrasiController as Birokrasi;
    use App\Support\AltText;
    use App\Support\BacaJuga;
@endphp
<div class="berita-page-wrapper">
    @include('layouts.berita.partials.social-sticky')

    {{-- Hero banner memakai kelas yang sama dengan halaman kategori berita --}}
    <section class="berita-hero-banner" style="--hero-bg: url('{{ asset('images/background/public/bg-newspaper-1300x700.avif') }}');">
        <div class="berita-hero-overlay"></div>
        <div class="container berita-hero-container">
            <span class="berita-category-label">Reformasi Birokrasi</span>
            <h1 class="berita-category-title">{{ $judulKategori }}</h1>
        </div>
    </section>

    <section class="berita-content-section">
        <div class="container py-5">
            <div class="row g-4 berita-grid" id="laporanGrid">
                @forelse($laporanList as $index => $laporan)
                    @php
                        $cardClass = 'berita-card-visible';
                        if ($index >= 6) {
                            $cardClass = 'berita-card-batch-hidden berita-card-scroll-hide';
                        } elseif ($index >= 3) {
                            $cardClass = 'berita-card-scroll-hide';
                        }
                    @endphp
                    <div class="col-lg-4 col-md-6 col-12 berita-card-col {{ $cardClass }}"
                         data-card-index="{{ $index }}"
                         style="--item-idx: {{ $index % 3 }};">
                        <article class="berita-card">
                            <div class="berita-card-img-wrap">
                                <a href="{{ Birokrasi::detailUrl($laporan, $kategoriKunci) }}"
                                   class="berita-card-img-link"
                                   aria-label="Buka laporan {{ $laporan->title }}">
                                    <img src="{{ Birokrasi::gambarUtama($laporan) }}"
                                         alt="{{ AltText::dari($laporan->title) }}"
                                         class="berita-card-img"
                                         loading="lazy">
                                </a>
                            </div>
                            <div class="berita-card-body">
                                <div class="berita-tags">
                                    @forelse($laporan->kategoris as $menu)
                                        @php $menuUrl = Birokrasi::kategoriUrl($menu->kategori); @endphp
                                        @if($menuUrl)
                                            <a href="{{ $menuUrl }}" class="berita-tag-item berita-tag-link">{{ Birokrasi::judulKategori($menu->kategori) }}</a>
                                        @else
                                            <span class="berita-tag-item">{{ $menu->kategori }}</span>
                                        @endif
                                    @empty
                                        <span class="berita-tag-item">{{ $judulKategori }}</span>
                                    @endforelse
                                </div>

                                <h2 class="berita-title">
                                    <a href="{{ Birokrasi::detailUrl($laporan, $kategoriKunci) }}">{{ $laporan->title }}</a>
                                </h2>

                                <p class="berita-excerpt">
                                    {{ \Illuminate\Support\Str::limit(BacaJuga::strip($laporan->excerpt ?: strip_tags($laporan->content)), 150) }}
                                </p>

                                <div class="berita-meta">
                                    <div class="berita-author"><i class="fa-solid fa-user" aria-hidden="true"></i>{{ $laporan->user?->name ?? 'Humas BNN Kota' }}</div>
                                    <div class="berita-date">{{ Birokrasi::formatTanggal($laporan->published_at ?? $laporan->created_at) }}</div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 kategori-empty-state">
                        <i class="fa-regular fa-file-lines fa-3x mb-3"></i>
                        <h4 class="fw-bold">Belum Ada Laporan</h4>
                        <p class="mb-0">Belum ada laporan yang diterbitkan pada kategori {{ $judulKategori }}.</p>
                    </div>
                @endforelse
            </div>

            <!-- Loader Roda Berputar untuk Render Laporan Bertahap (Batch 6 Card) -->
            <div id="laporanInfiniteLoader" class="berita-infinite-loader" style="display: none;">
                <div class="berita-spinner-wheel" aria-hidden="true"></div>
                <span class="berita-spinner-text">Memuat laporan lainnya...</span>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('laporanGrid');
    if (!grid) return;

    // 1. Layout Masonry Zigzag Dinamis (Panjang card mengikuti isi konten)
    function layoutMasonry() {
        const width = grid.clientWidth;
        let numCols = 3;
        if (width < 768) {
            numCols = 1;
        } else if (width < 992) {
            numCols = 2;
        }

        const cards = Array.from(grid.querySelectorAll('.berita-card-col:not(.berita-card-batch-hidden)'));
        if (cards.length === 0) return;

        if (numCols === 1) {
            grid.style.position = '';
            grid.style.height = '';
            cards.forEach(c => {
                c.style.position = '';
                c.style.width = '';
                c.style.top = '';
                c.style.left = '';
            });
            return;
        }

        const gap = 24;
        const colWidth = (width - gap * (numCols - 1)) / numCols;
        const colHeights = new Array(numCols).fill(0);

        grid.style.position = 'relative';

        cards.forEach((card, i) => {
            let targetCol = 0;
            if (i < numCols) {
                targetCol = i;
            } else {
                for (let c = 1; c < numCols; c++) {
                    if (colHeights[c] < colHeights[targetCol]) {
                        targetCol = c;
                    }
                }
            }

            const topPos = colHeights[targetCol];
            const leftPos = targetCol * (colWidth + gap);

            card.style.position = 'absolute';
            card.style.width = colWidth + 'px';
            card.style.top = topPos + 'px';
            card.style.left = leftPos + 'px';

            colHeights[targetCol] += card.offsetHeight + gap;
        });

        grid.style.height = Math.max(...colHeights) + 'px';
    }

    // Jalankan layout masonry segera dan saat window selesai memuat gambar
    layoutMasonry();
    window.addEventListener('load', layoutMasonry);

    let resizeTimer = null;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(layoutMasonry, 60);
    });

    // 2. Observer untuk Scroll Reveal: Meluncur naik dari bawah ke atas saat dijumpai scroll
    const revealObserver = ('IntersectionObserver' in window) ? new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                obs.unobserve(entry.target);
            }
        });
    }, {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.1
    }) : null;

    function attachReveal(el) {
        if (revealObserver) {
            revealObserver.observe(el);
        } else {
            el.classList.add('is-revealed');
        }
    }

    // Daftarkan card scroll-hide yang sudah ada di DOM (baris ke-2 dst)
    grid.querySelectorAll('.berita-card-scroll-hide:not(.berita-card-batch-hidden)').forEach(attachReveal);

    // 3. Infinite Scroll / Batch Loader (setiap 6 card)
    const hiddenCards = Array.from(grid.querySelectorAll('.berita-card-batch-hidden'));
    const loader = document.getElementById('laporanInfiniteLoader');
    if (!loader || hiddenCards.length === 0) return;

    let isLoading = false;
    const batchSize = 6;

    function renderNextBatch() {
        if (isLoading || hiddenCards.length === 0) return;
        isLoading = true;
        loader.style.display = 'flex';

        setTimeout(function () {
            const nextBatch = hiddenCards.splice(0, batchSize);
            nextBatch.forEach(function (cardCol) {
                cardCol.classList.remove('berita-card-batch-hidden');
            });

            // Hitung ulang posisi masonry untuk batch baru
            layoutMasonry();

            // Daftarkan card baru ke revealObserver
            nextBatch.forEach(function (cardCol) {
                attachReveal(cardCol);
            });

            loader.style.display = 'none';
            isLoading = false;

            if (hiddenCards.length === 0) {
                if (infiniteObserver) infiniteObserver.disconnect();
                window.removeEventListener('scroll', checkScrollFallback);
            }
        }, 500);
    }

    let infiniteObserver = null;
    if ('IntersectionObserver' in window) {
        infiniteObserver = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
                renderNextBatch();
            }
        }, {
            root: null,
            rootMargin: '250px',
            threshold: 0.05
        });
        infiniteObserver.observe(loader);
    }

    function checkScrollFallback() {
        if (!isLoading && hiddenCards.length > 0) {
            const rect = loader.getBoundingClientRect();
            if (rect.top <= window.innerHeight + 250) {
                renderNextBatch();
            }
        }

        // Fallback jika browser lambat trigger observer
        grid.querySelectorAll('.berita-card-scroll-hide:not(.is-revealed):not(.berita-card-batch-hidden)').forEach(function (el) {
            const r = el.getBoundingClientRect();
            if (r.top <= window.innerHeight - 30) {
                el.classList.add('is-revealed');
            }
        });
    }
    window.addEventListener('scroll', checkScrollFallback, { passive: true });
});
</script>
@endsection
