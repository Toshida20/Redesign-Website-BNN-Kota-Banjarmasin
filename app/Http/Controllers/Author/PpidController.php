<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\MediaLibrary;
use App\Models\PpidCategory;
use App\Models\PpidReport;
use App\Support\AltText;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
        $categories = $this->kategori()->load('report');
        $selectedKategori = $request->input('kategori');
        $selectedTanggal = $request->input('tanggal');
        $selectedBulan = $request->input('bulan');
        $selectedTahun = $request->input('tahun');
        $searchTerm = trim($request->input('search', ''));
        $sortOrder = strtolower($request->input('order', ''));
        if (!in_array($sortOrder, ['', 'asc', 'desc'], true)) {
            $sortOrder = '';
        }

        $rows = $categories->filter(function (PpidCategory $category) use ($selectedKategori, $selectedTanggal, $selectedBulan, $selectedTahun, $searchTerm) {
            if (!empty($selectedKategori) && $selectedKategori !== 'Semua Kategori' && (string) $category->id !== (string) $selectedKategori) {
                return false;
            }

            $report = $category->report;
            if ($searchTerm !== '' && !Str::contains(implode(' ', [
                $category->name, $report?->title,
            ]), $searchTerm, ignoreCase: true)) {
                return false;
            }

            foreach (['day' => $selectedTanggal, 'month' => $selectedBulan, 'year' => $selectedTahun] as $part => $value) {
                if ((int) $value > 0 && $report?->updated_at?->{$part} !== (int) $value) {
                    return false;
                }
            }

            return true;
        });

        if ($sortOrder !== '') {
            $rows = $rows->sortBy(fn (PpidCategory $category) => [
                $category->report?->updated_at === null ? 1 : 0,
                ($category->report?->updated_at?->timestamp ?? 0) * ($sortOrder === 'desc' ? -1 : 1),
                $category->sort_order,
                $category->id,
            ]);
        }
        $rows = $rows->values();
        \App\Models\ContentNotificationRead::attachUnreadFlags(Auth::user(), $rows);

        $bulanList = $this->bulanList;
        $tahunList = range(now()->year, 2023);
        $tanggalList = range(1, 31);

        return view('author.ppid.index', compact(
            'rows',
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

    public function edit(PpidCategory $category)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $category);

        return view('author.ppid.create', [
            'report' => $category->report,
            'category' => $category,
            'bulanList' => $this->bulanList,
            'tahunList' => range(now()->year, 2023),
        ]);
    }

    public function update(Request $request, PpidCategory $category)
    {
        $validated = $request->validate(['content' => 'present|nullable|string']);
        $content = (string) ($validated['content'] ?? '');

        DB::transaction(function () use ($category, $content) {
            // Mengunci kategori juga melindungi penyimpanan pertama saat belum ada isi.
            $category = PpidCategory::whereKey($category->id)->lockForUpdate()->firstOrFail();
            $report = $category->report ?? new PpidReport([
                'ppid_category_id' => $category->id,
                'user_id' => Auth::id(),
                'views_count' => 0,
            ]);
            $report->content = $content;
            $report->title = PpidReport::judulDariKonten($content);
            $report->slug = $this->slugBaru(Str::slug($report->title), $report->id);
            $report->status = $report->isiTerisi() ? 'published' : 'draft';
            $report->published_at = $report->isiTerisi() ? ($report->published_at ?? now()) : null;
            $report->updated_at = now();
            $report->save();

            $category->notif_updated_at = $report->isiTerisi() ? now() : null;
            $category->save();
        });

        return redirect()->route('author.ppid.index')->with('success', 'Isi PPID berhasil disimpan.');
    }

    public function previewCategory(PpidCategory $category)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $category);
        $report = $category->report ?? new PpidReport([
            'ppid_category_id' => $category->id,
            'user_id' => Auth::id(),
            'content' => '',
        ]);
        $report->setRelation('category', $category);

        return $this->tampilPratinjau($report);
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
        if ($report->category) {
            \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $report->category);
        }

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
            $item->uploaded_ago = $item->created_at
                ? \Carbon\Carbon::parse($item->created_at)->locale('id')->diffForHumans()
                : '-';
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
     * Pratinjau dibuka di dalam wadah publik /ppid, termasuk sidebar 12 menunya, supaya
     * author melihat sendiri panel tempat postingannya muncul. Hanya postingan ini yang
     * dikirim, jadi panel lain tampil kosong seperti wadah yang belum berisi.
     */
    private function tampilPratinjau(PpidReport $report)
    {
        return view('layouts.ppid.ppid', [
            'postinganPpid' => PpidReport::kelompokPerPanel(collect($report->isiTerisi() ? [$report] : [])),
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
