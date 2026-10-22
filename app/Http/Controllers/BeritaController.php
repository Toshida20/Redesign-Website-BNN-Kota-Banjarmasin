<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Daftar konfigurasi kategori berita satker beserta kata kunci tag terkait
     */
    protected array $categories = [
        'utama' => [
            'title' => 'Berita Utama',
            'view' => 'layouts.berita.berita-satker.utama.index',
            'description' => 'Kumpulan berita utama seputar informasi dan kegiatan Badan Narkotika Nasional Kota Banjarmasin.',
            'tag_keywords' => ['Berita Utama', 'Utama'],
        ],
        'kegiatan' => [
            'title' => 'Berita Kegiatan',
            'view' => 'layouts.berita.berita-satker.kegiatan.index',
            'description' => 'Dokumentasi dan liputan kegiatan operasional, sosialisasi, dan penyuluhan BNN Kota Banjarmasin.',
            'tag_keywords' => ['Berita Kegiatan', 'Kegiatan'],
        ],
        'kassubag-umum' => [
            'title' => 'Kassubag Umum',
            'view' => 'layouts.berita.berita-satker.kassubag-umum.index',
            'description' => 'Berita dan informasi terkini dari Sub Bagian Umum BNN Kota Banjarmasin.',
            'tag_keywords' => ['Kassubag Umum', 'Sub Bagian Umum', 'Bagian Umum', 'Umum'],
        ],
        'dayamas' => [
            'title' => 'Bidang Pencegahan dan Pemberdayaan Masyarakat (Dayamas)',
            'view' => 'layouts.berita.berita-satker.dayamas.index',
            'description' => 'Informasi program P4GN, advokasi, dan pemberdayaan masyarakat anti-narkoba.',
            'tag_keywords' => ['Dayamas', 'Pencegahan dan Pemberdayaan Masyarakat', 'Pencegahan', 'Pemberdayaan Masyarakat'],
        ],
        'rehab' => [
            'title' => 'Bidang Rehabilitasi',
            'view' => 'layouts.berita.berita-satker.rehab.index',
            'description' => 'Layanan rehabilitasi medis dan sosial, pascarehabilitasi, serta pemulihan klien adiksi.',
            'tag_keywords' => ['Bidang Rehabilitasi', 'Rehabilitasi', 'Rehab'],
        ],
        'berantas' => [
            'title' => 'Bidang Pemberantasan',
            'view' => 'layouts.berita.berita-satker.berantas.index',
            'description' => 'Operasi penindakan hukum dan pencegahan peredaran gelap narkotika di wilayah Kota Banjarmasin.',
            'tag_keywords' => ['Bidang Pemberantasan', 'Pemberantasan', 'Berantas'],
        ],
    ];

    /**
     * Tampilkan halaman kategori berita satker berdasarkan slug kategori
     * Berita difilter secara ketat hanya jika memiliki tag yang sesuai dengan kategori.
     */
    public function showSatkerCategory(string $slug)
    {
        if (!array_key_exists($slug, $this->categories)) {
            abort(404, 'Kategori berita tidak ditemukan.');
        }

        $category = $this->categories[$slug];
        $categoryTitle = $category['title'];
        $viewPath = $category['view'];

        // Ambil kumpulan artikel (wadah data simulasi sebelum modul author/CMS aktif)
        $allArticles = $this->getAllSampleArticles();

        // Filter berita: hanya tampilkan berita yang memiliki tag sesuai dengan kategori halaman ini
        $filteredArticles = array_values(array_filter($allArticles, function ($article) use ($category) {
            $tags = $article['tags'] ?? [];
            return $this->matchesCategory($tags, $category);
        }));

        return view($viewPath, [
            'categoryTitle' => $categoryTitle,
            'categorySlug'  => $slug,
            'categoryDesc'  => $category['description'],
            'articles'      => $filteredArticles,
        ]);
    }

    /**
     * Memeriksa apakah sebuah berita memiliki setidaknya satu tag yang cocok dengan kategori tujuan
     */
    protected function matchesCategory(array $articleTags, array $categoryConfig): bool
    {
        $categoryTitle = mb_strtolower(trim($categoryConfig['title']));
        $keywords = array_map(fn($k) => mb_strtolower(trim($k)), $categoryConfig['tag_keywords'] ?? []);

        foreach ($articleTags as $rawTag) {
            $tag = mb_strtolower(trim($rawTag));

            // Cocokkan persis judul kategori
            if ($tag === $categoryTitle) {
                return true;
            }

            // Cocokkan dengan keyword kategori
            foreach ($keywords as $keyword) {
                if ($tag === $keyword) {
                    return true;
                }

                // Cocokkan bila kata kunci terkandung sebagai kata lengkap
                if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/iu', $tag)) {
                    return true;
                }

                // Cocokkan bila tag terkandung dalam keyword atau sebaliknya
                if (mb_strlen($tag) >= 4 && str_contains($keyword, $tag)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Resolusi URL rute kategori berita berdasarkan nama tag (untuk navigasi badge tag yang dapat diklik)
     */
    public static function getTagUrl(string $tagName): ?string
    {
        $normalized = mb_strtolower(trim($tagName));

        if (str_contains($normalized, 'utama')) {
            return route('berita.satker.utama');
        }
        if (str_contains($normalized, 'kegiatan')) {
            return route('berita.satker.kegiatan');
        }
        if (str_contains($normalized, 'umum') || str_contains($normalized, 'kassubag')) {
            return route('berita.satker.kassubag-umum');
        }
        if (str_contains($normalized, 'dayamas') || str_contains($normalized, 'pencegahan') || str_contains($normalized, 'pemberdayaan')) {
            return route('berita.satker.dayamas');
        }
        if (str_contains($normalized, 'rehab')) {
            return route('berita.satker.rehab');
        }
        if (str_contains($normalized, 'berantas') || str_contains($normalized, 'pemberantasan')) {
            return route('berita.satker.berantas');
        }

        return null;
    }

    /**
     * Master data contoh/dummy berita untuk wadah visual sesuai mockup
     */
    private function getAllSampleArticles(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'BNN GANDENG APJII PERANGI PEREDARAN NARKOTIKA DI RUANG SIBER',
                'slug' => 'bnn-gandeng-apjii-perangi-peredaran-narkotika-di-ruang-siber',
                'tags' => ['Berita Utama', 'Berita Satker', 'Bidang Pemberantasan', 'Bidang Hukum dan Kerjasama'],
                'excerpt' => 'Peredaran narkotika melalui internet (cybertrafficking) menjadi ancaman yang kian nyata seiring pesatnya perkembangan teknologi digital...',
                'author' => 'Humas BNN Kota',
                'date' => '03 Sep 2026',
                'image' => asset('images/contents/Berita-1.jpeg'),
            ],
            [
                'id' => 2,
                'title' => 'BNN HARMONISASI NSPK MANAJEMEN REHABILITASI BERKELANJUTAN BERBASIS KETERPULIHAN',
                'slug' => 'bnn-harmonisasi-nspk-manajemen-rehabilitasi-berkelanjutan-berbasis-keterpulihan',
                'tags' => ['Berita Utama', 'Berita Satker', 'Bidang Rehabilitasi'],
                'excerpt' => 'Badan Narkotika Nasional (BNN) terus memperkuat tata kelola penyelenggaraan rehabilitasi melalui penyusunan Norma, Standar, Prosedur, dan Kriteria pemulihan ketergantungan...',
                'author' => 'Humas BNN Kota',
                'date' => '02 Sep 2026',
                'image' => asset('images/contents/Berita-2.jpeg'),
            ],
            [
                'id' => 3,
                'title' => 'KOMISI III DPR RI DUKUNG PENGUATAN ANGGARAN BNN HADAPI ANCAMAN NARKOTIKA',
                'slug' => 'komisi-iii-dpr-ri-dukung-penguatan-anggaran-bnn-hadapi-ancaman-narkotika',
                'tags' => ['Berita Utama', 'Berita Satker', 'Bidang Pemberantasan', 'Bidang Hukum dan Kerjasama'],
                'excerpt' => 'Komisi III DPR RI mendukung penguatan anggaran Badan Narkotika Nasional (BNN) untuk menghadapi ancaman peredaran narkotika yang kian terorganisir...',
                'author' => 'Humas BNN Kota',
                'date' => '01 Sep 2026',
                'image' => asset('images/contents/Berita-3.jpeg'),
            ],
            [
                'id' => 4,
                'title' => 'BNN KOTA BANJARMASIN GELAR SOSIALISASI P4GN DI LINGKUNGAN PENDIDIKAN DAN MASYARAKAT',
                'slug' => 'bnn-kota-banjarmasin-gelar-sosialisasi-p4gn-lingkungan-pendidikan',
                'tags' => ['Berita Kegiatan', 'Berita Satker', 'Dayamas', 'Pencegahan dan Pemberdayaan Masyarakat'],
                'excerpt' => 'Sebagai upaya mewujudkan Kota Banjarmasin Bersih Narkoba (BERSINAR), tim Dayamas menyelenggarakan sosialisasi bahaya narkoba kepada pelajar dan kelompok warga...',
                'author' => 'Humas BNN Kota',
                'date' => '30 Agu 2026',
                'image' => asset('images/contents/Berita-1.jpeg'),
            ],
            [
                'id' => 5,
                'title' => 'LAYANAN SKHPN DAN REHABILITASI RAWAT JALAN KLINIK PRATAMA BNN KOTA BANJARMASIN TERUS DIOPTIMALKAN',
                'slug' => 'layanan-skhpn-dan-rehabilitasi-rawat-jalan-klinik-pratama-bnn',
                'tags' => ['Berita Kegiatan', 'Berita Satker', 'Bidang Rehabilitasi'],
                'excerpt' => 'Klinik Pratama BNN Kota Banjarmasin memastikan pelayanan rehabilitasi medis rawat jalan serta penerbitan SKHPN berlangsung secara profesional, transparan, dan humanis...',
                'author' => 'Humas BNN Kota',
                'date' => '28 Agu 2026',
                'image' => asset('images/contents/Berita-2.jpeg'),
            ],
            [
                'id' => 6,
                'title' => 'SUB BAGIAN UMUM GELAR RAPAT KOORDINASI PENATAAN ASET DAN AKUNTABILITAS KINERJA BNN',
                'slug' => 'sub-bagian-umum-gelar-rapat-koordinasi-penataan-aset',
                'tags' => ['Berita Kegiatan', 'Berita Satker', 'Kassubag Umum', 'Sub Bagian Umum'],
                'excerpt' => 'Sub Bagian Umum BNN Kota Banjarmasin melaksanakan koordinasi pengelolaan sarana prasarana serta penatausahaan BMN guna mendukung kelancaran operasional dinas...',
                'author' => 'Humas BNN Kota',
                'date' => '25 Agu 2026',
                'image' => asset('images/contents/Berita-3.jpeg'),
            ],
            [
                'id' => 7,
                'title' => 'WORKSHOP KETAHANAN KELUARGA ANTI NARKOBA BERSAMA TOKOH MASYARAKAT BANJARMASIN',
                'slug' => 'workshop-ketahanan-keluarga-anti-narkoba-banjarmasin',
                'tags' => ['Berita Kegiatan', 'Bidang Pencegahan dan Pemberdayaan Masyarakat (Dayamas)'],
                'excerpt' => 'Melalui program ketahanan keluarga, BNN mengajak keluarga dan kader pemuda menjadi benteng utama pencegahan penyalahgunaan narkoba di tingkat kelurahan...',
                'author' => 'Humas BNN Kota',
                'date' => '22 Agu 2026',
                'image' => asset('images/contents/Berita-1.jpeg'),
            ],
            [
                'id' => 8,
                'title' => 'PATROLI GABUNGAN DAN PENINDAKAN JARINGAN PEREDARAN GELAP NARKOTIKA BANJARMASIN',
                'slug' => 'patroli-gabungan-dan-penindakan-jaringan-peredaran-gelap-narkotika',
                'tags' => ['Bidang Pemberantasan', 'Pemberantasan', 'Berita Satker'],
                'excerpt' => 'Tim Bidang Pemberantasan berhasil menggagalkan peredaran narkotika dalam operasi penindakan terkoordinasi di pintu masuk perbatasan kota...',
                'author' => 'Humas BNN Kota',
                'date' => '20 Agu 2026',
                'image' => asset('images/contents/Berita-2.jpeg'),
            ],
            [
                'id' => 9,
                'title' => 'PEMELIHARAAN SISTEM INFORMASI DAN MANAJEMEN KANTOR BNN KOTA BANJARMASIN TAHUN 2026',
                'slug' => 'pemeliharaan-sistem-informasi-dan-manajemen-kantor-bnn-2026',
                'tags' => ['Kassubag Umum', 'Berita Satker'],
                'excerpt' => 'Optimalisasi perangkat kerja digital dan sarana kepegawaian dipacu oleh Bagian Umum untuk menjamin efisiensi birokrasi dan pelayanan publik...',
                'author' => 'Humas BNN Kota',
                'date' => '18 Agu 2026',
                'image' => asset('images/contents/Berita-3.jpeg'),
            ],
        ];
    }
}
