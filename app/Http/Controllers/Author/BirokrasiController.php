<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ReformasiBirokrasiController as BirokrasiPublik;
use App\Models\Article;
use App\Models\BirokrasiCategory;
use App\Models\MediaLibrary;
use App\Models\NavbarItem;
use App\Models\ReportBirokrasi;
use App\Models\ReportBirokrasiKategori;
use App\Support\AltText;
use App\Support\BacaJuga;
use App\Support\MediaPath;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Backoffice "Reformasi Birokrasi".
 *
 * Alurnya ditiru dari Author\DashboardController (berita): daftar postingan dengan saringan,
 * form Tambahkan/Sunting, pratinjau memakai halaman publik aslinya, duplikasi menjadi draf,
 * dan pustaka media tersendiri. Yang berbeda hanya wadah datanya — laporan disimpan di
 * `report_birokrasi` dengan kategori dari tabel `birokrasi_categories`, bukan dari tabel `categories`.
 */
class BirokrasiController extends Controller
{
    /**
     * Kategori yang dipakai baris pustaka media laporan ini.
     */
    public const RAK_MEDIA = 'birokrasi';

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
     * Halaman "Semua Laporan" — tabel, saringan, dan urutan seperti daftar postingan berita.
     */
    public function index(Request $request)
    {
        $query = ReportBirokrasi::with(['user', 'kategoris'])->withCount([
            'notes' => fn ($nq) => $nq->whereNull('resolved_at'),
            'tanggapan as recent_tanggapan_count' => fn ($tq) => $tq->where('created_at', '>=', now()->subHours(24)),
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $selectedJenis = strtolower((string) $request->input('jenis', ''));
        if (!empty($selectedJenis) && array_key_exists($selectedJenis, BirokrasiPublik::JENIS_LAPORAN)) {
            $query->where('jenis', $selectedJenis);
        } else {
            $selectedJenis = '';
        }

        $selectedKategori = $request->input('kategori');
        if (!empty($selectedKategori) && $selectedKategori !== 'Semua Kategori') {
            $query->whereHas('kategoris', fn ($cq) => $cq->where('kategori', $selectedKategori));
        }

        $selectedTanggal = $request->input('tanggal');
        if (!empty($selectedTanggal) && $selectedTanggal !== 'Semua Tanggal') {
            $tgl = (int) $selectedTanggal;
            if ($tgl > 0 && $tgl <= 31) {
                $query->whereRaw('DAY(COALESCE(published_at, created_at)) = ?', [$tgl]);
            }
        }

        $selectedBulan = $request->input('bulan');
        if (!empty($selectedBulan) && $selectedBulan !== 'Semua Bulan') {
            $bln = (int) $selectedBulan;
            if ($bln > 0 && $bln <= 12) {
                $query->whereRaw('MONTH(COALESCE(published_at, created_at)) = ?', [$bln]);
            }
        }

        $selectedTahun = $request->input('tahun');
        if (!empty($selectedTahun) && $selectedTahun !== 'Semua Tahun') {
            $thn = (int) $selectedTahun;
            if ($thn > 2000) {
                $query->whereRaw('YEAR(COALESCE(published_at, created_at)) = ?', [$thn]);
            }
        }

        $sortOrder = strtolower($request->input('order', 'desc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'desc';
        }
        $query->orderBy('created_at', $sortOrder);
        $laporanList = $query->paginate(10)->withQueryString();
        \App\Models\ContentNotificationRead::attachUnreadFlags(Auth::user(), $laporanList);

        return view('author.birokrasi.index', [
            'laporanList' => $laporanList,
            'kategoris' => self::opsiKategori(),
            'jenisList' => BirokrasiPublik::JENIS_LAPORAN,
            'bulanList' => $this->bulanList,
            'tahunList' => [2026, 2025, 2024, 2023],
            'tanggalList' => range(1, 31),
            'selectedJenis' => $selectedJenis,
            'selectedKategori' => $selectedKategori,
            'selectedTanggal' => $selectedTanggal,
            'selectedBulan' => $selectedBulan,
            'selectedTahun' => $selectedTahun,
            'sortOrder' => $sortOrder,
            'searchTerm' => $request->input('search', ''),
        ]);
    }

    /**
     * Halaman "Tambahkan Laporan".
     */
    public function create()
    {
        return $this->form(null);
    }

    /**
     * Halaman sunting — form yang sama, terisi laporan terpilih.
     */
    public function edit(ReportBirokrasi $laporan)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $laporan);
        $laporan->load('kategoris');

        return $this->form($laporan);
    }

    /**
     * Satu sumber data form untuk create dan edit, sama seperti berita.
     */
    private function form(?ReportBirokrasi $laporan)
    {
        $bacaJugaArtikel = Article::where('status', 'published')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get(['slug', 'title']);

        return view('author.birokrasi.create', [
            'laporan' => $laporan,
            'kategoris' => self::opsiKategori(),
            'jenisList' => BirokrasiPublik::JENIS_LAPORAN,
            'bulanList' => $this->bulanList,
            'tahunList' => [2026, 2025, 2024, 2023],
            'bacaJugaArtikel' => $bacaJugaArtikel,
        ]);
    }

    /**
     * Seluruh submenu aktif sebagai pilihan widget Kategori & saringan tabel. Bentuknya objek
     * id/name supaya markup berita yang ditiru bisa dipakai apa adanya; id-nya slug submenu,
     * bukan angka, karena kategorinya tidak diambil dari tabel `categories`.
     */
    public static function opsiKategori()
    {
        return BirokrasiCategory::aktif()
            ->get()
            ->map(fn (BirokrasiCategory $kategori) => (object) [
                'id' => $kategori->slug,
                'name' => $kategori->name,
            ])
            ->values();
    }

    /**
     * Submenu Reformasi Birokrasi baru dari tombol "+" di widget Kategori form laporan.
     * Author hanya mengisi nama; slug dibuat otomatis. Baris navbar_items-nya langsung dibuat
     * agar submenu baru siap diseret editor ke menu mana pun di Pengaturan Menu.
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

        if ($slug === '' || BirokrasiCategory::where('slug', $slug)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Nama kategori itu sudah dipakai. Pakai nama lain.',
            ], 422);
        }

        $kategori = DB::transaction(function () use ($nama, $slug) {
            $kategori = BirokrasiCategory::create([
                'name' => $nama,
                'slug' => $slug,
                'description' => 'Kumpulan laporan ' . mb_strtolower($nama) . ' Badan Narkotika Nasional Kota Banjarmasin.',
                'is_active' => true,
            ]);

            NavbarItem::create([
                'source' => NavbarItem::SUMBER_BIROKRASI,
                'source_id' => $kategori->id,
            ]);

            return $kategori;
        });

        return response()->json([
            'success' => true,
            'kategori' => [
                'nilai' => $kategori->slug,
                'nama' => $kategori->name,
                'url' => url(BirokrasiPublik::BASE . '/' . $kategori->slug),
            ],
        ]);
    }

    /**
     * Simpan laporan baru dari form Tambahkan Laporan.
     */
    public function store(Request $request)
    {
        $status = ($request->input('action') === 'draft') ? 'draft' : 'published';
        $akanTerbit = $status === 'published';

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'content' => $akanTerbit ? 'required|string' : 'nullable|string',
            'action' => 'nullable|string|in:publish,draft',
            'jenis' => 'nullable|in:' . implode(',', array_keys(BirokrasiPublik::JENIS_LAPORAN)),
            'kategori' => ($akanTerbit ? 'required|array' : 'nullable|array'),
            'kategori.*' => 'string|in:' . implode(',', array_keys(BirokrasiPublik::kategori())),
            'featured_image' => 'nullable|string',
        ], [
            'content.required' => 'Isi laporan tidak boleh kosong saat menerbitkan.',
            'kategori.required' => 'Pilih minimal satu kategori saat menerbitkan.',
        ]);

