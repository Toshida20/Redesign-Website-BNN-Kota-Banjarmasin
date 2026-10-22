<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\LhkpnReport;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    /**
     * Daftar nama bulan dalam bahasa Indonesia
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
     * Halaman Statistik Berita Satuan Kerja
     */
    public function berita(Request $request)
    {
        $query = Article::with(['user', 'categories', 'comments.user']);

        // Filter Pencarian Teks
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Kategori / Unggulan
        $selectedKategori = $request->input('kategori', 'Unggulan');
        if ($selectedKategori === 'Unggulan') {
            $query->where('is_featured', true);
        } elseif ($selectedKategori !== 'Semua Kategori' && !empty($selectedKategori)) {
            $query->whereHas('categories', function ($cq) use ($selectedKategori) {
                $cq->where('name', $selectedKategori)->orWhere('slug', $selectedKategori);
            });
        }

        // Filter Bulan
        $selectedBulan = (int)($request->input('bulan', 10));
        if ($selectedBulan > 0) {
            $query->whereMonth('created_at', $selectedBulan);
        }

        // Filter Tahun
        $selectedTahun = (int)($request->input('tahun', 2026));
        if ($selectedTahun > 0) {
            $query->whereYear('created_at', $selectedTahun);
        }

        // Pengurutan
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('order', 'asc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }

        if ($sortBy === 'author') {
            $query->join('users', 'articles.user_id', '=', 'users.id')
                  ->orderBy('users.email', $sortOrder)
                  ->select('articles.*');
        } else {
            $query->orderBy('articles.created_at', $sortOrder);
        }

        // Paginasi: 8 baris per halaman
        $articles = $query->paginate(8)->withQueryString();

        // Format tanggal bahasa Indonesia dan simpan timestamp
        foreach ($articles as $article) {
            $dt = Carbon::parse($article->created_at);
            $namaBulan = $this->bulanList[(int)$dt->format('n')] ?? $dt->format('F');
            $article->formatted_created_at = $dt->format('d') . ' ' . $namaBulan . ' ' . $dt->format('Y');
            $article->raw_timestamp = $dt->timestamp;
        }

        $bulanList = $this->bulanList;
        $searchTerm = $request->input('search', '');
        $categories = Category::where('is_active', true)->get();

        return view('admin.statistik.berita', compact(
            'articles',
            'bulanList',
            'categories',
            'selectedKategori',
            'selectedBulan',
            'selectedTahun',
            'sortBy',
            'sortOrder',
            'searchTerm'
        ));
    }

    /**
     * Hapus artikel berita dari statistik
     */
    public function destroyBerita(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.statistik.berita')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Halaman Tanggapan Berita
     */
    public function tanggapan(Request $request, Article $article)
    {
        $query = $article->comments()->with('user');

        // Filter Pencarian Teks
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('body', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Bulan
        $selectedBulan = (int)($request->input('bulan', 10));
        if ($selectedBulan > 0) {
            $query->whereMonth('created_at', $selectedBulan);
        }

        // Filter Tahun
        $selectedTahun = (int)($request->input('tahun', 2026));
        if ($selectedTahun > 0) {
            $query->whereYear('created_at', $selectedTahun);
        }

        // Pengurutan
        $sortOrder = strtolower($request->input('order', 'asc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }
        $query->orderBy('created_at', $sortOrder);

        $comments = $query->paginate(8)->withQueryString();

        foreach ($comments as $comment) {
            $dt = Carbon::parse($comment->created_at);
            $namaBulan = $this->bulanList[(int)$dt->format('n')] ?? $dt->format('F');
            $comment->formatted_created_at = $dt->format('d') . ' ' . $namaBulan . ' ' . $dt->format('Y');
            $comment->raw_timestamp = $dt->timestamp;
        }

        $bulanList = $this->bulanList;
        $searchTerm = $request->input('search', '');

        return view('admin.statistik.tanggapan', compact(
            'article',
            'comments',
            'bulanList',
            'selectedBulan',
            'selectedTahun',
            'sortOrder',
            'searchTerm'
        ));
    }

    /**
     * Hapus tanggapan/komentar
     */
    public function destroyComment(\App\Models\Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Pesan tanggapan berhasil dihapus.');
    }

    /**
     * Halaman Statistik LHKPN
     */
    public function lhkpn(Request $request)
    {
        $query = LhkpnReport::with(['user', 'categories']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('periode', 'like', "%{$search}%");
            });
        }

        $selectedBulan = (int)($request->input('bulan', 10));
        if ($selectedBulan > 0) {
            $query->whereMonth('created_at', $selectedBulan);
        }

        $selectedTahun = (int)($request->input('tahun', 2026));
        if ($selectedTahun > 0) {
            $query->whereYear('created_at', $selectedTahun);
        }

        $sortOrder = strtolower($request->input('order', 'asc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }

        $reports = $query->orderBy('created_at', $sortOrder)->paginate(8)->withQueryString();

        foreach ($reports as $report) {
            $dt = Carbon::parse($report->created_at ?? now());
            $namaBulan = $this->bulanList[(int)$dt->format('n')] ?? $dt->format('F');
            $report->formatted_created_at = $dt->format('d') . ' ' . $namaBulan . ' ' . $dt->format('Y');
            $report->raw_timestamp = $dt->timestamp;
        }

        $bulanList = $this->bulanList;
        $searchTerm = $request->input('search', '');

        return view('admin.statistik.lhkpn', compact(
            'reports',
            'bulanList',
            'selectedBulan',
            'selectedTahun',
            'sortOrder',
            'searchTerm'
        ));
    }

    /**
     * Hapus laporan LHKPN
     */
    public function destroyLhkpn(LhkpnReport $lhkpn)
    {
        $lhkpn->delete();
        return redirect()->route('admin.statistik.lhkpn')->with('success', 'Laporan LHKPN berhasil dihapus.');
    }
}
