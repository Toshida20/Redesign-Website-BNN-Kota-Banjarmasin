@php
    $currentSlug = $report->slug ?? '';

    // Ambil data dari basis data jika tersedia
    $dbTerkini = \App\Models\StatisticReport::where('status', 'published')
        ->where('slug', '!=', $currentSlug)
        ->orderByDesc('published_at')
        ->take(4)
        ->get();

    $dbPopuler = \App\Models\StatisticReport::where('status', 'published')
        ->where('slug', '!=', $currentSlug)
        ->orderByDesc('views_count')
        ->take(4)
        ->get();

    $laporanDokumen = route('lhkpn.laporan', 'jumlah-jenis-dan-gambaran-umum-pelanggaran-yang-dilaporkan');
    $laporanStatistik = url('/lhkpn-report');

    if ($dbTerkini->isNotEmpty()) {
        $latestNewsList = $dbTerkini->map(function ($item) {
            $thumb = $item->thumbnail ? asset(ltrim($item->thumbnail, '/')) : asset('images/bnn-featured-thumbnail.jpg');
            return [
                'image' => $thumb,
                'title' => $item->title,
                'date' => \App\Http\Controllers\BeritaController::formatTanggal($item->published_at ?? $item->created_at),
                'link' => route('lhkpn.report.show', $item->slug),
            ];
        })->all();
    } else {
        $latestNewsList = [
            [
                'image' => asset('images/bnn-featured-thumbnail.jpg'),
                'title' => 'Jumlah, Jenis, dan gambaran umum pelanggaran yang dilaporkan oleh masyarakat serta laporan penindakannya',
                'date' => '20 Agustus 2026',
                'link' => $laporanDokumen
            ],
            [
                'image' => asset('images/bnn-featured-thumbnail.jpg'),
                'title' => 'Jumlah, Jenis, dan gambaran umum pelanggaran yang dilaporkan oleh masyarakat serta laporan penindakannya',
                'date' => '18 Agustus 2026',
                'link' => $laporanDokumen
            ],
        ];
    }

    if ($dbPopuler->isNotEmpty()) {
        $popularNewsList = $dbPopuler->map(function ($item) {
            $thumb = $item->thumbnail ? asset(ltrim($item->thumbnail, '/')) : asset('images/bnn-featured-thumbnail.jpg');
            return [
                'image' => $thumb,
                'title' => $item->title,
                'date' => \App\Http\Controllers\BeritaController::formatTanggal($item->published_at ?? $item->created_at),
                'link' => route('lhkpn.report.show', $item->slug),
            ];
        })->all();
    } else {
        $popularNewsList = [
            [
                'image' => asset('images/bnn-featured-thumbnail.jpg'),
                'title' => 'Tahap Pelaksanaan Tahun 2026',
                'date' => '15 Agustus 2026',
                'link' => $laporanStatistik
            ],
            [
                'image' => asset('images/bnn-featured-thumbnail.jpg'),
                'title' => 'Tahap Pemilihan Tahun 2026',
                'date' => '20 Agustus 2026',
                'link' => $laporanStatistik
            ],
            [
                'image' => asset('images/bnn-featured-thumbnail.jpg'),
                'title' => 'BNN GANDENG APJII PERANGI PEREDARAN NARKOTIKA DI RUANG SIBER',
                'date' => '20 Agustus 2026',
                'link' => $laporanStatistik
            ],
        ];
    }
@endphp

<!-- Sidebar: Terkini & Populer -->
@if($pratinjau ?? false)
    {{-- Ikuti pratinjau berita: sidebar hanya thumbnail dummy + teks skeleton,
         bukan daftar laporan asli, supaya halaman murni pratinjau. --}}
    <div class="col-lg-4 px-lg-4 text-start" style="padding-right: 1.5rem !important; padding-left: 2.5rem !important; width: 380px;">
        @foreach(['Terkini', 'Populer'] as $judulSidebar)
            <h4 class="lkhpn-report-tagline {{ $loop->first ? '' : 'mt-4' }}">{{ $judulSidebar }}</h4>
            @for($i = 0; $i < 3; $i++)
                <div class="thumbnail-skeleton" aria-hidden="true">
                    <span class="skeleton-line skeleton-judul"></span>
                    <span class="skeleton-line skeleton-tanggal"></span>
                </div>
            @endfor
        @endforeach
    </div>
@else
<div class="col-lg-4 px-lg-4 text-start" style="padding-right: 1.5rem !important; padding-left: 2.5rem !important; width: 380px;">
    <h4 class="lkhpn-report-tagline">Terkini</h4>
    @foreach($latestNewsList as $latest)
        <a href="{{ $latest['link'] }}" class="thumbnail-lhkpn-report">
            <img src="{{ $latest['image'] }}" alt="Thumbnail">
            <div class="thumbnail-overlay">
                <h4>{{ $latest['title'] }}</h4>
                <p>{{ $latest['date'] }}</p>
            </div>
        </a>
    @endforeach

    <h4 class="lkhpn-report-tagline mt-4">Populer</h4>
    @foreach($popularNewsList as $popular)
        <a href="{{ $popular['link'] }}" class="thumbnail-lhkpn-report">
            <img src="{{ $popular['image'] }}" alt="Thumbnail">
            <div class="thumbnail-overlay">
                <h4>{{ $popular['title'] }}</h4>
                <p>{{ $popular['date'] }}</p>
            </div>
        </a>
    @endforeach
</div>
@endif