        $jenis = array_key_exists((string) $request->input('jenis'), BirokrasiPublik::JENIS_LAPORAN)
            ? (string) $request->input('jenis')
            : 'laporan';

        $baseSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $baseSlug ?: 'laporan-' . time();
        $counter = 1;
        while (ReportBirokrasi::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Kolom content bisa null, tetapi draf tanpa isi tetap harus bisa disimpan.
        $content = (string) $request->input('content', '');

        $laporan = ReportBirokrasi::create([
            'user_id' => Auth::id() ?? 1,
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => Str::limit(BacaJuga::strip(strip_tags($content)), 150),
            'content' => $content,
            'featured_image' => $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN,
            'status' => $status,
            'jenis' => $jenis,
            'published_at' => $akanTerbit ? now() : null,
            'notif_published_at' => $akanTerbit ? now() : null,
            'views_count' => 0,
        ]);

        self::sinkronKategori($laporan, (array) ($validated['kategori'] ?? []));

        return redirect()->route('author.birokrasi.index')
            ->with('success', 'Laporan "' . $laporan->title . '" berhasil ' . ($akanTerbit ? 'diterbitkan.' : 'disimpan sebagai draft.'));
    }

    /**
     * Perbarui laporan, baik dari halaman sunting maupun dari modal Edit Cepat Laporan.
     */
    public function update(Request $request, ReportBirokrasi $laporan)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:report_birokrasi,slug,' . $laporan->id,
            'status' => 'required|in:terbit,draft,arsip,published,archived',
            'jenis' => 'nullable|in:' . implode(',', array_keys(BirokrasiPublik::JENIS_LAPORAN)),
            'bulan' => 'nullable|integer|between:1,12',
            'tanggal' => 'nullable|numeric|between:1,31',
            'tahun' => 'nullable|numeric|min:2000',
            // Kotak jam & menit menerima angka berawalan nol ("01"), jadi nilainya
            // diperiksa sebagai angka, bukan integer murni.
            'jam' => 'nullable|numeric|between:0,23',
            'menit' => 'nullable|numeric|between:0,59',
            'content' => 'nullable|string',
            'kategori' => 'nullable|array',
            'kategori.*' => 'string|in:' . implode(',', array_keys(BirokrasiPublik::kategori())),
            'featured_image' => 'nullable|string',
        ]);

        $statusMap = [
            'terbit' => 'published',
            'published' => 'published',
            'draft' => 'draft',
            'arsip' => 'archived',
            'archived' => 'archived',
        ];
        $status = $statusMap[$validated['status']] ?? 'draft';

        $publishedAt = $laporan->published_at;
        if ($request->filled('tahun') && $request->filled('bulan') && $request->filled('tanggal')) {
            try {
                $publishedAt = Carbon::create(
                    (int) $request->tahun,
                    (int) $request->bulan,
                    (int) $request->tanggal,
                    (int) ($request->jam ?? 8),
                    (int) ($request->menit ?? 0),
                    0
                );
            } catch (\Exception $e) {
                $publishedAt = now();
            }
        }

        $judulBerubah = $laporan->title !== $validated['title'];
        $slugMasukan = Str::slug($validated['slug']);

        $laporan->title = $validated['title'];
        if ($judulBerubah && ($request->has('content') || $slugMasukan === $laporan->slug)) {
            $baseSlug = Str::slug($validated['title']) ?: 'laporan-' . $laporan->id;
            $newSlug = $baseSlug;
            $counter = 1;
            while (ReportBirokrasi::where('slug', $newSlug)->where('id', '!=', $laporan->id)->exists()) {
                $newSlug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $laporan->slug = $newSlug;
        } else {
            $laporan->slug = $slugMasukan;
        }
        $wasPublished = $laporan->status === 'published';
        $laporan->status = $status;
        // Draf yang baru diterbitkan belum punya waktu terbit sama sekali.
        $laporan->published_at = ($status === 'published' && $publishedAt === null) ? now() : $publishedAt;
        if (!$wasPublished && $status === 'published') {
            $laporan->notif_published_at = now();
        } else {
            $laporan->notif_updated_at = now();
        }
        $laporan->jenis = $validated['jenis'] ?? $laporan->jenis;

        // Hanya halaman sunting yang mengirim field content; modal edit cepat tidak,
        // sehingga isi laporan lama tetap utuh saat revisi lewat modal.
        if ($request->has('content')) {
            $laporan->content = (string) $request->input('content', '');
            $laporan->excerpt = Str::limit(BacaJuga::strip(strip_tags($laporan->content)), 150);
        }

        if ($request->has('featured_image')) {
            $laporan->featured_image = $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN;
        }

        $laporan->save();

        if ($request->has('kategori')) {
            self::sinkronKategori($laporan, (array) $request->input('kategori', []));
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil diperbarui.',
                'laporan' => $laporan->fresh(['kategoris']),
            ]);
        }

        if ($request->has('content')) {
            return redirect()->route('author.birokrasi.index')
                ->with('success', 'Laporan "' . $laporan->title . '" berhasil diperbarui.');
        }

        return back()->with('success', 'Laporan "' . $laporan->title . '" berhasil diperbarui.');
    }

    /**
     * Ganti gambar unggulan menjadi gambar cadangan; kolomnya tidak pernah dibiarkan kosong.
     */
    public function removeFeaturedImage(ReportBirokrasi $laporan)
    {
        $laporan->featured_image = MediaPath::DEFAULT_UNGGULAN;
        $laporan->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Gambar unggulan berhasil dihapus.']);
        }

        return back()->with('success', 'Gambar unggulan berhasil dihapus.');
    }

    /**
     * Duplikasi laporan menjadi draf baru.
     */
    public function duplicate(ReportBirokrasi $laporan)
    {
        $baru = $laporan->replicate(['views_count', 'created_at', 'updated_at']);
        $baru->title = $laporan->title . ' (Salinan)';
        $baru->slug = Str::slug($laporan->title) . '-salinan-' . time();
        $baru->status = 'draft';
        $baru->user_id = Auth::id() ?? $laporan->user_id;
        $baru->published_at = null;
        $baru->views_count = 0;
        $baru->save();

        self::sinkronKategori($baru, $laporan->kategoris->pluck('kategori')->all());

        return back()->with('success', 'Laporan berhasil diduplikasi menjadi draf baru.');
    }

    /**
     * Buang laporan beserta baris kategorinya; tanggapan ikut terhapus lewat cascade.
     */
    public function destroy(ReportBirokrasi $laporan)
    {
        $judul = $laporan->title;
        $laporan->kategoris()->delete();
        $laporan->delete();

        return back()->with('success', 'Laporan "' . $judul . '" berhasil dihapus.');
    }

    /**
     * Pratinjau laporan yang sedang disusun: form dibangun menjadi model bayangan yang
     * tidak pernah disimpan, lalu dirender dengan halaman detail publik yang sebenarnya.
     */
    public function preview(Request $request)
    {
        $kunci = self::kunciTervalid((array) $request->input('kategori', []));

        $laporan = new ReportBirokrasi([
            'user_id' => Auth::id(),
            'title' => trim((string) $request->input('title', '')) ?: 'Judul Belum Diisi',
            'slug' => Str::slug((string) $request->input('title', '')) ?: 'pratinjau',
            'content' => (string) $request->input('content', ''),
            'featured_image' => $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN,
            'status' => 'published',
            'jenis' => array_key_exists((string) $request->input('jenis'), BirokrasiPublik::JENIS_LAPORAN)
                ? (string) $request->input('jenis')
                : 'laporan',
            'published_at' => now(),
            'views_count' => 0,
        ]);
        $laporan->excerpt = Str::limit(BacaJuga::strip(strip_tags($laporan->content)), 150);

        // Relasi diisi manual: laporan ini belum punya baris di database.
        $laporan->setRelation('user', Auth::user());
        $laporan->setRelation('kategoris', collect($kunci)
            ->map(fn (string $k) => new ReportBirokrasiKategori(['kategori' => $k]))
            ->values());

        return self::tampilanDetail($laporan, $kunci[0] ?? array_key_first(BirokrasiPublik::kategori()), collect());
    }

    /**
     * Tombol "Lihat" pada tabel: laporan yang sudah tersimpan dirender lewat halaman detail
     * yang sama, termasuk draf yang belum punya URL publik.
     */
    public function previewSaved(ReportBirokrasi $laporan)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $laporan);
        $laporan->load(['user', 'kategoris']);

        $kunci = $laporan->kategoris->pluck('kategori')->all();

        return self::tampilanDetail($laporan, $kunci[0] ?? array_key_first(BirokrasiPublik::kategori()), $laporan->tanggapan()->with('user')->latest()->get());
    }

    /**
     * Susun parameter halaman detail publik. Terkini dan Populer tetap query ke database,
     * jadi isinya laporan terbit sungguhan walau yang dibuka baru pratinjau.
     */
    private function tampilanDetail(ReportBirokrasi $laporan, string $kategoriKunci, $tanggapanList)
    {
        return view('layouts.reformasi-birokrasi.detail', [
            'laporan' => $laporan,
            'kategoriKunci' => $kategoriKunci,
            'judulKategori' => BirokrasiPublik::judulKategori($kategoriKunci),
            'sebelumnya' => null,
            'sesudahnya' => null,
            'terkini' => BirokrasiPublik::sidebarTerkini($laporan),
            'populer' => BirokrasiPublik::sidebarPopuler($laporan, $kategoriKunci),
            'tanggapanList' => $tanggapanList,
            'catatanLaporan' => $laporan->exists ? $laporan->notes()->with('user.role')->orderBy('id')->get() : collect(),
            'pratinjau' => true,
        ]);
    }

    /**
     * Pustaka Media laporan (JSON). Rak memisahkan gambar andalan, poster akordeon,
     * dan berkas dokumen/sisipan.
     */
    public function mediaList(Request $request)
    {
        $rak = (string) $request->input('rak', '');
        $urutan = strtolower((string) $request->input('urutan', 'desc')) === 'asc' ? 'asc' : 'desc';
        $query = MediaLibrary::whereIn('category', [self::RAK_MEDIA, 'lhkpn'])
            ->orderBy('created_at', $urutan)
            ->orderBy('id', $urutan);

        if ($rak === 'poster') {
            $query->where(function ($q) {
                $q->where('file_path', 'like', 'storage/' . MediaPath::BIROKRASI_POSTER . '/%')
                  ->orWhere('file_path', 'like', 'storage/' . MediaPath::LHKPN_POSTER . '/%')
                  ->orWhere('file_path', 'like', 'storage/' . MediaPath::POSTER . '/%');
            });
        } elseif ($rak === 'editor' || $rak === MediaPath::BIROKRASI_SISIPAN) {
            $query->where(function ($q) {
                $q->where('file_path', 'like', 'storage/' . MediaPath::BIROKRASI_BERKAS . '/%')
                  ->orWhere('file_path', 'like', 'storage/' . MediaPath::LHKPN_BERKAS . '/%')
                  ->orWhere('file_path', 'like', 'storage/' . MediaPath::BIROKRASI_SISIPAN . '/%')
                  ->orWhere('file_path', 'like', '%.pdf')
                  ->orWhere('file_path', 'like', '%.doc')
                  ->orWhere('file_path', 'like', '%.docx')
                  ->orWhere('file_path', 'like', '%.xls')
                  ->orWhere('file_path', 'like', '%.xlsx')
                  ->orWhere('file_path', 'like', '%.csv')
                  ->orWhere('file_path', 'like', '%.ppt')
                  ->orWhere('file_path', 'like', '%.pptx')
                  ->orWhere('file_path', 'like', '%.txt');
            });
        } elseif ($rak === 'featured_image' || $rak === MediaPath::BIROKRASI_UNGGULAN) {
            $query->where(function ($q) {
                $q->where('file_path', 'like', 'storage/' . MediaPath::BIROKRASI_UNGGULAN . '/%')
                  ->orWhere('file_path', 'like', 'storage/' . MediaPath::LHKPN_UNGGULAN . '/%')
                  ->orWhere('file_path', 'like', 'storage/' . MediaPath::UNGGULAN . '/%')
                  ->orWhere(function ($sub) {
                      $sub->where('file_path', 'not like', '%berkas%')
                          ->where('file_path', 'not like', '%poster%')
                          ->where('file_path', 'not like', '%sisipan%');
                  });
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('file_name', 'like', "%{$search}%");
        }

        if ($request->filled('tipe') && !in_array($request->tipe, ['semua', 'Semua'], true)) {
            $tipe = strtolower($request->tipe);
            if ($tipe === 'gambar') {
                $query->where(function ($q) {
                    $q->where('file_type', 'like', 'image/%')
                      ->orWhere('file_path', 'like', '%.jpg')
                      ->orWhere('file_path', 'like', '%.jpeg')
                      ->orWhere('file_path', 'like', '%.png')
                      ->orWhere('file_path', 'like', '%.webp')
                      ->orWhere('file_path', 'like', '%.avif')
                      ->orWhere('file_path', 'like', '%.gif');
                });
            } elseif ($tipe === 'pdf') {
                $query->where(function ($q) {
                    $q->where('file_type', 'like', '%pdf%')
                      ->orWhere('file_path', 'like', '%.pdf');
                });
            } elseif (in_array($tipe, ['doc', 'docx', 'word'], true)) {
                $query->where(function ($q) {
                    $q->where('file_type', 'like', '%word%')
                      ->orWhere('file_type', 'like', '%officedocument%')
                      ->orWhere('file_path', 'like', '%.doc')
                      ->orWhere('file_path', 'like', '%.docx');
                });
            } elseif (in_array($tipe, ['dokumen', 'dokumen_semua'], true)) {
                $query->where(function ($q) {
                    $q->where('file_type', 'like', '%pdf%')
                      ->orWhere('file_type', 'like', '%word%')
                      ->orWhere('file_type', 'like', '%officedocument%')
                      ->orWhere('file_path', 'like', '%.pdf')
                      ->orWhere('file_path', 'like', '%.doc')
                      ->orWhere('file_path', 'like', '%.docx');
                });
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
        $petaSisipan = $this->petaGambarSisipan();

        $media->transform(function ($item) use ($rak, $petaSisipan) {
            $ext = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
            $item->file_url = asset(ltrim($item->file_path, '/'));
            $item->file_extension = $ext;
            $item->is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true);
            $item->is_pdf = $ext === 'pdf';
            $item->is_doc = in_array($ext, ['doc', 'docx'], true);
            $bytes = is_numeric($item->file_size) ? (int) $item->file_size : 0;
            $item->file_size_formatted = is_numeric($item->file_size) ? $this->formatBytes($bytes) : (string) $item->file_size;
            $item->uploaded_ago = $item->created_at
                ? Carbon::parse($item->created_at)->locale('id')->diffForHumans()
                : '-';

            if ($rak === 'featured_image' || $rak === MediaPath::BIROKRASI_UNGGULAN) {
                $pemakai = ReportBirokrasi::where('featured_image', $item->file_path)
                    ->orWhere('featured_image', $item->file_url)
                    ->first();

                if ($pemakai) {
                    $item->used_in_article = 'Sedang Digunakan Laporan ' . $pemakai->id;
                    return $item;
                }
            }

            $item->used_in_article = isset($petaSisipan[$item->file_path])
                ? 'Disisipkan Dilaporan ' . $petaSisipan[$item->file_path]
                : null;

            return $item;
        });

        return response()->json(['success' => true, 'status' => 'success', 'data' => $media]);
    }

    /**
     * Peta `file_path` gambar di dalam isi laporan -> id laporan yang menyisipkannya.
     *
     * @return array<string, int>
     */
    private function petaGambarSisipan(): array
    {
        $sudahDipakai = collect(ReportBirokrasi::whereNotNull('featured_image')->pluck('featured_image'))
            ->map(fn ($path) => ltrim((string) $path, '/'))
            ->flip();

        $peta = [];

        ReportBirokrasi::where('content', 'like', '%<img%')
            ->select('id', 'content')
            ->each(function (ReportBirokrasi $laporan) use (&$peta, $sudahDipakai) {
                preg_match_all('#<img\b[^>]*?\bsrc=["\']([^"\']*)#i', $laporan->content, $cocok);

                foreach ($cocok[1] as $src) {
                    $path = $this->pathDariUrl((string) $src);

                    if ($path === null || isset($sudahDipakai[$path])) {
                        continue;
                    }

                    $peta[$path] = $peta[$path] ?? $laporan->id;
                }
            });

        return $peta;
    }

    /**
     * Ambil potongan `storage/...` dari URL gambar yang ditulis TinyMCE di isi laporan.
     */
    private function pathDariUrl(string $src): ?string
    {
        $src = html_entity_decode(trim($src), ENT_QUOTES, 'UTF-8');
        $path = (string) (parse_url($src, PHP_URL_PATH) ?: $src);
        $mulai = strpos($path, 'storage/');

        return $mulai === false ? null : substr($path, $mulai);
    }

    /**
     * Unggah berkas khusus (PDF, DOCX, Gambar) ke Pustaka Media Reformasi Birokrasi.
     */
    public function uploadMedia(Request $request)
    {
        $usage = (string) $request->input('usage', $request->input('jenis', ''));
        if ($usage === MediaPath::BIROKRASI_SISIPAN) {
            $usage = 'editor';
        } elseif ($usage === MediaPath::BIROKRASI_UNGGULAN) {
            $usage = 'featured_image';
        }

        $gambar = ['jpg', 'jpeg', 'png', 'webp'];
        $dokumen = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt'];

        if ($usage === 'editor') {
            $allowedExts = $dokumen;
            $pesanFormat = 'PDF, DOCX, DOC, XLSX, PPTX, CSV, TXT (dokumen, bukan gambar).';
        } elseif (in_array($usage, ['poster', 'featured_image'], true)) {
            $allowedExts = $gambar;
            $pesanFormat = 'JPG, JPEG, PNG, WebP (gambar saja).';
        } else {
            $allowedExts = array_merge($dokumen, $gambar);
            $pesanFormat = 'PDF, DOCX, XLSX, PPTX, CSV, TXT, JPG, PNG, WebP.';
        }

        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => [
                'required',
                'file',
                'max:20480',
                function ($attribute, $file, $fail) use ($allowedExts, $pesanFormat) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExts, true)) {
                        $fail('Berkas ' . $file->getClientOriginalName() . ' tidak didukung. Format yang diterima di sini: ' . $pesanFormat);
                    }
                },
            ],
            'alt_text' => 'nullable|string|max:255',
            'usage' => 'nullable|string|in:poster,featured_image,editor',
            'jenis' => 'nullable|string',
        ], [
            'files.*.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $bytes = (int) $file->getSize();
            $rakFolder = MediaPath::rakBirokrasi($usage);
            $filePath = MediaPath::simpan($file, $rakFolder);
            $altText = trim((string) $request->input('alt_text', ''))
                ?: AltText::bersihkanNamaBerkas($file->getClientOriginalName());

            $media = MediaLibrary::create([
                'user_id' => Auth::id(),
                'file_name' => $altText,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_size' => $bytes,
                'file_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'category' => self::RAK_MEDIA,
            ]);

            $ext = strtolower(pathinfo($media->file_path, PATHINFO_EXTENSION));
            $media->file_url = asset(ltrim($media->file_path, '/'));
            $media->file_extension = $ext;
            $media->is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true);
            $media->is_pdf = $ext === 'pdf';
            $media->is_doc = in_array($ext, ['doc', 'docx'], true);
            $media->file_size_formatted = $this->formatBytes($bytes);
            $uploaded[] = $media;
        }

        return response()->json([
            'success' => true,
            'status' => 'success',
            'message' => count($uploaded) . ' berkas berhasil diunggah ke Pustaka Media.',
            'data' => $uploaded,
        ]);
    }

    /**
     * Buang satu baris dari Pustaka Media laporan.
     */
    public function hapusMedia(MediaLibrary $media)
    {
        abort_unless(in_array($media->category, [self::RAK_MEDIA, 'lhkpn'], true), 404);

        MediaPath::hapus($media->file_path);
        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka media.',
        ]);
    }

    protected function formatBytes(?int $bytes): string
    {
        if (!$bytes || $bytes <= 0) return '0 B';
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = (int) floor(log($bytes, 1024));
        if ($i >= count($units)) $i = count($units) - 1;
        return round($bytes / pow(1024, $i), 1) . ' ' . $units[$i];
    }

    /**
     * Tulis ulang baris kategori laporan. Kunci yang tidak dikenal dibuang supaya tabel
     * tidak menampung kategori yang tidak punya halaman.
     */
    private static function sinkronKategori(ReportBirokrasi $laporan, array $kunci): void
    {
        $laporan->kategoris()->delete();

        foreach (self::kunciTervalid($kunci) as $k) {
            ReportBirokrasiKategori::create([
                'report_birokrasi_id' => $laporan->id,
                'kategori' => $k,
            ]);
        }
    }

    /**
     * Kunci kategori yang benar-benar ada di registry, tanpa duplikat.
     *
     * @return string[]
     */
    private static function kunciTervalid(array $kunci): array
    {
        return array_values(array_unique(array_filter(
            array_map(fn ($k) => is_string($k) ? trim($k) : null, $kunci),
            fn ($k) => $k !== null && array_key_exists($k, BirokrasiPublik::kategori())
        )));
    }
}
