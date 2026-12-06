<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ReformasiBirokrasiController as BirokrasiPublik;
use App\Models\MediaLibrary;
use App\Models\ReportBirokrasi;
use App\Models\ReportBirokrasiKategori;
use App\Support\BacaJuga;
use App\Support\MediaPath;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Backoffice "Reformasi Birokrasi".
 *
 * Alurnya ditiru dari Author\DashboardController (berita): daftar postingan dengan saringan,
 * form Tambahkan/Sunting, pratinjau memakai halaman publik aslinya, duplikasi menjadi draf,
 * dan pustaka media tersendiri. Yang berbeda hanya wadah datanya — laporan disimpan di
 * `report_birokrasi` dengan kategori dari registry tujuh submenu, bukan dari tabel `categories`.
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
        $query = ReportBirokrasi::with(['user', 'kategoris']);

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

        return view('author.birokrasi.index', [
            'laporanList' => $query->paginate(10)->withQueryString(),
            'kategoris' => self::opsiKategori(),
            'jenisList' => BirokrasiPublik::JENIS_LAPORAN,
            'bulanList' => $this->bulanList,
            'tahunList' => [2026, 2025, 2024, 2023],
            'tanggalList' => range(1, 31),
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
        $laporan->load('kategoris');

        return $this->form($laporan);
    }

    /**
     * Satu sumber data form untuk create dan edit, sama seperti berita.
     */
    private function form(?ReportBirokrasi $laporan)
    {
        return view('author.birokrasi.create', [
            'laporan' => $laporan,
            'kategoris' => self::opsiKategori(),
            'jenisList' => BirokrasiPublik::JENIS_LAPORAN,
            'bulanList' => $this->bulanList,
            'tahunList' => [2026, 2025, 2024, 2023],
        ]);
    }

    /**
     * Tujuh submenu sebagai pilihan widget Kategori & saringan tabel. Bentuknya objek
     * id/name supaya markup berita yang ditiru bisa dipakai apa adanya; id-nya kunci
     * submenu, bukan angka, karena kategorinya tidak diambil dari tabel `categories`.
     */
    public static function opsiKategori()
    {
        return collect(BirokrasiPublik::KATEGORI)
            ->map(fn (array $config, string $kunci) => (object) [
                'id' => $kunci,
                'name' => $config['title'],
            ])
            ->values();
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
            'kategori.*' => 'string|in:' . implode(',', array_keys(BirokrasiPublik::KATEGORI)),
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
            'kategori.*' => 'string|in:' . implode(',', array_keys(BirokrasiPublik::KATEGORI)),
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

        $laporan->title = $validated['title'];
        $laporan->slug = Str::slug($validated['slug']);
        $laporan->status = $status;
        // Draf yang baru diterbitkan belum punya waktu terbit sama sekali.
        $laporan->published_at = ($status === 'published' && $publishedAt === null) ? now() : $publishedAt;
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

        return self::tampilanDetail($laporan, $kunci[0] ?? array_key_first(BirokrasiPublik::KATEGORI), collect());
    }

    /**
     * Tombol "Lihat" pada tabel: laporan yang sudah tersimpan dirender lewat halaman detail
     * yang sama, termasuk draf yang belum punya URL publik.
     */
    public function previewSaved(ReportBirokrasi $laporan)
    {
        $laporan->load(['user', 'kategoris']);

        $kunci = $laporan->kategoris->pluck('kategori')->all();

        return self::tampilanDetail($laporan, $kunci[0] ?? array_key_first(BirokrasiPublik::KATEGORI), $laporan->tanggapan()->with('user')->latest()->get());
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
            'pratinjau' => true,
        ]);
    }

    /**
     * Pustaka Media laporan (JSON). Rak memisahkan gambar andalan dari gambar sisipan,
     * persis seperti modal berita.
     */
    public function mediaList(Request $request)
    {
        $rakSisipan = $request->input('rak') === MediaPath::BIROKRASI_SISIPAN;
        $petaSisipan = $this->petaGambarSisipan();

        $query = MediaLibrary::where('category', self::RAK_MEDIA)->latest();
        $polaSisipan = 'storage/' . MediaPath::BIROKRASI_SISIPAN . '/%';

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

        if ($request->filled('tanggal') && !in_array($request->tanggal, ['semua', 'Semua Tanggal'], true)) {
            $query->whereDay('created_at', (int) $request->tanggal);
        }
        if ($request->filled('bulan') && !in_array($request->bulan, ['semua', 'Semua Bulan'], true)) {
            $query->whereMonth('created_at', (int) $request->bulan);
        }
        if ($request->filled('tahun') && !in_array($request->tahun, ['semua', 'Semua Tahun'], true)) {
            $query->whereYear('created_at', (int) $request->tahun);
        }

        $media = $query->get();

        $media->transform(function ($item) use ($rakSisipan, $petaSisipan) {
            $item->file_url = asset(ltrim($item->file_path, '/'));

            if (!$rakSisipan) {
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
     * Unggah berkas ke Pustaka Media laporan. Berkas masuk rak unggulan atau rak sisipan
     * sesuai modal yang sedang terbuka.
     */
    public function uploadMedia(Request $request)
    {
        $jenis = $request->input('jenis') === MediaPath::BIROKRASI_SISIPAN
            ? MediaPath::BIROKRASI_SISIPAN
            : MediaPath::BIROKRASI_UNGGULAN;

        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp,avif|max:5120',
            'alt_text' => 'nullable|string|max:255',
            'jenis' => 'nullable|in:' . MediaPath::BIROKRASI_UNGGULAN . ',' . MediaPath::BIROKRASI_SISIPAN,
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $bytes = (int) $file->getSize();
            $filePath = MediaPath::simpan($file, $jenis);
            $fileName = basename($filePath);

            $media = MediaLibrary::create([
                'file_path' => $filePath,
                'file_name' => $fileName,
                'file_size' => $bytes > 1048576 ? round($bytes / 1048576, 1) . ' MB' : round($bytes / 1024, 0) . ' KB',
                'file_type' => 'image/' . pathinfo($fileName, PATHINFO_EXTENSION),
                'category' => self::RAK_MEDIA,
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
            'message' => count($uploaded) > 1 ? count($uploaded) . ' berkas berhasil diunggah.' : 'Gambar berhasil diunggah.',
            'data' => $uploaded,
        ]);
    }

    /**
     * Buang satu baris dari Pustaka Media laporan. Berkas aslinya sengaja dibiarkan:
     * isinya masih bisa dipakai laporan yang sudah tayang.
     */
    public function hapusMedia(MediaLibrary $media)
    {
        abort_unless($media->category === self::RAK_MEDIA, 404);

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka media.',
        ]);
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
            fn ($k) => $k !== null && array_key_exists($k, BirokrasiPublik::KATEGORI)
        )));
    }
}
