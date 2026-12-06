<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * Konfigurasi halaman kategori berita satker, dipetakan ke slug kategori di basis data.
     * Kunci array dipakai sebagai identitas kategori di dalam kode, sedangkan `path` menjadi
     * segmen URL-nya (tanpa segmen /berita). Empat bidang memakai slug kategorinya secara penuh
     * (/satker/bidang-rehabilitasi), kategori umum memakai nama pendek (/satker/utama), dan
     * Artikel serta Siaran Pers berada di root (/artikel).
     *
     * Hanya kategori yang butuh halaman khusus yang didaftarkan di sini. Kategori lain — yaitu
     * yang dibuat author lewat widget Kategori pada form berita — diambil dari tabel `categories`
     * oleh satkerConfig() dan dilayani halaman daftar generik di /satker/{slug}.
     */
    protected const SATKERS = [
        'utama' => [
            'title' => 'Berita Utama',
            'view' => 'layouts.berita.berita-satker.utama.index',
            'description' => 'Kumpulan berita utama seputar informasi dan kegiatan Badan Narkotika Nasional Kota Banjarmasin.',
            'category_slug' => 'berita-utama',
            'path' => 'satker/utama',
        ],
        'kegiatan' => [
            'title' => 'Berita Kegiatan',
            'view' => 'layouts.berita.berita-satker.kegiatan.index',
            'description' => 'Dokumentasi dan liputan kegiatan operasional, sosialisasi, dan penyuluhan BNN Kota Banjarmasin.',
            'category_slug' => 'berita-kegiatan',
            'path' => 'satker/kegiatan',
        ],
        'unggulan' => [
            'title' => 'Unggulan',
            'view' => 'layouts.berita.berita-satker.unggulan.index',
            'description' => 'Berita pilihan yang sedang tampil di sorotan utama halaman beranda Badan Narkotika Nasional Kota Banjarmasin.',
            'category_slug' => 'berita-unggulan',
            'path' => 'unggulan',
        ],
        'kasubbag-umum' => [
            'title' => 'Bidang Sub Bagian Umum',
            'view' => 'layouts.berita.berita-satker.kasubbag-umum.index',
            'description' => 'Berita dan informasi terkini dari Sub Bagian Umum BNN Kota Banjarmasin.',
            'category_slug' => 'bidang-sub-bagian-umum',
            'path' => 'satker/bidang-sub-bagian-umum',
        ],
        'dayamas' => [
            'title' => 'Bidang Pencegahan dan Pemberdayaan Masyarakat (Dayamas)',
            'view' => 'layouts.berita.berita-satker.dayamas.index',
            'description' => 'Informasi program P4GN, advokasi, dan pemberdayaan masyarakat anti-narkoba.',
            'category_slug' => 'bidang-pencegahan-dan-pemberdayaan-masyarakat',
            'path' => 'satker/bidang-pencegahan-dan-pemberdayaan-masyarakat',
        ],
        'rehab' => [
            'title' => 'Bidang Rehabilitasi',
            'view' => 'layouts.berita.berita-satker.rehab.index',
            'description' => 'Layanan rehabilitasi medis dan sosial, pascarehabilitasi, serta pemulihan klien adiksi.',
            'category_slug' => 'bidang-rehabilitasi',
            'path' => 'satker/bidang-rehabilitasi',
        ],
        'berantas' => [
            'title' => 'Bidang Pemberantasan',
            'view' => 'layouts.berita.berita-satker.berantas.index',
            'description' => 'Operasi penindakan hukum dan pencegahan peredaran gelap narkotika di wilayah Kota Banjarmasin.',
            'category_slug' => 'bidang-pemberantasan',
            'path' => 'satker/bidang-pemberantasan',
        ],
        'foto' => [
            'title' => 'Foto',
            'view' => 'layouts.berita.berita-satker.foto.index',
            'description' => 'Dokumentasi foto kegiatan Badan Narkotika Nasional Kota Banjarmasin.',
            'category_slug' => 'berita-foto',
            'path' => 'satker/foto',
        ],
        'video' => [
            'title' => 'Video',
            'view' => 'layouts.berita.berita-satker.video.index',
            'description' => 'Dokumentasi video kegiatan dan sosialisasi Badan Narkotika Nasional Kota Banjarmasin.',
            'category_slug' => 'berita-video',
            'path' => 'satker/video',
        ],
        'artikel' => [
            'title' => 'Artikel',
            'view' => 'layouts.berita.berita-satker.artikel.index',
            'description' => 'Tulisan artikel seputar program P4GN dan isu narkotika dari Badan Narkotika Nasional Kota Banjarmasin.',
            'category_slug' => 'berita-artikel',
            'path' => 'artikel',
        ],
        'siaran-pers' => [
            'title' => 'Siaran Pers',
            'view' => 'layouts.berita.berita-satker.siaran-pers.index',
            'description' => 'Pengumuman dan pernyataan resmi Badan Narkotika Nasional Kota Banjarmasin untuk media massa.',
            'category_slug' => 'berita-siaran-pers',
            'path' => 'siaran-pers',
        ],
        // Kunci ini menghasilkan jalur /satker dan /satker/{slug}. Ia WAJIB tetap paling akhir:
        // /satker/{slug} memakai satu segmen bebas, jadi bila didaftarkan lebih awal ia menelan
        // /satker/utama, /satker/kegiatan, dan /satker/bidang-... yang baru dibuat setelahnya.
        'berita-satker' => [
            'title' => 'Berita Satker',
            'view' => 'layouts.berita.berita-satker.induk.index',
            'description' => 'Berita satuan kerja dari bidang mana pun; penulis menandai berita bidangnya dengan kategori ini.',
            'category_slug' => 'berita-satker',
            'path' => 'satker',
        ],
    ];

    /**
     * Jenis postingan tunggal yang dipilih penulis pada widget "Jenis Postingan".
     * Foto, Artikel, dan Siaran Pers bukan jenis melainkan kategori konten yang
     * dipilih lewat widget Kategori. Kunci jenis sama dengan kunci satker.
     */
    public const JENIS_POSTINGAN = [
        'berita' => 'Berita',
        'video' => 'Video',
    ];

    /**
     * Jenis berupa wadah media; jenis "berita" memakai kategori konten sebagai jalurnya.
     */
    public const JENIS_MEDIA = ['video'];

    /**
     * Kunci wadah memo konfigurasi kategori buatan author di container.
     */
    protected const REGISTRY_KATEGORI = 'berita.kategori-database';

    /**
     * Daftar nama bulan dalam Bahasa Indonesia untuk format tanggal
     */
    protected const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    /**
     * Segmen tunggal apa pun di bawah /satker: halaman kategori bila segmen itu sebuah kategori,
     * selain itu halaman detail berita pada agregat Berita Satker. Route /satker/{segmen} memanggil
     * method ini karena bentuk URL kategori dan bentuk URL berita sama-sama satu segmen.
     */
    public function tampilkanSegmenSatker(string $segmen)
    {
        if (self::adalahKategori($segmen)) {
            return $this->showSatkerCategory($segmen);
        }

        return $this->show('berita-satker', $segmen);
    }

    /**
     * Tampilkan halaman daftar berita pada sebuah kategori satker
     */
    public function showSatkerCategory(string $satker)
    {
        $category = self::satkerConfig($satker);

        $articles = self::categoryQuery($category['category_slug'])
            ->with(['user', 'categories'])
            ->get();

        return view($category['view'], [
            'categoryTitle' => $category['title'],
            'categorySlug'  => $satker,
            'categoryDesc'  => $category['description'],
            'articles'      => $articles,
        ]);
    }

    /**
     * Isi sorotan besar halaman beranda: berita berkategori Unggulan terbaru, dan bila slotnya
     * belum penuh ditutup dengan berita published terbaru lain supaya beranda tidak bolong.
     */
    public static function sorotanBeranda(int $maks = 4)
    {
        $sorotan = self::queryPublished('berita-unggulan')
            ->with(['user', 'categories'])
            ->limit($maks)
            ->get();

        if ($sorotan->count() < $maks) {
            $kecuali = $sorotan->pluck('id')->all();

            $cadangan = Article::query()
                ->where('articles.status', 'published')
                ->when($kecuali !== [], fn ($q) => $q->whereNotIn('articles.id', $kecuali))
                ->with(['user', 'categories'])
                ->orderByRaw('COALESCE(articles.published_at, articles.created_at) DESC')
                ->limit($maks - $sorotan->count())
                ->get();

            $sorotan = $sorotan->merge($cadangan);
        }

        return $sorotan;
    }

    /**
     * Isi news-section pada halaman beranda sesuai pengaturan editor.
     * Masing-masing section menampilkan:
     * - 'category': Model Category
     * - 'topPosts': 3 artikel utama terbaru dari kategori ini
     * - 'bottomPosts': 6 artikel rekomendasi dari kategori ini
     * Bila total berita kategori kurang dari 9, slot yang kurang diisi berita kategori lain agar tidak kosong.
     */
    public static function newsSectionsBeranda()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('homepage_news_sections')) {
            return collect();
        }

        $sections = \App\Models\HomepageNewsSection::with('category')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $result = collect();

        foreach ($sections as $section) {
            $category = $section->category;
            if (!$category) {
                continue;
            }

            // Ambil hingga 9 berita yang memiliki kategori ini
            $categoryPosts = Article::query()
                ->where('articles.status', 'published')
                ->whereHas('categories', function ($q) use ($category) {
                    $q->where('categories.id', $category->id);
                })
                ->with(['user', 'categories'])
                ->orderByRaw('COALESCE(articles.published_at, articles.created_at) DESC')
                ->limit(9)
                ->get();

            // Jika kurang dari 9, isi sisa slot dari berita kategori lain
            $totalFound = $categoryPosts->count();
            if ($totalFound < 9) {
                $excludeIds = $categoryPosts->pluck('id')->all();

                $cadangan = Article::query()
                    ->where('articles.status', 'published')
                    ->when(!empty($excludeIds), function ($q) use ($excludeIds) {
                        $q->whereNotIn('articles.id', $excludeIds);
                    })
                    ->with(['user', 'categories'])
                    ->orderByRaw('COALESCE(articles.published_at, articles.created_at) DESC')
                    ->limit(9 - $totalFound)
                    ->get();

                $combined = $categoryPosts->concat($cadangan);
            } else {
                $combined = $categoryPosts;
            }

            $topPosts = $combined->take(3);
            $bottomPosts = $combined->slice(3, 6);

            $result->push([
                'category' => $category,
                'topPosts' => $topPosts,
                'bottomPosts' => $bottomPosts,
            ]);
        }

        return $result;
    }

    /**
     * Tampilkan halaman detail (wadah) sebuah berita
     */
    public function show(string $satker, string $slug)
    {
        $category = self::satkerConfig($satker);
        $article = self::findPublished($category['category_slug'], $slug);

        $article->increment('views_count');
        if (Auth::check()) {
            \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $article);
        }

        $tanggal = $article->published_at ?? $article->created_at;

        // Kartu navigasi memakai berita sekategori lebih dulu; bila kategori hanya berisi satu
        // berita, jatuh ke seluruh berita published supaya pengunjung tetap punya jalan lanjutan.
        $sebelumnya = self::beritaSebelumnya($category['category_slug'], $tanggal, $article->id)
            ?? self::beritaSebelumnya(null, $tanggal, $article->id);

        $sesudahnya = self::beritaSesudahnya($category['category_slug'], $tanggal, $article->id)
            ?? self::beritaSesudahnya(null, $tanggal, $article->id);

        $terkini = self::sidebarTerkini($article);

        return view('layouts.berita.detail', [
            'article' => $article,
            'satker' => $satker,
            'category' => $category,
            'sebelumnya' => $sebelumnya,
            'sesudahnya' => $sesudahnya,
            'terkini' => $terkini,
            'populer' => self::sidebarPopuler($article, $satker),
            'comments' => self::komentarTampil($article)->get(),
            'catatanPos' => Auth::check() && Auth::user()->isStaff()
                ? $article->notes()->with('user.role')->get()
                : collect(),
        ]);
    }

    /**
     * Tanggapan yang layak tampil di halaman publik: yang sudah disetujui, plus milik penulis
     * sendiri yang masih menunggu persetujuan admin.
     */
    protected static function komentarTampil(Article $article)
    {
        return $article->comments()
            ->with('user')
            ->where(function ($query) {
                $query->where('is_approved', true);

                // Penulis tetap dapat melihat tanggapannya sendiri yang masih menunggu izin admin.
                if (Auth::check()) {
                    $query->orWhere(function ($own) {
                        $own->where('user_id', Auth::id())
                            ->where('permission_status', Comment::PERMISSION_PENDING);
                    });
                }
            })
            ->latest();
    }

    /**
     * Simpan tanggapan pada sebuah berita. Pengunjung wajib memiliki akun dan sudah masuk.
     */
    public function storeComment(Request $request, string $satker, string $slug)
    {
        $category = self::satkerConfig($satker);
        $article = self::findPublished($category['category_slug'], $slug);
        $redirectUrl = url(self::basePath($satker) . '/' . $slug);

        $guard = \App\Support\TanggapanAntiSpam::validateAndGuard(
            $request,
            Auth::user(),
            Comment::class,
            'article_id',
            $article->id,
            $redirectUrl,
            'berita'
        );

        if (!$guard['ok']) {
            return $guard['response'];
        }

        $komentar = Comment::create([
            'user_id' => Auth::id(),
            'article_id' => $article->id,
            'body' => $guard['body'],
            'is_approved' => false,
            'permission_status' => Comment::PERMISSION_PENDING,
        ]);

        \App\Support\TanggapanAntiSpam::recordSubmission(Auth::user());

        $pesan = 'Tanggapan Anda berhasil dikirim dan menunggu peninjauan admin.';

        if ($request->expectsJson()) {
            return response()->json([
                'sukses' => true,
                'pesan' => $pesan,
                'tanggapan' => view('layouts.berita.partials.tanggapan-item', ['comment' => $komentar])->render(),
                'jumlah' => self::komentarTampil($article)->count(),
            ]);
        }

        return redirect($redirectUrl)->with('success', $pesan);
    }

    /**
     * Ambil konfigurasi satker dari slug URL, hentikan permintaan bila tidak dikenal.
     */
    public static function satkerConfig(string $satker): array
    {
        if (isset(self::SATKERS[$satker])) {
            return self::SATKERS[$satker];
        }

        $kategori = self::kategoriDatabase()[$satker] ?? null;

        if ($kategori === null) {
            abort(404, 'Kategori berita tidak ditemukan.');
        }

        return $kategori;
    }

    /**
     * Konfigurasi halaman untuk setiap kategori basis data yang tidak punya entri di SATKERS,
     * yaitu kategori buatan author. Kuncinya slug kategorinya sendiri — sama seperti kunci satker,
     * jadi seluruh pemakai satkerConfig()/basePath()/detailUrl() tidak perlu tahu bedanya.
     * Dimuat sekali per permintaan (wadah: container) karena halaman daftar memakainya sekali dan
     * tabel berita membacanya per baris.
     */
    public static function kategoriDatabase(): array
    {
        if (!app()->bound(self::REGISTRY_KATEGORI)) {
            $konfigurasi = [];

            foreach (Category::where('is_active', true)->get() as $category) {
                if (in_array($category->slug, array_column(self::SATKERS, 'category_slug'), true)) {
                    continue;
                }

                $konfigurasi[$category->slug] = [
                    'title' => $category->name,
                    'view' => 'layouts.berita.template-kategori',
                    'description' => $category->description
                        ?: 'Kumpulan berita ' . mb_strtolower($category->name) . ' Badan Narkotika Nasional Kota Banjarmasin.',
                    'category_slug' => $category->slug,
                    'path' => 'satker/' . $category->slug,
                ];
            }

            app()->instance(self::REGISTRY_KATEGORI, $konfigurasi);
        }

        return app(self::REGISTRY_KATEGORI);
    }

    /**
     * Apakah sebuah segmen tunggal di bawah /satker adalah halaman kategori. Kategori registry
     * tidak perlu diperiksa di sini: loop jalurKategori() sudah mendaftarkan tiap jalurnya
     * sebagai rute persis, jadi segmen yang mendarat di pemisah ini hanyalah slug kategori
     * buatan author dan slug berita agregat — bentuk URL keduanya sama.
     */
    public static function adalahKategori(string $segmen): bool
    {
        return isset(self::kategoriDatabase()[$segmen]);
    }

    /**
     * Segmen URL yang sudah dipakai kategori terdaftar, baik sebagai kunci satker maupun sebagai
     * segmen terakhir jalur URL-nya (/satker/bidang-rehabilitasi memakai 'bidang-rehabilitasi').
     * Kategori buatan author tidak boleh memakai salah satunya, kalau tidak halaman kategori yang
     * lama dan yang baru berebut alamat yang sama.
     */
    public static function segmenTerpakai(): array
    {
        $segmen = array_keys(self::SATKERS);

        foreach (self::SATKERS as $config) {
            $segmen[] = Str::afterLast($config['path'], '/');
        }

        return array_values(array_unique($segmen));
    }

    /**
     * Slug kategori basis data milik jenis-jenis media, dipakai menyaring widget Kategori.
     */
    public static function slugJenisMedia(): array
    {
        return array_map(fn ($jenis) => self::SATKERS[$jenis]['category_slug'], self::JENIS_MEDIA);
    }

    /**
     * Apakah sebuah jenis/satker merupakan wadah media (bukan kategori konten).
     */
    public static function adalahJenisMedia(?string $jenis): bool
    {
        return in_array($jenis, self::JENIS_MEDIA, true);
    }

    /**
     * Query dasar berita published milik sebuah kategori, terurut dari yang terbaru.
     * Wadah media disaring lewat kolom jenis; kategori konten lewat relasi kategori.
     */
    protected static function categoryQuery(string $categorySlug)
    {
        $query = Article::query()->where('articles.status', 'published');

        $satker = self::satkerFromCategorySlug($categorySlug);
        if (self::adalahJenisMedia($satker)) {
            $query->where('articles.jenis', $satker);
        } else {
            $query->whereHas('categories', function ($q) use ($categorySlug) {
                $q->where('categories.slug', $categorySlug);
            });
        }

        return $query->orderByRaw('COALESCE(articles.published_at, articles.created_at) DESC');
    }

    /**
     * Berita terbaru milik sebuah satker, dipakai bagian "Berita Terbaru" di halaman bidang
     */
    public static function beritaTerbaru(string $satker, int $batas = 6)
    {
        return self::categoryQuery(self::satkerConfig($satker)['category_slug'])
            ->with(['user', 'categories'])
            ->limit($batas)
            ->get();
    }

    /**
     * Cari satu berita published pada kategori tujuan berdasarkan slug artikel
     */
    protected static function findPublished(string $categorySlug, string $slug): Article
    {
        $article = self::categoryQuery($categorySlug)
            ->where('articles.slug', $slug)
            ->with(['user', 'categories', 'images'])
            ->first();

        if (!$article) {
            abort(404, 'Berita tidak ditemukan.');
        }

        return $article;
    }

    /**
     * Berita satu langkah lebih lama, pada kategori tujuan atau pada seluruh berita bila null
     */
    protected static function beritaSebelumnya(?string $categorySlug, $tanggal, int $kecualiId): ?Article
    {
        return self::queryPublished($categorySlug, $kecualiId)
            ->whereRaw('COALESCE(articles.published_at, articles.created_at) < ?', [$tanggal])
            ->orderByRaw('COALESCE(articles.published_at, articles.created_at) DESC')
            ->with(['categories'])
            ->first();
    }

    /**
     * Berita satu langkah lebih baru, pada kategori tujuan atau pada seluruh berita bila null
     */
    protected static function beritaSesudahnya(?string $categorySlug, $tanggal, int $kecualiId): ?Article
    {
        return self::queryPublished($categorySlug, $kecualiId)
            ->whereRaw('COALESCE(articles.published_at, articles.created_at) > ?', [$tanggal])
            ->orderByRaw('COALESCE(articles.published_at, articles.created_at) ASC')
            ->with(['categories'])
            ->first();
    }

    /**
     * Query dasar berita published, opsional dibatasi satu kategori dan satu berita tertentu
     */
    protected static function queryPublished(?string $categorySlug = null, ?int $kecualiId = null)
    {
        $query = Article::query()->where('articles.status', 'published');

        if ($categorySlug !== null) {
            $satker = self::satkerFromCategorySlug($categorySlug);
            if (self::adalahJenisMedia($satker)) {
                $query->where('articles.jenis', $satker);
            } else {
                $query->whereHas('categories', function ($q) use ($categorySlug) {
                    $q->where('categories.slug', $categorySlug);
                });
            }
        }

        if ($kecualiId !== null) {
            $query->where('articles.id', '!=', $kecualiId);
        }

        return $query;
    }

    /**
     * Daftar berita terbaru untuk sidebar "Terkini"
     */
    public static function sidebarTerkini(Article $dibaca)
    {
        return Article::query()
            ->where('status', 'published')
            ->when($dibaca->id, fn ($query, $id) => $query->where('id', '!=', $id))
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(4)
            ->with(['categories'])
            ->get();
    }

    /**
     * Daftar berita paling banyak dibaca untuk sidebar "Populer", dibatasi pada
     * bidang/satker yang sama dengan berita yang sedang dibaca agar tiap bidang
     * menampilkan berita terpopulernya sendiri, bukan gabungan seluruh situs.
     */
    public static function sidebarPopuler(Article $dibaca, string $satker)
    {
        return self::categoryQuery(self::satkerConfig($satker)['category_slug'])
            ->when($dibaca->id, fn ($query, $id) => $query->where('articles.id', '!=', $id))
            ->reorder()
            ->orderByDesc('articles.views_count')
            ->orderByRaw('COALESCE(articles.published_at, articles.created_at) DESC')
            ->limit(6)
            ->with(['categories'])
            ->get();
    }

    /**
     * Cocokkan slug kategori basis data dengan kunci satker pada URL. Kategori buatan author
     * memakai slug-nya sendiri sebagai kunci, sama seperti konfigurasi yang dibuatkan
     * kategoriDatabase() di atas.
     */
    public static function satkerFromCategorySlug(?string $categorySlug): ?string
    {
        foreach (self::SATKERS as $satker => $config) {
            if ($config['category_slug'] === $categorySlug) {
                return $satker;
            }
        }

        return isset(self::kategoriDatabase()[$categorySlug]) ? $categorySlug : null;
    }

    /**
     * Segmen dasar URL sebuah kategori, diambil dari `path` pada konfigurasi
     */
    public static function basePath(string $satker): string
    {
        return self::satkerConfig($satker)['path'];
    }

    /**
     * Jalur URL seluruh kategori berita: kunci satker => segmen dasarnya
     */
    public static function jalurKategori(): array
    {
        $hasil = [];

        foreach (self::SATKERS as $satker => $config) {
            $hasil[$satker] = $config['path'];
        }

        return $hasil;
    }

    /**
     * URL halaman daftar berita sebuah kategori basis data, null bila bukan kategori satker
     */
    public static function categoryUrl(?string $categorySlug): ?string
    {
        $satker = self::satkerFromCategorySlug($categorySlug);

        return $satker ? url(self::basePath($satker)) : null;
    }

    /**
     * URL halaman detail sebuah berita
     */
    public static function detailUrl(Article $article, ?string $satker = null): string
    {
        $satker = $satker
            ?? (self::adalahJenisMedia($article->jenis) ? $article->jenis : null)
            ?? self::satkerFromCategorySlug($article->categories->first()?->slug)
            ?? 'utama';

        return url(self::basePath($satker) . '/' . $article->slug);
    }

    /**
     * URL tujuan pengiriman tanggapan sebuah berita
     */
    public static function tanggapanUrl(string $satker, string $slug): string
    {
        return url(self::basePath($satker) . '/' . $slug . '/tanggapan');
    }

    /**
     * Format tanggal berita dalam Bahasa Indonesia, misal "21 Agustus 2026"
     */
    public static function formatTanggal($date): string
    {
        if (!$date) {
            return '';
        }

        $carbon = $date instanceof \Carbon\CarbonInterface ? $date : \Carbon\Carbon::parse($date);

        return $carbon->format('d') . ' ' . self::BULAN[(int) $carbon->format('n')] . ' ' . $carbon->format('Y');
    }

    /**
     * URL gambar unggulan berita, memakai gambar cadangan bila belum dipasang
     */
    public static function gambarUtama(Article $article): string
    {
        return $article->featured_image
            ? asset(ltrim($article->featured_image, '/'))
            : asset(MediaPath::DEFAULT_UNGGULAN);
    }

    /**
     * URL video unggulan; bila berita belum punya video, gambar unggulannya
     * yang dipakai sebagai poster, sama seperti yang dilihat author di form.
     */
    public static function videoUtama(Article $article): string
    {
        return $article->featured_video
            ? asset(ltrim($article->featured_video, '/'))
            : self::gambarUtama($article);
    }

    /**
     * URL streaming video yang mendukung HTTP Range (206 Partial Content)
     * agar progress bar dapat dimundurkan dan dimajukan di semua server.
     */
    public static function videoStreamUrl(Article $article): string
    {
        if (!$article->featured_video) {
            return self::gambarUtama($article);
        }

        if (Str::startsWith($article->featured_video, ['http://', 'https://'])) {
            return $article->featured_video;
        }

        return route('media.video', ['path' => ltrim($article->featured_video, '/')]);
    }

    /**
     * Streaming berkas video dengan dukungan HTTP Range (Accept-Ranges & 206 Partial Content).
     */
    public function streamVideo(Request $request, string $path)
    {
        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if ($clean === '' || Str::contains($clean, '..')) {
            abort(404);
        }

        $candidate = null;
        $allowedRoots = [];

        if (Str::startsWith($clean, 'storage/')) {
            $candidate = storage_path('app/public/' . Str::after($clean, 'storage/'));
            $allowedRoots[] = realpath(storage_path('app/public'));
        } elseif (Str::startsWith($clean, 'images/')) {
            $candidate = public_path($clean);
            $allowedRoots[] = realpath(public_path('images'));
        } else {
            abort(404);
        }

        $fullPath = $candidate ? realpath($candidate) : false;
        $validRoot = false;
        if ($fullPath && is_file($fullPath)) {
            foreach ($allowedRoots as $root) {
                if ($root && Str::startsWith($fullPath, $root . DIRECTORY_SEPARATOR)) {
                    $validRoot = true;
                    break;
                }
            }
        }

        if (!$validRoot) {
            abort(404);
        }

        $size = filesize($fullPath);
        $mime = @mime_content_type($fullPath) ?: 'video/mp4';
        $start = 0;
        $end = $size - 1;
        $status = 200;

        $rangeHeader = (string) $request->header('Range', '');
        if ($rangeHeader !== '' && preg_match('/bytes=(\d*)-(\d*)/i', $rangeHeader, $m)) {
            if ($m[1] === '' && $m[2] !== '') {
                $suffix = (int) $m[2];
                $start = max(0, $size - $suffix);
                $end = $size - 1;
            } else {
                $start = $m[1] !== '' ? (int) $m[1] : 0;
                $end = $m[2] !== '' ? min($size - 1, (int) $m[2]) : ($size - 1);
            }

            if ($start > $end || $start >= $size) {
                return response('', 416, [
                    'Content-Range' => 'bytes */' . $size,
                    'Accept-Ranges' => 'bytes',
                ]);
            }

            $status = 206;
        }

        $length = $end - $start + 1;
        $headers = [
            'Content-Type' => $mime,
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $length,
            'Cache-Control' => 'public, max-age=86400',
        ];
        if ($status === 206) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        return response()->stream(function () use ($fullPath, $start, $length) {
            $fh = fopen($fullPath, 'rb');
            if (!$fh) {
                return;
            }
            fseek($fh, $start);
            $remaining = $length;
            while ($remaining > 0 && !feof($fh)) {
                $chunk = fread($fh, min(65536, $remaining));
                if ($chunk === false || $chunk === '') {
                    break;
                }
                echo $chunk;
                $remaining -= strlen($chunk);
                if (ob_get_level() > 0) {
                    @ob_flush();
                }
                flush();
            }
            fclose($fh);
        }, $status, $headers);
    }
}
