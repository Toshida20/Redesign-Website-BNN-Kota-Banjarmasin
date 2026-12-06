<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleHistory;
use App\Models\Comment;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    /**
     * Konfigurasi halaman kategori berita satker, dipetakan ke slug kategori di basis data.
     * Kunci array dipakai sebagai identitas kategori di dalam kode, sedangkan `path` menjadi
     * segmen URL-nya (tanpa segmen /berita). Empat bidang memakai slug kategorinya secara penuh
     * (/satker/bidang-rehabilitasi), kategori umum memakai nama pendek (/satker/utama), dan
     * Artikel serta Siaran Pers berada di root (/artikel).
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
     * Hanya tiga wadah media; Artikel dan Siaran Pers bukan jenis melainkan kategori
     * konten yang dipilih lewat widget Kategori. Kunci jenis sama dengan kunci satker.
     */
    public const JENIS_POSTINGAN = [
        'berita' => 'Berita',
        'foto' => 'Foto',
        'video' => 'Video',
    ];

    /**
     * Jenis berupa wadah media; jenis "berita" memakai kategori konten sebagai jalurnya.
     */
    public const JENIS_MEDIA = ['foto', 'video'];

    /**
     * Daftar nama bulan dalam Bahasa Indonesia untuk format tanggal
     */
    protected const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    /**
     * Tampilkan halaman daftar berita pada sebuah kategori satker
     */
    public function showSatkerCategory(string $satker)
    {
        $category = self::satkerConfig($satker);

        $articles = self::categoryQuery($category['category_slug'])
            ->with(['user', 'categories'])
            ->paginate(9);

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
     * Tampilkan halaman detail (wadah) sebuah berita
     */
    public function show(string $satker, string $slug)
    {
        $category = self::satkerConfig($satker);
        $article = self::findPublished($category['category_slug'], $slug);

        $article->increment('views_count');

        if (Auth::check()) {
            ArticleHistory::create([
                'user_id' => Auth::id(),
                'article_id' => $article->id,
            ]);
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

        $validated = $request->validate([
            'body' => 'required|string|min:3|max:1000',
        ], [
            'body.required' => 'Tanggapan wajib diisi.',
            'body.min' => 'Tanggapan minimal 3 karakter.',
            'body.max' => 'Tanggapan maksimal 1000 karakter.',
        ]);

        $komentar = Comment::create([
            'user_id' => Auth::id(),
            'article_id' => $article->id,
            'body' => $validated['body'],
            'is_approved' => false,
            'permission_status' => Comment::PERMISSION_PENDING,
        ]);

        $pesan = 'Tanggapan Anda terkirim dan langsung tampil untuk Anda. Tanggapan akan dipublikasikan setelah disetujui admin.';

        // Pengiriman lewat AJAX: halaman tidak berpindah, tanggapan baru cukup disisipkan di daftar.
        if ($request->expectsJson()) {
            return response()->json([
                'sukses' => true,
                'pesan' => $pesan,
                'tanggapan' => view('layouts.berita.partials.tanggapan-item', ['comment' => $komentar])->render(),
                'jumlah' => self::komentarTampil($article)->count(),
            ]);
        }

        return redirect()
            ->to(url(self::basePath($satker) . '/' . $slug))
            ->with('success', $pesan);
    }

    /**
     * Ambil konfigurasi satker dari slug URL, hentikan permintaan bila tidak dikenal
     */
    public static function satkerConfig(string $satker): array
    {
        if (!array_key_exists($satker, self::SATKERS)) {
            abort(404, 'Kategori berita tidak ditemukan.');
        }

        return self::SATKERS[$satker];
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
     * Cocokkan slug kategori basis data dengan kunci satker pada URL
     */
    public static function satkerFromCategorySlug(?string $categorySlug): ?string
    {
        foreach (self::SATKERS as $satker => $config) {
            if ($config['category_slug'] === $categorySlug) {
                return $satker;
            }
        }

        return null;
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
}
