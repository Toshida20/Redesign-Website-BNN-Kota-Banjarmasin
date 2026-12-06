<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\LhkpnCategory;
use App\Models\LhkpnReport;
use App\Models\MediaLibrary;
use App\Models\StatisticReport;
use App\Support\AltText;
use App\Support\BacaJuga;
use App\Support\MediaPath;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LhkpnController extends Controller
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
     * Pilihan Jenis Postingan LHKPN (selaras widget Jenis Postingan pada Berita).
     * Disimpan ke kolom statistic_reports.jenis.
     */
    public const JENIS_LHKPN = [
        'pengumuman' => 'Pengumuman LHKPN',
        'informasi'  => 'Informasi LHKPN',
        'artikel'    => 'Artikel LHKPN',
        'infografis' => 'Infografis LHKPN',
    ];

    /**
     * Tampilan Halaman "Semua Postingan LHKPN" Dashboard Author
     */
    public function index(Request $request)
    {
        $query = StatisticReport::with('user');

        // 1. Filter Pencarian Teks (Judul atau Nama/Email Penulis)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filter Kategori / Tag
        $selectedKategori = $request->input('kategori');
        if (!empty($selectedKategori) && $selectedKategori !== 'Semua Kategori') {
            $query->where('tags', 'like', "%{$selectedKategori}%");
        }

        // 3. Filter Tanggal (Hari: 1 - 31)
        $selectedTanggal = $request->input('tanggal');
        if (!empty($selectedTanggal) && $selectedTanggal !== 'Semua Tanggal') {
            $tgl = (int) $selectedTanggal;
            if ($tgl > 0 && $tgl <= 31) {
                $query->where(function ($q) use ($tgl) {
                    $q->whereRaw('DAY(COALESCE(published_at, created_at)) = ?', [$tgl]);
                });
            }
        }

        // 4. Filter Bulan (1 - 12)
        $selectedBulan = $request->input('bulan');
        if (!empty($selectedBulan) && $selectedBulan !== 'Semua Bulan') {
            $bln = (int) $selectedBulan;
            if ($bln > 0 && $bln <= 12) {
                $query->where(function ($q) use ($bln) {
                    $q->whereRaw('MONTH(COALESCE(published_at, created_at)) = ?', [$bln]);
                });
            }
        }

        // 5. Filter Tahun
        $selectedTahun = $request->input('tahun');
        if (!empty($selectedTahun) && $selectedTahun !== 'Semua Tahun') {
            $thn = (int) $selectedTahun;
            if ($thn > 2000) {
                $query->where(function ($q) use ($thn) {
                    $q->whereRaw('YEAR(COALESCE(published_at, created_at)) = ?', [$thn]);
                });
            }
        }

        // 6. Urutan (Sort order)
        $sortOrder = strtolower($request->input('order', 'desc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'desc';
        }
        $query->orderBy('created_at', $sortOrder);

        // Paginasi 10 item per halaman
        $reports = $query->paginate(10)->withQueryString();

        $categories = LhkpnCategory::all();
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];
        $tanggalList = range(1, 31);
        $searchTerm = $request->input('search', '');

        // Media Library khusus poster LHKPN
        $mediaItems = MediaLibrary::where('category', 'lhkpn')->latest()->get();

        return view('author.lhkpn.index', compact(
            'reports',
            'categories',
            'bulanList',
            'tahunList',
            'tanggalList',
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
     * Tampilan Halaman "Tambahkan Postingan LHKPN"
     */
    public function create()
    {
        $categories = LhkpnCategory::all();
        $mediaItems = MediaLibrary::where('category', 'lhkpn')->latest()->get();
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];

        // Kandidat penyisip "Baca juga" di editor: artikel berita published.
        $bacaJugaArtikel = Article::where('status', 'published')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get(['slug', 'title']);

        $report = null;
        $jenisList = self::JENIS_LHKPN;

        return view('author.lhkpn.create', compact('report', 'categories', 'mediaItems', 'bulanList', 'tahunList', 'bacaJugaArtikel', 'jenisList'));
    }

    /**
     * Menyimpan Laporan LHKPN Baru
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
            'tags' => 'nullable|string|max:255',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer',
            'jenis' => 'nullable|string|in:' . implode(',', array_keys(self::JENIS_LHKPN)),
            'featured_image' => 'nullable|string',
        ], [
            'title.required' => 'Judul laporan LHKPN wajib diisi.',
            'content.required' => 'Isi laporan LHKPN tidak boleh kosong saat menerbitkan.',
        ]);

        $baseSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $baseSlug ?: 'lhkpn-' . time();
        $counter = 1;
        while (StatisticReport::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Susun tags dari teks atau checklist kategori
        $tagsList = [];
        if (!empty($validated['tags'])) {
            $tagsList = array_map('trim', explode(',', $validated['tags']));
        }
        if (!empty($validated['category_ids'])) {
            $catNames = LhkpnCategory::whereIn('id', $validated['category_ids'])->pluck('name')->all();
            $tagsList = array_unique(array_merge($tagsList, $catNames));
        }
        $tagsStr = implode(', ', array_filter($tagsList));

        // Format waktu publikasi
        $publishedAt = null;
        if ($akanTerbit) {
            $thn = (int) $request->input('tahun', now()->year);
            $bln = (int) $request->input('bulan', now()->month);
            $tgl = (int) $request->input('tanggal', now()->day);
            $jam = (int) $request->input('jam', now()->hour);
            $mnt = (int) $request->input('menit', now()->minute);

            try {
                $publishedAt = Carbon::create($thn, $bln, $tgl, $jam, $mnt, 0);
            } catch (\Exception $e) {
                $publishedAt = now();
            }
        }

        $thumbnail = $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN;

        StatisticReport::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'jenis' => $validated['jenis'] ?? 'pengumuman',
            'content' => (string) $request->input('content', ''),
            'tags' => $tagsStr ?: 'Pengadaan Barang dan Jasa, Tahap Pemilihan',
            'thumbnail' => $thumbnail,
            'status' => $status,
            'published_at' => $publishedAt,
            'views_count' => 0,
        ]);

        // Sinkronkan ke lhkpn_reports untuk statistik Admin
        LhkpnReport::updateOrCreate(
            ['slug' => $slug],
            [
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'thumbnail' => $thumbnail,
                'published_at' => $publishedAt,
                'views_count' => 0,
                'status' => $status,
            ]
        );

        $pesan = $akanTerbit ? 'Laporan LHKPN berhasil diterbitkan.' : 'Draf laporan LHKPN berhasil disimpan.';

        return redirect()->route('author.lhkpn.index')->with('success', $pesan);
    }

    /**
     * Tampilan Halaman "Sunting Postingan LHKPN"
     */
    public function edit(StatisticReport $report)
    {
        $categories = LhkpnCategory::all();
        $mediaItems = MediaLibrary::where('category', 'lhkpn')->latest()->get();
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];

        $bacaJugaArtikel = Article::where('status', 'published')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get(['slug', 'title']);

        $report->load('user');

        $jenisList = self::JENIS_LHKPN;

        return view('author.lhkpn.create', compact('report', 'categories', 'mediaItems', 'bulanList', 'tahunList', 'bacaJugaArtikel', 'jenisList'));
    }

    /**
     * Memperbarui Postingan LHKPN
     */
    public function update(Request $request, StatisticReport $report)
    {
        $status = ($request->input('action') === 'draft') ? 'draft' : 'published';
        $akanTerbit = $status === 'published';

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'content' => $akanTerbit ? 'required|string' : 'nullable|string',
            'action' => 'nullable|string|in:publish,draft',
            'tags' => 'nullable|string|max:255',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer',
            'jenis' => 'nullable|string|in:' . implode(',', array_keys(self::JENIS_LHKPN)),
            'featured_image' => 'nullable|string',
        ], [
            'title.required' => 'Judul laporan LHKPN wajib diisi.',
            'content.required' => 'Isi laporan LHKPN tidak boleh kosong saat menerbitkan.',
        ]);

        $baseSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $baseSlug ?: 'lhkpn-' . $report->id;
        $counter = 1;
        while (StatisticReport::where('slug', $slug)->where('id', '!=', $report->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $tagsList = [];
        if (!empty($validated['tags'])) {
            $tagsList = array_map('trim', explode(',', $validated['tags']));
        }
        if (!empty($validated['category_ids'])) {
            $catNames = LhkpnCategory::whereIn('id', $validated['category_ids'])->pluck('name')->all();
            $tagsList = array_unique(array_merge($tagsList, $catNames));
        }
        $tagsStr = implode(', ', array_filter($tagsList));

        $publishedAt = $report->published_at;
        if ($akanTerbit) {
            $thn = (int) $request->input('tahun', now()->year);
            $bln = (int) $request->input('bulan', now()->month);
            $tgl = (int) $request->input('tanggal', now()->day);
            $jam = (int) $request->input('jam', now()->hour);
            $mnt = (int) $request->input('menit', now()->minute);

            try {
                $publishedAt = Carbon::create($thn, $bln, $tgl, $jam, $mnt, 0);
            } catch (\Exception $e) {
                $publishedAt = now();
            }
        }

        $oldSlug = $report->slug;
        $thumbnail = $request->input('featured_image') ?: ($report->thumbnail ?: MediaPath::DEFAULT_UNGGULAN);

        $report->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'jenis' => $validated['jenis'] ?? $report->jenis,
            'content' => (string) $request->input('content', ''),
            'tags' => $tagsStr ?: $report->tags,
            'thumbnail' => $thumbnail,
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        // Sinkronkan ke lhkpn_reports
        LhkpnReport::where('slug', $oldSlug)->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'thumbnail' => $thumbnail,
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        $pesan = $akanTerbit ? 'Laporan LHKPN berhasil diperbarui.' : 'Draf laporan LHKPN berhasil disimpan.';

        return redirect()->route('author.lhkpn.index')->with('success', $pesan);
    }

    /**
     * Menghapus Postingan LHKPN
     */
    public function destroy(StatisticReport $report)
    {
        $slug = $report->slug;
        $report->delete();

        LhkpnReport::where('slug', $slug)->delete();

        return redirect()->route('author.lhkpn.index')->with('success', 'Laporan LHKPN berhasil dihapus.');
    }

    /**
     * Duplikasi Postingan LHKPN
     */
    public function duplicate(StatisticReport $report)
    {
        $baseSlug = $report->slug . '-duplikat';
        $slug = $baseSlug;
        $counter = 1;
        while (StatisticReport::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $newReport = StatisticReport::create([
            'user_id' => Auth::id(),
            'title' => $report->title . ' (Duplikat)',
            'slug' => $slug,
            'content' => $report->content,
            'tags' => $report->tags,
            'thumbnail' => $report->thumbnail,
            'status' => 'draft',
            'published_at' => null,
            'views_count' => 0,
        ]);

        return redirect()->route('author.lhkpn.index')->with('success', 'Laporan LHKPN berhasil diduplikasi sebagai draf.');
    }

    /**
     * Pratinjau postingan LHKPN (sebelum disimpan / dari isian form)
     */
    public function preview(Request $request)
    {
        $tagsStr = (string) $request->input('tags', 'Pengadaan Barang dan Jasa, Tahap Pemilihan');
        if ($request->filled('category_ids')) {
            $catNames = LhkpnCategory::whereIn('id', (array) $request->input('category_ids'))->pluck('name')->all();
            if (!empty($catNames)) {
                $tagsStr = implode(', ', $catNames);
            }
        }

        $report = new StatisticReport([
            'user_id' => Auth::id(),
            'title' => trim((string) $request->input('title', '')) ?: 'Judul Laporan LHKPN',
            'slug' => Str::slug((string) $request->input('title', '')) ?: 'pratinjau-lhkpn',
            'content' => (string) $request->input('content', ''),
            'tags' => $tagsStr,
            'thumbnail' => $request->input('featured_image') ?: MediaPath::DEFAULT_UNGGULAN,
            'status' => 'published',
            'published_at' => now(),
            'views_count' => 0,
        ]);

        $report->setRelation('user', Auth::user());
        $report->setRelation('sections', collect());

        return view('layouts.ppid.lhkpn.lhkpn-report', [
            'report' => $report,
            'sections' => collect(),
            'penulis' => Auth::user()->name ?? 'Author BNNK',
            'tanggal' => BeritaController::formatTanggal(now()),
            'catatanPos' => collect(),
            'pratinjau' => true,
        ]);
    }

    /**
     * Pratinjau laporan LHKPN yang sudah tersimpan
     */
    public function previewSaved(StatisticReport $report)
    {
        $report->load(['user', 'sections.items', 'notes.user.role']);

        return view('layouts.ppid.lhkpn.lhkpn-report', [
            'report' => $report,
            'sections' => $report->sections,
            'penulis' => $report->user?->name ?? 'Author BNNK',
            'tanggal' => BeritaController::formatTanggal($report->published_at ?? $report->created_at),
            'catatanPos' => $report->notes,
            'pratinjau' => true,
        ]);
    }

    /**
     * Daftar Berkas Pustaka Media khusus LHKPN (Gambar, PDF, DOCX)
     */
    public function mediaList(Request $request)
    {
        // Satu rak per konteks modal, sama seperti berita yang memisahkan unggulan
        // dan sisipan: poster tidak lagi menumpuk bersama dokumen maupun gambar unggulan.
        $query = MediaLibrary::where('category', 'lhkpn')
            ->where('file_path', 'like', 'storage/' . MediaPath::rakLhkpn($request->input('rak')) . '/%')
            ->latest();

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

        $media->transform(function ($item) {
            $ext = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
            $item->file_url = asset(ltrim($item->file_path, '/'));
            $item->file_extension = $ext;
            $item->is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true);
            $item->is_pdf = $ext === 'pdf';
            $item->is_doc = in_array($ext, ['doc', 'docx'], true);
            $item->file_size_formatted = $this->formatBytes($item->file_size);
            $item->used_in_article = null;
            return $item;
        });

        return response()->json([
            'success' => true,
            'status' => 'success',
            'data' => $media,
        ]);
    }

    /**
     * Unggah berkas khusus (PDF, DOCX, Gambar) ke Pustaka Media LHKPN
     */
    public function uploadMedia(Request $request)
    {
        // Format yang diizinkan bergantung pada konteks modal tempat unggahan:
        // poster/gambar unggulan = gambar saja; pustaka berkas (editor) = dokumen saja.
        $usage = (string) $request->input('usage', '');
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
        ], [
            'files.*.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $bytes = (int) $file->getSize();
            // Simpan ke rak khusus konteks modal yang membuka tab unggah.
            $filePath = MediaPath::simpan($file, MediaPath::rakLhkpn($usage));
            $altText = trim((string) $request->input('alt_text', ''))
                ?: AltText::bersihkanNamaBerkas($file->getClientOriginalName());

            $media = MediaLibrary::create([
                'user_id' => Auth::id(),
                'file_name' => $altText,
                'file_path' => $filePath,
                'file_size' => $bytes,
                'file_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'category' => 'lhkpn',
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
            'message' => count($uploaded) . ' berkas berhasil diunggah ke Pustaka Media LHKPN.',
            'data' => $uploaded,
        ]);
    }

    /**
     * Hapus berkas dari Pustaka Media LHKPN
     */
    public function hapusMedia(MediaLibrary $media)
    {
        abort_unless($media->category === 'lhkpn', 404);

        MediaPath::hapus($media->file_path);
        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka media LHKPN.',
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
}
