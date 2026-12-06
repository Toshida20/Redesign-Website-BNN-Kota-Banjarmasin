<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\MediaLibrary;
use App\Models\PpidCategory;
use App\Models\PpidReport;
use App\Support\AltText;
use App\Support\MediaPath;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Postingan PPID.
 *
 * Satu postingan = satu blok di halaman publik /ppid. Author menulis heading bernomor
 * dan daftar tautan PDF langsung di dalam rich text, jadi tidak ada kolom judul: judul di
 * database hanyalah turunan heading pertama untuk tabel "Semua Postingan". Blok itu hidup
 * di salah satu dari 12 menu sidebar (ppid_categories), sehingga pilihannya tunggal,
 * tidak berganda seperti kategori berita.
 */
class PpidController extends Controller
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
     * Tampilan Halaman "Semua Postingan PPID" Dashboard Author
     */
    public function index(Request $request)
    {
        $query = PpidReport::with(['user', 'category']);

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
            $query->where('ppid_category_id', (int) $selectedKategori);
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

        $reports = $query->paginate(10)->withQueryString();

        $categories = $this->kategori();
        $bulanList = $this->bulanList;
        $tahunList = [2026, 2025, 2024, 2023];
        $tanggalList = range(1, 31);
        $searchTerm = $request->input('search', '');

        return view('author.ppid.index', compact(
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
            'searchTerm'
        ));
    }

    /**
     * Tampilan Halaman "Tambah Postingan PPID"
     */
    public function create()
    {
        return view('author.ppid.create', [
            'report' => null,
            'categories' => $this->kategori(),
            'bulanList' => $this->bulanList,
            'tahunList' => [2026, 2025, 2024, 2023],
        ]);
    }

    /**
     * Menyimpan Postingan PPID Baru
     */
    public function store(Request $request)
    {
        [$validated, $status, $akanTerbit] = $this->validasi($request);

        $content = (string) $request->input('content', '');
        $title = PpidReport::judulDariKonten($content);

        PpidReport::create([
            'user_id' => Auth::id(),
            'ppid_category_id' => $validated['ppid_category_id'] ?? null,
            'title' => $title,
            'slug' => $this->slugBaru(Str::slug($title)),
            'content' => $content,
            'status' => $status,
            'published_at' => $akanTerbit ? $this->waktuTerbit() : null,
            'views_count' => 0,
        ]);

        return redirect()->route('author.ppid.index')->with(
            'success',
            $akanTerbit ? 'Postingan PPID berhasil diterbitkan.' : 'Draf postingan PPID berhasil disimpan.'
        );
    }

    /**
     * Tampilan Halaman "Sunting Postingan PPID"
     */
    public function edit(PpidReport $report)
    {
        return view('author.ppid.create', [
            'report' => $report,
            'categories' => $this->kategori(),
            'bulanList' => $this->bulanList,
            'tahunList' => [2026, 2025, 2024, 2023],
        ]);
    }

    /**
     * Memperbarui Postingan PPID
     */
    public function update(Request $request, PpidReport $report)
    {
        // Edit Cepat di tabel "Semua Postingan" tidak mengirim isi postingan, jadi isi asli
        // ikut terbawa ke validasi supaya status Terbit tidak memaksa author menulis ulang.
        if ($request->boolean('edit_cepat')) {
            $request->merge(['content' => $report->content]);
        }

        [$validated, $status, $akanTerbit] = $this->validasi($request);

        $content = (string) $request->input('content', '');
        $title = PpidReport::judulDariKonten($content);

        $report->update([
            'ppid_category_id' => $validated['ppid_category_id'] ?? $report->ppid_category_id,
            'title' => $title,
            'slug' => $this->slugBaru(Str::slug($title), $report->id),
            'content' => $content,
            'status' => $status,
            'published_at' => $akanTerbit ? $this->waktuTerbit() : $report->published_at,
        ]);

        return redirect()->route('author.ppid.index')->with(
            'success',
            $akanTerbit ? 'Postingan PPID berhasil diperbarui.' : 'Draf postingan PPID berhasil disimpan.'
        );
    }

    /**
     * Menghapus Postingan PPID
     */
    public function destroy(PpidReport $report)
    {
        $report->delete();

        return redirect()->route('author.ppid.index')->with('success', 'Postingan PPID berhasil dihapus.');
    }

    /**
     * Duplikasi Postingan PPID sebagai draf
     */
    public function duplicate(PpidReport $report)
    {
        PpidReport::create([
            'user_id' => Auth::id(),
            'ppid_category_id' => $report->ppid_category_id,
            'title' => $report->title . ' (Duplikat)',
            'slug' => $this->slugBaru($report->slug . '-duplikat'),
            'content' => $report->content,
            'status' => 'draft',
            'published_at' => null,
            'views_count' => 0,
        ]);

        return redirect()->route('author.ppid.index')->with('success', 'Postingan PPID berhasil diduplikasi sebagai draf.');
    }

    /**
     * Pratinjau postingan PPID dari isian form (belum disimpan)
     */
    public function preview(Request $request)
    {
        $content = (string) $request->input('content', '');

        $report = new PpidReport([
            'user_id' => Auth::id(),
            'ppid_category_id' => $request->input('ppid_category_id') ?: null,
            'title' => PpidReport::judulDariKonten($content),
            'slug' => 'pratinjau-ppid',
            'content' => $content,
            'status' => 'published',
            'published_at' => now(),
            'views_count' => 0,
        ]);

        $report->setRelation('user', Auth::user());
        $report->setRelation('category', $report->ppid_category_id ? PpidCategory::find($report->ppid_category_id) : null);

        return $this->tampilPratinjau($report);
    }

    /**
     * Pratinjau postingan PPID yang sudah tersimpan
     */
    public function previewSaved(PpidReport $report)
    {
        $report->load(['user', 'category']);

        return $this->tampilPratinjau($report);
    }

    /**
     * Daftar Berkas Pustaka Media khusus PPID (dokumen yang disisipkan ke isi postingan)
     */
    public function mediaList(Request $request)
    {
        $query = MediaLibrary::where('category', 'ppid')
            ->where('file_path', 'like', 'storage/' . MediaPath::PPID_BERKAS . '/%')
            ->latest();

        if ($request->filled('search')) {
            $query->where('file_name', 'like', '%' . trim($request->search) . '%');
        }

        if ($request->filled('tipe') && !in_array($request->tipe, ['semua', 'Semua'], true)) {
            $tipe = strtolower($request->tipe);
            if ($tipe === 'pdf') {
                $query->where(function ($q) {
                    $q->where('file_type', 'like', '%pdf%')->orWhere('file_path', 'like', '%.pdf');
                });
            } elseif (in_array($tipe, ['doc', 'docx', 'word'], true)) {
                $query->where(function ($q) {
                    $q->where('file_type', 'like', '%word%')
                      ->orWhere('file_type', 'like', '%officedocument%')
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

        $media = $query->get()->transform(function ($item) {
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
     * Unggah dokumen ke rak berkas PPID. Hanya dokumen: wadah publiknya berupa daftar
     * tautan berkas, jadi gambar tidak punya tempat di sini.
     */
    public function uploadMedia(Request $request)
    {
        $dokumen = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt'];

        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => [
                'required',
                'file',
                'max:20480',
                function ($attribute, $file, $fail) use ($dokumen) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (!in_array($ext, $dokumen, true)) {
                        $fail('Berkas ' . $file->getClientOriginalName() . ' tidak didukung. Format yang diterima di sini: PDF, DOCX, DOC, XLSX, PPTX, CSV, TXT (dokumen, bukan gambar).');
                    }
                },
            ],
            'alt_text' => 'nullable|string|max:255',
        ], [
            'files.*.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $bytes = (int) $file->getSize();

            $media = MediaLibrary::create([
                'file_name' => trim((string) $request->input('alt_text', ''))
                    ?: AltText::bersihkanNamaBerkas($file->getClientOriginalName()),
                'file_path' => MediaPath::simpan($file, MediaPath::PPID_BERKAS),
                'file_size' => $bytes,
                'file_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'category' => 'ppid',
            ]);

            $ext = strtolower(pathinfo($media->file_path, PATHINFO_EXTENSION));
            $media->file_url = asset(ltrim($media->file_path, '/'));
            $media->file_extension = $ext;
            $media->is_image = false;
            $media->is_pdf = $ext === 'pdf';
            $media->is_doc = in_array($ext, ['doc', 'docx'], true);
            $media->file_size_formatted = $this->formatBytes($bytes);
            $uploaded[] = $media;
        }

        return response()->json([
            'success' => true,
            'message' => count($uploaded) . ' berkas berhasil diunggah ke Pustaka Berkas PPID.',
            'data' => $uploaded,
        ]);
    }

    /**
     * Hapus baris pustaka berkas PPID. Berkasnya sendiri hanya ikut terhapus kalau
     * bukan aset bawaan (MediaPath::hapus() menjaga folder bawaan/ dan default/).
     */
    public function hapusMedia(MediaLibrary $media)
    {
        abort_unless($media->category === 'ppid', 404);

        MediaPath::hapus($media->file_path);
        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka berkas PPID.',
        ]);
    }

    /**
     * 12 menu sidebar /ppid, urut sama seperti di halaman publik.
     */
    private function kategori()
    {
        return PpidCategory::orderBy('sort_order')->orderBy('id')->get();
    }

    /**
     * Aturan validasi bersama store() dan update(). Kategori dan isi hanya wajib saat
     * menerbitkan, supaya draf bisa disimpan setengah jalan. Judul tidak divalidasi
     * karena ia diturunkan dari heading pertama isi postingan.
     */
    private function validasi(Request $request): array
    {
        $status = ($request->input('action') === 'draft') ? 'draft' : 'published';
        $akanTerbit = $status === 'published';

        $validated = $request->validate([
            'content' => $akanTerbit ? 'required|string' : 'nullable|string',
            'action' => 'nullable|string|in:publish,draft',
            'ppid_category_id' => $akanTerbit ? 'required|integer|exists:ppid_categories,id' : 'nullable|integer',
        ], [
            'content.required' => 'Isi postingan PPID tidak boleh kosong saat menerbitkan.',
            'ppid_category_id.required' => 'Pilih dulu kategori tempat postingan ini akan tampil di halaman PPID.',
            'ppid_category_id.exists' => 'Kategori PPID yang dipilih tidak dikenali.',
        ]);

        return [$validated, $status, $akanTerbit];
    }

    /**
     * Slug unik; angka penambah dipakai kalau judul yang sama sudah pernah dipakai.
     */
    private function slugBaru(string $baseSlug, ?int $kecualiId = null): string
    {
        $slug = $baseSlug ?: 'ppid-' . time();
        $counter = 1;

        while (
            PpidReport::where('slug', $slug)
                ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Waktu terbit dari isian form (tahun/bulan/tanggal/jam/menit), fallback ke sekarang.
     */
    private function waktuTerbit(): Carbon
    {
        try {
            return Carbon::create(
                (int) request()->input('tahun', now()->year),
                (int) request()->input('bulan', now()->month),
                (int) request()->input('tanggal', now()->day),
                (int) request()->input('jam', now()->hour),
                (int) request()->input('menit', now()->minute),
                0
            );
        } catch (\Exception $e) {
            return now();
        }
    }

    /**
     * Pratinjau dibuka di dalam wadah publik /ppid, termasuk sidebar 12 menunya, supaya
     * author melihat sendiri panel tempat postingannya muncul. Hanya postingan ini yang
     * dikirim, jadi panel lain tampil kosong seperti wadah yang belum berisi.
     */
    private function tampilPratinjau(PpidReport $report)
    {
        return view('layouts.ppid.ppid', [
            'postinganPpid' => PpidReport::kelompokPerPanel(collect([$report])),
            'pratinjau' => true,
            'report' => $report,
            'catatanPos' => $report->exists ? $report->notes()->with('user.role')->oldest()->get() : collect(),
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
