<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\LhkpnCategory;
use App\Models\LhkpnReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Kategori / Unggulan
        $selectedKategori = $request->input('kategori', 'Semua Kategori');
        if ($selectedKategori === 'Unggulan') {
            $query->where('is_featured', true);
        } elseif ($selectedKategori !== 'Semua Kategori' && !empty($selectedKategori)) {
            $query->whereHas('categories', function ($cq) use ($selectedKategori) {
                $cq->where('name', $selectedKategori)->orWhere('slug', $selectedKategori);
            });
        }

        // Filter Bulan
        $selectedBulan = (int)($request->input('bulan', 0));
        if ($selectedBulan > 0) {
            $query->whereMonth('articles.created_at', $selectedBulan);
        }

        // Filter Tahun
        $selectedTahun = (int)($request->input('tahun', now()->year));
        if ($selectedTahun > 0) {
            $query->whereYear('articles.created_at', $selectedTahun);
        }

        // Pengurutan
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('order', 'asc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }

        if ($sortBy === 'author') {
            $query->join('users', 'articles.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortOrder)
                  ->select('articles.*');
        } else {
            $query->orderBy('articles.created_at', $sortOrder);
        }

        // Paginasi: 8 baris per halaman
        $articles = $query->withCount([
            'notes' => fn ($query) => $query->whereNull('resolved_at'),
        ])->paginate(8)->withQueryString();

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
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus artikel berita.');
        }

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
        $selectedBulan = (int)($request->input('bulan', 0));
        if ($selectedBulan > 0) {
            $query->whereMonth('created_at', $selectedBulan);
        }

        // Filter Tahun
        $selectedTahun = (int)($request->input('tahun', now()->year));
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
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus pesan tanggapan masyarakat.');
        }

        $comment->delete();
        return back()->with('success', 'Pesan tanggapan berhasil dihapus.');
    }

    /**
     * Terima tanggapan sehingga tampil di halaman berita
     */
    public function acceptComment(Comment $comment)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menyetujui pesan tanggapan masyarakat.');
        }

        $comment->permission_status = Comment::PERMISSION_ACCEPTED;
        $comment->is_approved = true;
        $comment->save();

        return back()->with('success', 'Izin tanggapan diterima dan tanggapan kini tampil di halaman berita.');
    }

    /**
     * Tolak tanggapan sehingga tidak tampil di halaman berita
     */
    public function rejectComment(Comment $comment)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menolak pesan tanggapan masyarakat.');
        }

        $comment->permission_status = Comment::PERMISSION_REJECTED;
        $comment->is_approved = false;
        $comment->save();

        return back()->with('success', 'Izin tanggapan ditolak dan tanggapan disembunyikan dari halaman berita.');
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
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $selectedKategori = $request->input('kategori', 'Semua Kategori');
        if ($selectedKategori !== 'Semua Kategori' && !empty($selectedKategori)) {
            $query->whereHas('categories', function ($cq) use ($selectedKategori) {
                $cq->where('name', $selectedKategori)->orWhere('slug', $selectedKategori);
            });
        }

        $selectedBulan = (int)($request->input('bulan', 0));
        if ($selectedBulan > 0) {
            $query->whereMonth('created_at', $selectedBulan);
        }

        $selectedTahun = (int)($request->input('tahun', now()->year));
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

        $categories = LhkpnCategory::orderBy('name')->get();

        return view('admin.statistik.lhkpn', compact(
            'reports',
            'categories',
            'selectedKategori',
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
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus arsip laporan LHKPN.');
        }

        $lhkpn->delete();
        return redirect()->route('admin.statistik.lhkpn')->with('success', 'Laporan LHKPN berhasil dihapus.');
    }

    /**
     * Halaman Statistik Perkembangan (Visualisasi Pie/Donut Chart & Bar Chart)
     */
    public function perkembangan(Request $request)
    {
        $selectedTipe = strtolower($request->input('tipe', 'berita'));
        if (!in_array($selectedTipe, ['berita', 'pembaca', 'lhkpn'], true)) {
            $selectedTipe = 'berita';
        }

        $selectedTahun = (int)($request->input('tahun', now()->year));
        if ($selectedTahun < 2018 || $selectedTahun > 2030) {
            $selectedTahun = (int) now()->year;
        }

        $selectedBulan = (int)($request->input('bulan', now()->month));
        if ($selectedBulan < 1 || $selectedBulan > 12) {
            $selectedBulan = (int) now()->month;
        }

        $namaBulan = $this->bulanList[$selectedBulan] ?? 'Januari';

        $palette = ['#ff5376', '#0091ff', '#fbc02d', '#26a69a', '#8b5cf6', '#ff9800', '#e91e63', '#14b8a6', '#f97316', '#0ea5e9'];
        $currentYear = (int) now()->year;

        if ($selectedTipe === 'pembaca') {
            $cardTahunTitle = "Total Pembaca Berita Tahun {$selectedTahun}";
            $cardBulanTitle = "Total Pembaca Berita Bulan {$namaBulan}";
            $cardHistoryTitle = "Total Pembaca Berita dari tahun ke tahun";

            $donutTahun = $this->donutFromCategoryRows(
                $this->articleCategoryTotals($selectedTahun, null, 'views'),
                $palette
            );
            $donutBulan = $this->donutFromCategoryRows(
                $this->articleCategoryTotals($selectedTahun, $selectedBulan, 'views'),
                $palette
            );
            $barHistory = $this->yearlyHistory($currentYear - 6, $currentYear, 'views', $palette);
        } elseif ($selectedTipe === 'lhkpn') {
            $cardTahunTitle = "Total Laporan LHKPN Tahun {$selectedTahun}";
            $cardBulanTitle = "Total Laporan LHKPN Bulan {$namaBulan}";
            $cardHistoryTitle = "Total Laporan LHKPN dari tahun ke tahun";

            $donutTahun = $this->donutFromCategoryRows(
                $this->lhkpnCategoryTotals($selectedTahun, null),
                $palette
            );
            $donutBulan = $this->donutFromCategoryRows(
                $this->lhkpnCategoryTotals($selectedTahun, $selectedBulan),
                $palette
            );
            $barHistory = $this->yearlyHistory($currentYear - 6, $currentYear, 'lhkpn', $palette);
        } else {
            $cardTahunTitle = "Total unggahan Berita Tahun {$selectedTahun}";
            $cardBulanTitle = "Total unggahan Berita Bulan {$namaBulan}";
            $cardHistoryTitle = "Total unggahan Berita dari tahun ke tahun";

            $donutTahun = $this->donutFromCategoryRows(
                $this->articleCategoryTotals($selectedTahun, null, 'articles'),
                $palette
            );
            $donutBulan = $this->donutFromCategoryRows(
                $this->articleCategoryTotals($selectedTahun, $selectedBulan, 'articles'),
                $palette
            );
            $barHistory = $this->yearlyHistory($currentYear - 6, $currentYear, 'articles', $palette);
        }

        $bulanList = $this->bulanList;

        return view('admin.statistik.perkembangan', compact(
            'selectedTipe',
            'selectedTahun',
            'selectedBulan',
            'namaBulan',
            'bulanList',
            'cardTahunTitle',
            'cardBulanTitle',
            'cardHistoryTitle',
            'donutTahun',
            'donutBulan',
            'barHistory'
        ));
    }

    /**
     * Total artikel per kategori untuk satu tahun, opsional dibatasi satu bulan.
     */
    protected function articleCategoryTotals(int $year, ?int $month, string $metric): array
    {
        $query = Category::query()
            ->join('article_category', 'categories.id', '=', 'article_category.category_id')
            ->join('articles', 'articles.id', '=', 'article_category.article_id')
            ->whereYear('articles.created_at', $year)
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->orderBy('categories.name');

        if ($month !== null) {
            $query->whereMonth('articles.created_at', $month);
        }

        $query->selectRaw($metric === 'views'
            ? 'categories.name as name, COALESCE(SUM(articles.views_count), 0) as total'
            : 'categories.name as name, COUNT(DISTINCT articles.id) as total');

        return $query->get()
            ->map(fn ($row) => ['name' => $row->name, 'total' => (int) $row->total])
            ->all();
    }

    /**
     * Total laporan LHKPN per kategori untuk satu tahun, opsional dibatasi satu bulan.
     */
    protected function lhkpnCategoryTotals(int $year, ?int $month): array
    {
        $query = LhkpnCategory::query()
            ->join('lhkpn_report_category', 'lhkpn_categories.id', '=', 'lhkpn_report_category.lhkpn_category_id')
            ->join('lhkpn_reports', 'lhkpn_reports.id', '=', 'lhkpn_report_category.lhkpn_report_id')
            ->whereYear('lhkpn_reports.created_at', $year)
            ->groupBy('lhkpn_categories.id', 'lhkpn_categories.name')
            ->orderByDesc('total')
            ->orderBy('lhkpn_categories.name')
            ->selectRaw('lhkpn_categories.name as name, COUNT(DISTINCT lhkpn_reports.id) as total');

        if ($month !== null) {
            $query->whereMonth('lhkpn_reports.created_at', $month);
        }

        return $query->get()
            ->map(fn ($row) => ['name' => $row->name, 'total' => (int) $row->total])
            ->all();
    }

    /**
     * Ubah agregasi per kategori menjadi data donut chart.
     */
    protected function donutFromCategoryRows(array $rows, array $palette): array
    {
        return collect($rows)
            ->filter(fn ($row) => (int) $row['total'] > 0)
            ->values()
            ->map(fn ($row, $index) => [
                'name' => $row['name'],
                'value' => (int) $row['total'],
                'color' => $palette[$index % count($palette)],
            ])
            ->all();
    }

    /**
     * Riwayat nilai per tahun untuk bar chart.
     */
    protected function yearlyHistory(int $startYear, int $endYear, string $metric, array $palette): array
    {
        $history = [];

        for ($year = $startYear, $index = 0; $year <= $endYear; $year++, $index++) {
            $value = match ($metric) {
                'views' => (int) Article::whereYear('created_at', $year)->sum('views_count'),
                'lhkpn' => LhkpnReport::whereYear('created_at', $year)->count(),
                default => Article::whereYear('created_at', $year)->count(),
            };

            $history[] = [
                'year' => (string) $year,
                'value' => $value,
                'color' => $palette[$index % count($palette)],
            ];
        }

        return $history;
    }
}
