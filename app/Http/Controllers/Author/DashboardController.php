<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\MediaLibrary;
use App\Models\NavbarItem;
use App\Support\AltText;
use App\Support\BacaJuga;
use App\Support\MediaPath;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Daftar nama bulan dalam Bahasa Indonesia
     */
    protected array $bulanList = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * Tampilan Halaman "Semua Postingan Berita" Dashboard Author
     */
    public function index(Request $request)
    {
        $selectedJenis = strtolower((string) $request->input('jenis', 'semua'));
        if (!in_array($selectedJenis, ['semua', 'berita', 'foto', 'video'], true)) {
            $selectedJenis = 'semua';
        }

        $selectedKategori = $request->input('kategori');
        $selectedTanggal = $request->input('tanggal');
        $selectedBulan = $request->input('bulan');
        $selectedTahun = $request->input('tahun');
        $searchTerm = $request->input('search', '');
        $sortOrder = strtolower($request->input('order', 'desc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'desc';
        }

        $query = Article::with(['user', 'categories'])->withCount([
            'notes' => fn ($nq) => $nq->whereNull('resolved_at'),
            'comments as recent_tanggapan_count' => fn ($cq) => $cq->where('created_at', '>=', now()->subHours(24)),
        ]);

        if ($selectedJenis !== 'semua') {
            $query->where('jenis', $selectedJenis);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($sq) use ($search) {
                $sq->where('title', 'like', "%{$search}%")
                   ->orWhereHas('user', function ($uq) use ($search) {
                       $uq->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                   });
            });
        }

        if (!empty($selectedKategori) && $selectedKategori !== 'Semua Kategori') {
            $query->whereHas('categories', function ($cq) use ($selectedKategori) {
                $cq->where('id', $selectedKategori)
                   ->orWhere('name', $selectedKategori)
                   ->orWhere('slug', $selectedKategori);
            });
        }

        if (!empty($selectedTanggal) && $selectedTanggal !== 'Semua Tanggal') {
            $tgl = (int) $selectedTanggal;
            if ($tgl > 0 && $tgl <= 31) {
                $query->whereDay('created_at', $tgl);
            }
        }
        if (!empty($selectedBulan) && $selectedBulan !== 'Semua Bulan') {
            $bln = (int) $selectedBulan;
            if ($bln > 0 && $bln <= 12) {
                $query->whereMonth('created_at', $bln);
            }
        }
        if (!empty($selectedTahun) && $selectedTahun !== 'Semua Tahun') {
            $thn = (int) $selectedTahun;
            if ($thn > 2000) {
                $query->whereYear('created_at', $thn);
            }
        }

        $query->orderBy('created_at', $sortOrder);
        $articles = $query->paginate(10)->withQueryString();
        \App\Models\ContentNotificationRead::attachUnreadFlags(Auth::user(), $articles);

        // Siapkan referensi filter dengan urutan sesuai mockup
        $desiredOrder = [
            'Unggulan',
            'Berita Satker',
            'Berita Utama',
            'Berita Kegiatan',
            'Bidang Sub Bagian Umum',
            'Bidang Pemberantasan',
            'Bidang Rehabilitasi',
            'Bidang Pencegahan Dan Pemberdayaan Masyarakat'
        ];
        $categories = Category::where('is_active', true)->get()->sortBy(function ($cat) use ($desiredOrder) {
            $idx = array_search($cat->name, $desiredOrder);
            return $idx === false ? 999 : $idx;
        })->values();
        $kategoriKonten = $categories->reject(fn ($cat) => in_array($cat->slug, BeritaController::slugJenisMedia(), true))->values();
        $jenisList = BeritaController::JENIS_POSTINGAN;
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];
        $tanggalList = range(1, 31);
        $searchTerm = $request->input('search', '');

        // Media Library khusus untuk modal gambar unggulan berita
        $mediaItems = MediaLibrary::where('category', 'berita')->latest()->get();

        return view('author.dashboard', compact(
            'articles',
            'categories',
            'kategoriKonten',
            'jenisList',
            'bulanList',
            'tahunList',
            'tanggalList',
            'selectedJenis',
            'selectedKategori',
            'selectedTanggal',
            'selectedBulan',
            'selectedTahun',
            'sortOrder',
            'searchTerm',
            'mediaItems'
        ));
    }

    /**
     * Tampilan Halaman "Tambahkan Postingan Berita"
     */
    public function create()
    {
        // Urutkan kategori sesuai desain mockup
        $desiredOrder = [
            'Unggulan',
            'Berita Satker',
            'Berita Utama',
            'Berita Kegiatan',
            'Bidang Sub Bagian Umum',
            'Bidang Pemberantasan',
            'Bidang Rehabilitasi',
            'Bidang Pencegahan Dan Pemberdayaan Masyarakat'
        ];
        $categories = Category::where('is_active', true)->get()->sortBy(function ($cat) use ($desiredOrder) {
            $idx = array_search($cat->name, $desiredOrder);
            return $idx === false ? 999 : $idx;
        })->values();
        $categories = $categories->reject(fn ($cat) => in_array($cat->slug, BeritaController::slugJenisMedia(), true))->values();
        $jenisList = BeritaController::JENIS_POSTINGAN;

        // Media Library khusus untuk modal gambar unggulan berita
        $mediaItems = MediaLibrary::where('category', 'berita')->latest()->get();
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];

        // Kandidat penyisip "Baca juga" di editor: hanya berita published.
        $bacaJugaArtikel = Article::where('status', 'published')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get(['slug', 'title']);

        $article = null;

        return view('author.articles.create', compact('article', 'categories', 'jenisList', 'mediaItems', 'bulanList', 'tahunList', 'bacaJugaArtikel'));
    }

    /**
     * Kategori berita baru dari tombol "+" di widget Kategori form tambahkan/sunting berita.
     * Author hanya mengisi nama; slug dibuat otomatis dan tidak boleh menabrak segmen URL
     * kategori yang sudah ada. Baris navbar_items-nya langsung dibuat agar kategori baru siap
     * diseret editor ke menu mana pun di Pengaturan Menu.
     */
    public function storeKategori(Request $request)
    {
        $data = $request->validate(
            ['nama' => 'required|string|max:100'],
            [
                'nama.required' => 'Nama kategori wajib diisi.',
                'nama.max' => 'Nama kategori maksimal 100 karakter.',
            ]
        );

        $nama = trim($data['nama']);
        $slug = Str::slug($nama);

        if ($slug === '' || in_array($slug, BeritaController::segmenTerpakai(), true) || Category::where('slug', $slug)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Nama kategori itu sudah dipakai. Pakai nama lain.',
            ], 422);
        }

        $category = DB::transaction(function () use ($nama, $slug) {
            $category = Category::create([
                'name' => $nama,
                'slug' => $slug,
                'is_active' => true,
            ]);

            NavbarItem::create([
                'source' => NavbarItem::SUMBER_KATEGORI,
                'source_id' => $category->id,
            ]);

            return $category;
        });

        return response()->json([
            'success' => true,
            'kategori' => [
                'nilai' => $category->id,
                'nama' => $category->name,
                'url' => url('satker/' . $category->slug),
            ],
        ]);
    }

    /**
     * Tampilan Halaman "Sunting Postingan Berita" — form yang sama dengan Tambahkan
     * Postingan, tetapi terisi berita terpilih agar teks dan media bisa direvisi.
     */
    public function edit(Article $article)
    {
        $desiredOrder = [
            'Unggulan',
            'Berita Satker',
            'Berita Utama',
            'Berita Kegiatan',
            'Bidang Sub Bagian Umum',
            'Bidang Pemberantasan',
            'Bidang Rehabilitasi',
            'Bidang Pencegahan Dan Pemberdayaan Masyarakat'
        ];
        $categories = Category::where('is_active', true)->get()->sortBy(function ($cat) use ($desiredOrder) {
            $idx = array_search($cat->name, $desiredOrder);
            return $idx === false ? 999 : $idx;
        })->values();
        $categories = $categories->reject(fn ($cat) => in_array($cat->slug, BeritaController::slugJenisMedia(), true))->values();
        $jenisList = BeritaController::JENIS_POSTINGAN;

        $mediaItems = MediaLibrary::where('category', 'berita')->latest()->get();
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];

        // Kandidat "Baca juga": berita published selain berita yang sedang disunting.
        $bacaJugaArtikel = Article::where('status', 'published')
            ->where('id', '!=', $article->id)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get(['slug', 'title']);

        $article->load(['categories', 'images', 'notes.user.role']);
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $article);

        return view('author.articles.create', compact('article', 'categories', 'jenisList', 'mediaItems', 'bulanList', 'tahunList', 'bacaJugaArtikel'));
    }

    public function previewSaved(Article $article)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $article);
        $article->load(['user', 'categories', 'images', 'notes.user.role']);
        $satker = BeritaController::adalahJenisMedia($article->jenis)
            ? $article->jenis
            : (BeritaController::satkerFromCategorySlug($article->categories->first()?->slug) ?? 'utama');

        return view('layouts.berita.detail', [
            'article' => $article,
            'satker' => $satker,
            'category' => BeritaController::satkerConfig($satker),
            'sebelumnya' => null,
            'sesudahnya' => null,
            'terkini' => collect(),
            'populer' => collect(),
            'comments' => collect(),
            'catatanPos' => $article->notes,
            'pratinjau' => true,
        ]);
    }

    /**
     * Pratinjau berita yang sedang disusun. Form dikirim ke sini, dibangun
     * menjadi model bayangan yang tidak pernah disimpan ke database, lalu
     * dirender dengan tampilan detail publik yang sebenarnya.
     */
    public function preview(Request $request)
    {
        $jenis = array_key_exists((string) $request->input('jenis'), BeritaController::JENIS_POSTINGAN)
            ? (string) $request->input('jenis')
            : 'berita';

        $categories = Category::whereIn('id', array_filter((array) $request->input('category_ids', [])))->get();

        $article = new Article([
            'user_id' => Auth::id(),
            'title' => trim((string) $request->input('title', '')) ?: 'Judul Belum Diisi',
            'slug' => Str::slug((string) $request->input('title', '')) ?: 'pratinjau',
            'content' => (string) $request->input('content', ''),
            'featured_image' => $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN,
            'featured_video' => $request->input('featured_video') ?: null,
            'status' => 'published',
            'jenis' => $jenis,
            'published_at' => now(),
        ]);

        // Relasi diisi manual: berita ini belum punya baris di database, jadi penulis,
        // kategori, dan galerinya diambil apa adanya dari isian form.
        $article->setRelation('user', Auth::user());
        $article->setRelation('categories', $categories);
        $article->setRelation('images', collect(array_values(array_filter((array) $request->input('gallery_images', []))))
            ->values()
            ->map(fn ($path, $index) => new ArticleImage([
                'file_path' => $path,
                'sort_order' => $index,
            ])));

        // Jalur halaman detail mengikuti jenis; jenis berita memakai kategori pertamanya.
        $satker = BeritaController::adalahJenisMedia($jenis)
            ? $jenis
            : (BeritaController::satkerFromCategorySlug($categories->first()?->slug) ?? 'utama');

        return view('layouts.berita.detail', [
            'article' => $article,
            'satker' => $satker,
            'category' => BeritaController::satkerConfig($satker),
            'sebelumnya' => null,
            'sesudahnya' => null,
            'terkini' => BeritaController::sidebarTerkini($article),
            'populer' => BeritaController::sidebarPopuler($article, $satker),
            'comments' => collect(),
            'pratinjau' => true,
        ]);
    }

    /**
     * Menyimpan Berita Baru dari Form Tambahkan Postingan
     */
    public function store(Request $request)
    {
        $status = ($request->input('action') === 'draft') ? 'draft' : 'published';
        $akanTerbit = $status === 'published';

        $jenis = (string) $request->input('jenis', 'berita');
        if (!array_key_exists($jenis, BeritaController::JENIS_POSTINGAN)) {
            $jenis = 'berita';
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'content' => $akanTerbit ? 'required|string' : 'nullable|string',
            'action' => 'nullable|string|in:publish,draft',
            'jenis' => 'nullable|in:' . implode(',', array_keys(BeritaController::JENIS_POSTINGAN)),
            'category_ids' => ($akanTerbit && $jenis === 'berita') ? 'required|array' : 'nullable|array',
            'category_ids.*' => 'integer',
            'featured_image' => 'nullable|string',
            'featured_video' => 'nullable|string|max:255',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|string|max:255',
        ], [
            'content.required' => 'Isi berita tidak boleh kosong saat menerbitkan.',
            'category_ids.required' => 'Pilih minimal satu kategori saat menerbitkan.',
        ]);

        $baseSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $baseSlug ?: 'berita-' . time();
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Kolom content NOT NULL dan ConvertEmptyStringsToNull mengubah body kosong menjadi null,
        // sehingga draf tanpa isi akan gagal simpan bila tidak dipaksa ke string kosong.
        $content = (string) $request->input('content', '');
        $excerpt = Str::limit(BacaJuga::strip(strip_tags($content)), 150);

        $article = Article::create([
            'user_id' => Auth::id() ?? 1,
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'featured_image' => $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN,
            'featured_video' => $request->input('featured_video') ?: null,
            'status' => $status,
            'jenis' => $jenis,
            'published_at' => ($status === 'published') ? now() : null,
            'notif_published_at' => ($status === 'published') ? now() : null,
            'views_count' => 0,
            'is_featured' => false,
        ]);

        // Sync kategori
        if (!empty($validated['category_ids'])) {
            $article->categories()->sync($validated['category_ids']);
        }

        // Gambar galeri hanya dikirim form saat kategori Foto aktif; input kosong berarti galeri dikosongkan.
        $this->sinkronGaleri($article, (array) ($validated['gallery_images'] ?? []));

        return redirect()->route('author.dashboard')->with('success', 'Berita "' . $article->title . '" berhasil ' . ($status === 'published' ? 'diterbitkan.' : 'disimpan sebagai draft.'));
    }

    /**
     * Memperbarui Berita dari Modal Edit Berita
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug,' . $article->id,
            'status' => 'required|in:terbit,draft,arsip,published,archived',
            'jenis' => 'nullable|in:' . implode(',', array_keys(BeritaController::JENIS_POSTINGAN)),
            'bulan' => 'nullable|integer|between:1,12',
            'tanggal' => 'nullable|numeric|between:1,31',
            'tahun' => 'nullable|numeric|min:2000',
            // Kotak jam & menit menerima angka berawalan nol ("01"), jadi nilainya
            // diperiksa sebagai angka, bukan integer murni.
            'jam' => 'nullable|numeric|between:0,23',
            'menit' => 'nullable|numeric|between:0,59',
            'category_id' => 'nullable',
            'content' => 'nullable|string',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer',
            'featured_image' => 'nullable|string',
            'featured_video' => 'nullable|string|max:255',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|string|max:255',
        ]);

        // Standarisasi status
        $statusMap = [
            'terbit' => 'published',
            'published' => 'published',
            'draft' => 'draft',
            'arsip' => 'archived',
            'archived' => 'archived',
        ];
        $status = $statusMap[$validated['status']] ?? 'draft';

        // Susun tanggal & waktu published_at
        $publishedAt = $article->published_at;
        if ($request->filled('tahun') && $request->filled('bulan') && $request->filled('tanggal')) {
            $thn = (int) $request->tahun;
            $bln = (int) $request->bulan;
            $tgl = (int) $request->tanggal;
            $jam = (int) ($request->jam ?? 8);
            $menit = (int) ($request->menit ?? 0);

            try {
                $publishedAt = Carbon::create($thn, $bln, $tgl, $jam, $menit, 0);
            } catch (\Exception $e) {
                $publishedAt = now();
            }
        }

        $judulBerubah = $article->title !== $validated['title'];
        $slugMasukan = Str::slug($validated['slug']);

        $article->title = $validated['title'];
        if ($judulBerubah && ($request->has('content') || $slugMasukan === $article->slug)) {
            $baseSlug = Str::slug($validated['title']) ?: 'berita-' . $article->id;
            $newSlug = $baseSlug;
            $counter = 1;
            while (Article::where('slug', $newSlug)->where('id', '!=', $article->id)->exists()) {
                $newSlug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $article->slug = $newSlug;
        } else {
            $article->slug = $slugMasukan;
        }
        $wasPublished = $article->status === 'published';
        $article->status = $status;
        // Draf yang baru diterbitkan dari halaman sunting belum punya waktu terbit sama sekali.
        $article->published_at = ($status === 'published' && $publishedAt === null) ? now() : $publishedAt;
        if (!$wasPublished && $status === 'published') {
            $article->notif_published_at = now();
        } else {
            $article->notif_updated_at = now();
        }
        $article->jenis = $validated['jenis'] ?? $article->jenis;

        // Hanya halaman sunting yang mengirim field content; modal edit cepat tidak,
        // sehingga isi berita lama tetap utuh saat revisi lewat modal.
        if ($request->has('content')) {
            $article->content = (string) $request->input('content', '');
            $article->excerpt = Str::limit(BacaJuga::strip(strip_tags($article->content)), 150);
        }

        if ($request->has('featured_image')) {
            $article->featured_image = $request->featured_image;
        }

        // Video andalan hanya dipakai berita jenis Video; kolomnya sengaja dibiarkan null
        // untuk jenis lain, dan modal edit cepat tidak mengirimnya sama sekali.
        if ($request->has('featured_video')) {
            $article->featured_video = $request->input('featured_video') ?: null;
        }

        // Berita yang gambar unggulannya dikosongkan (atau warisan lama tanpa gambar)
        // selalu dilengkapi dengan gambar cadangan.
        if (empty($article->featured_image)) {
            $article->featured_image = MediaPath::DEFAULT_UNGGULAN;
        }

        $article->save();

        // Update kategori relasi (mendukung multiple checkbox & single id)
        if ($request->has('category_ids')) {
            $catIds = array_filter(array_map('intval', (array) $request->input('category_ids', [])));
            $article->categories()->sync($catIds);
        } elseif ($request->filled('category_id')) {
            $catId = (int) $request->category_id;
            if ($catId > 0) {
                $article->categories()->sync([$catId]);
            }
        }

        // Modal edit tidak mengirim field galeri, jadi galeri lama tetap utuh selama tidak diisi ulang.
        if ($request->has('gallery_images') || $request->boolean('gallery_images_present')) {
            $this->sinkronGaleri($article, (array) $request->input('gallery_images', []));
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Berita berhasil diperbarui.',
                'article' => $article->fresh(['categories']),
            ]);
        }

        // Simpanan dari halaman sunting diarahkan ke daftar postingan, sama seperti
        // form Tambahkan Postingan; modal edit cepat tetap kembali ke halaman asal.
        if ($request->has('content')) {
            return redirect()->route('author.dashboard')->with('success', 'Berita "' . $article->title . '" berhasil diperbarui.');
        }

        return back()->with('success', 'Berita "' . $article->title . '" berhasil diperbarui.');
    }

    /**
     * Simpan urutan gambar galeri sebuah berita foto. Gambar pertama (sort_order 0)
     * yang tampil sebagai gambar header besar di halaman detail.
     */
    private function sinkronGaleri(Article $article, array $paths): void
    {
        $galeri = [];
        foreach ($paths as $path) {
            $path = is_string($path) ? ltrim(trim($path), '/') : '';

            // Hanya berkas pustaka media yang boleh masuk galeri: aset images/ atau unggahan storage/.
            if ($path === '' || Str::contains($path, '..')) {
                continue;
            }
            if (!Str::startsWith($path, 'images/') && !MediaPath::adalahUnggahan($path)) {
                continue;
            }
            $galeri[] = $path;
        }
        $galeri = array_values(array_unique($galeri));

        $hapus = $article->images();
        if ($galeri !== []) {
            $hapus->whereNotIn('file_path', $galeri);
        }
        $hapus->delete();

        foreach ($galeri as $urutan => $path) {
            ArticleImage::updateOrCreate(
                ['article_id' => $article->id, 'file_path' => $path],
                ['file_name' => basename($path), 'alt_text' => AltText::dari($article->title), 'sort_order' => $urutan]
            );
        }
    }

    /**
     * Duplikasi artikel berita
     */
    public function duplicate(Article $article)
    {
        $newArticle = $article->replicate([
            'views_count',
            'created_at',
            'updated_at',
        ]);

        $newArticle->title = $article->title . ' (Salinan)';
        $newArticle->slug = Str::slug($article->title) . '-salinan-' . time();
        $newArticle->status = 'draft';
        $newArticle->user_id = Auth::id() ?? $article->user_id;
        $newArticle->published_at = null;
        $newArticle->views_count = 0;
        $newArticle->save();

        // Duplikasi relasi kategori
        $catIds = $article->categories->pluck('id')->toArray();
        if (!empty($catIds)) {
            $newArticle->categories()->sync($catIds);
        }

        return back()->with('success', 'Artikel berhasil diduplikasi menjadi draf baru.');
    }

    /**
     * Hapus artikel berita
     */
    public function destroy(Article $article)
    {
        $title = $article->title;
        $article->categories()->detach();
        $article->delete();

        return back()->with('success', 'Berita "' . $title . '" berhasil dihapus.');
    }

    /**
     * Hapus gambar unggulan dari artikel; yang tersimpan adalah gambar cadangan,
     * bukan kolom kosong, supaya berita tidak pernah tampil tanpa gambar.
     */
    public function removeFeaturedImage(Article $article)
    {
        $article->featured_image = MediaPath::DEFAULT_UNGGULAN;
        $article->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Gambar unggulan berhasil dihapus.']);
        }

        return back()->with('success', 'Gambar unggulan berhasil dihapus.');
    }

    /**
     * Pustaka Media API (JSON). Parameter tipe memisahkan rak video dari rak gambar,
     * dan rak memisahkan gambar sisipan berita (termasuk yang disisipkan lewat isi
     * berita) dari gambar andalan/galeri.
     */
    public function mediaList(Request $request)
    {
        $untukVideo = $request->input('tipe') === 'video';
        $rakSisipan = $request->input('rak') === MediaPath::SISIPAN;

        // Gambar yang pernah disisipkan ke isi berita ikut dianggap sisipan, termasuk
        // unggahan lama yang berkasnya masih tinggal di folder unggulan.
        $petaSisipan = $this->petaGambarSisipan();

        $query = MediaLibrary::where('category', 'berita')->latest();

        if ($untukVideo) {
            $query->where('file_type', 'like', 'video/%');
        } else {
            $polaSisipan = 'storage/' . MediaPath::SISIPAN . '/%';
            $query->where('file_type', 'not like', 'video/%');

            if ($rakSisipan) {
                $query->where(function ($q) use ($polaSisipan, $petaSisipan) {
                    $q->where('file_path', 'like', $polaSisipan);

                    if ($petaSisipan !== []) {
                        $q->orWhereIn('file_path', array_keys($petaSisipan));
                    }
                });
            } else {
                $query->where('file_path', 'not like', $polaSisipan);

                if ($petaSisipan !== []) {
                    $query->whereNotIn('file_path', array_keys($petaSisipan));
                }
            }
        }

        if ($request->filled('tanggal') && !in_array($request->tanggal, ['semua', 'Semua Tanggal'], true)) {
            $tgl = (int) $request->tanggal;
            if ($tgl > 0) $query->whereDay('created_at', $tgl);
        }

        if ($request->filled('bulan') && !in_array($request->bulan, ['semua', 'Semua Bulan'], true)) {
            $bln = (int) $request->bulan;
            if ($bln > 0) $query->whereMonth('created_at', $bln);
        }

        if ($request->filled('tahun') && !in_array($request->tahun, ['semua', 'Semua Tahun'], true)) {
            $thn = (int) $request->tahun;
            if ($thn > 0) $query->whereYear('created_at', $thn);
        }

        $media = $query->get();

        // Gambar sisipan tidak pernah jadi gambar andalan, jadi raknya tidak perlu
        // dicari pemakaiannya di kolom featured_*.
        $kolomPemakaian = match (true) {
            $untukVideo => 'featured_video',
            $rakSisipan => null,
            default => 'featured_image',
        };

        // Anggota galeri berita berjenis foto juga berstatus terpakai, walau tidak
        // tercantum di kolom featured_*.
        $petaGaleriFoto = $kolomPemakaian === null ? [] : $this->petaGambarGaleriFoto();

        $media->transform(function ($item) use ($kolomPemakaian, $petaSisipan, $petaGaleriFoto) {
            $item->file_url = asset(ltrim($item->file_path, '/'));

            if ($kolomPemakaian) {
                $usedArticle = Article::where($kolomPemakaian, $item->file_path)
                    ->orWhere($kolomPemakaian, $item->file_url)
                    ->first();

                if ($usedArticle) {
                    $item->used_in_article = $this->labelPemakaian($usedArticle);

                    return $item;
                }

                if (isset($petaGaleriFoto[$item->file_path])) {
                    $item->used_in_article = 'Sedang Digunakan Berita Foto ' . $petaGaleriFoto[$item->file_path];

                    return $item;
                }
            }

            $item->used_in_article = isset($petaSisipan[$item->file_path])
                ? 'Disisipkan Diberita ' . $petaSisipan[$item->file_path]
                : null;

            return $item;
        });

        return response()->json([
            'success' => true,
            'status' => 'success',
            'data' => $media,
        ]);
    }

    /**
     * Peta `file_path` gambar yang tampil di dalam isi berita -> id berita yang
     * menyisipkannya. Gambar lama yang berkasnya masih tersimpan di folder
     * unggulan jadi ikut terbaca sebagai sisipan tanpa perlu dipindahkan.
     *
     * @return array<string, int>
     */
    private function petaGambarSisipan(): array
    {
        // Gambar yang memang andalan atau anggota galeri tetap di rak aslinya.
        $sudahDipakai = collect(Article::whereNotNull('featured_image')->pluck('featured_image'))
            ->merge(ArticleImage::pluck('file_path'))
            ->map(fn ($path) => ltrim((string) $path, '/'))
            ->flip();

        $peta = [];

        Article::where('content', 'like', '%<img%')
            ->select('id', 'content')
            ->each(function (Article $article) use (&$peta, $sudahDipakai) {
                preg_match_all('#<img\b[^>]*?\bsrc=["\']([^"\']*)#i', $article->content, $cocok);

                foreach ($cocok[1] as $src) {
                    $path = $this->pathDariUrl((string) $src);

                    if ($path === null || isset($sudahDipakai[$path])) {
                        continue;
                    }

                    $peta[$path] = $peta[$path] ?? $article->id;
                }
            });

        return $peta;
    }

    /**
     * Peta `file_path` anggota galeri berita berjenis foto -> id beritanya.
     *
     * @return array<string, int>
     */
    private function petaGambarGaleriFoto(): array
    {
        return ArticleImage::whereIn('article_id', Article::where('jenis', 'foto')->pluck('id'))
            ->pluck('article_id', 'file_path')
            ->all();
    }

    /**
     * Label status pemakaian gambar. Berita berjenis foto disebut eksplisit supaya
     * jelas bahwa gambarnya dipakai di galeri foto, bukan hanya sebagai andalan.
     */
    private function labelPemakaian(Article $article): string
    {
        return $article->jenis === 'foto'
            ? 'Sedang Digunakan Berita Foto ' . $article->id
            : 'Sedang Digunakan Berita ' . $article->id;
    }

    /**
     * Ambil bagian `storage/...` dari URL gambar yang ditulis TinyMCE di isi berita.
     * TinyMCE bisa menyimpannya sebagai URL absolut atau relatif (../../storage/...),
     * jadi yang dipakai hanya potongan setelah penanda folder disk public.
     */
    private function pathDariUrl(string $src): ?string
    {
        $src = html_entity_decode(trim($src), ENT_QUOTES, 'UTF-8');
        $path = (string) (parse_url($src, PHP_URL_PATH) ?: $src);
        $mulai = strpos($path, 'storage/');

        return $mulai === false ? null : substr($path, $mulai);
    }

    /**
     * Buang satu baris dari Pustaka Media. Berkas gambarnya sengaja dibiarkan di
     * disk public: isinya masih bisa dipakai berita yang sudah tayang, dan aturan
     * proyek melarang gambar di folder proyek ikut terhapus.
     */
    public function hapusMedia(MediaLibrary $media)
    {
        abort_unless($media->category === 'berita', 404);

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka media.',
        ]);
    }

    /**
     * Unggah satu atau lebih berkas ke Pustaka Media. Parameter jenis menentukan
     * folder dan bentuk berkasnya: unggulan/galeri untuk gambar, video untuk
     * video andalan berita.
     */
    public function uploadMedia(Request $request)
    {
        $jenis = (string) $request->input('jenis', MediaPath::UNGGULAN);
        $adalahVideo = $jenis === MediaPath::VIDEO;

        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => $adalahVideo
                ? 'required|file|mimes:mp4,m4v,webm,ogv,ogg,mov|max:51200'
                : 'required|image|mimes:jpeg,png,jpg,gif,webp,avif|max:20480',
            'alt_text' => 'nullable|string|max:255',
            'jenis' => 'nullable|in:' . implode(',', MediaPath::jenis()),
        ], $adalahVideo ? [
            'files.*.mimes' => 'Video yang diterima hanya MP4, M4V, WebM, OGV, Ogg, atau MOV berukuran maksimal 50 MB.',
        ] : []);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $bytes = (int) $file->getSize();
            $filePath = MediaPath::simpan($file, $jenis);
            $fileName = basename($filePath);
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);

            $fileSize = $bytes > 1048576
                ? round($bytes / 1048576, 1) . ' MB'
                : round($bytes / 1024, 0) . ' KB';

            $media = MediaLibrary::create([
                'file_path' => $filePath,
                'file_name' => $fileName,
                'file_size' => $fileSize,
                'file_type' => ($adalahVideo ? 'video/' : 'image/') . $extension,
                'category' => 'berita',
            ]);

            $uploaded[] = [
                'id' => $media->id,
                'file_name' => $media->file_name,
                'file_path' => $media->file_path,
                'file_url' => asset($media->file_path),
                'file_size' => $media->file_size,
            ];
        }

        return response()->json([
            'success' => true,
            'status' => 'success',
            'message' => count($uploaded) > 1
                ? count($uploaded) . ' berkas berhasil diunggah.'
                : ($adalahVideo ? 'Video berhasil diunggah.' : 'Gambar berhasil diunggah.'),
            'data' => $uploaded,
        ]);
    }

    /**
     * Pengaturan Tema Warna Dashboard Author
     */
    public function themeColor()
    {
        return view('author.pengaturan.theme-color');
    }
}
