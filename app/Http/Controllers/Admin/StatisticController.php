<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\BirokrasiCategory;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ReportBirokrasi;
use App\Models\ReportBirokrasiComment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
        $selectedJenis = strtolower((string) $request->input('jenis', 'semua'));
        if (!in_array($selectedJenis, ['semua', 'berita', 'foto', 'video', 'laporan'], true)) {
            $selectedJenis = 'semua';
        }

        $selectedKategori = $request->input('kategori', 'Semua Kategori');
        if (empty($selectedKategori)) {
            $selectedKategori = 'Semua Kategori';
        }
        $selectedBulan = (int)($request->input('bulan', 0));
        $selectedTahun = (int)($request->input('tahun', now()->year));
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('order', 'asc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }

        $categories = Category::where('is_active', true)
            ->get()
            ->reject(fn ($cat) => in_array($cat->slug, BeritaController::slugJenisMedia(), true))
            ->values();
        $laporanCategories = BirokrasiCategory::aktif()->get();

        $buildArticleQuery = function () use ($request, $selectedJenis, $selectedKategori, $selectedBulan, $selectedTahun, $sortBy, $sortOrder) {
            $query = Article::with(['user', 'categories', 'comments.user'])->withCount([
                'notes' => fn ($nq) => $nq->whereNull('resolved_at'),
            ]);

            if ($selectedJenis !== 'semua') {
                $query->where('jenis', $selectedJenis);
            }

            if ($request->filled('search')) {
                $search = trim($request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('articles.title', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            if ($selectedKategori === 'Unggulan') {
                $query->where('is_featured', true);
            } elseif ($selectedKategori !== 'Semua Kategori') {
                $query->whereHas('categories', function ($cq) use ($selectedKategori) {
                    $cq->where('name', $selectedKategori)->orWhere('slug', $selectedKategori);
                });
            }

            if ($selectedBulan > 0) {
                $query->whereMonth('articles.created_at', $selectedBulan);
            }

            if ($selectedTahun > 0) {
                $query->whereYear('articles.created_at', $selectedTahun);
            }

            if ($sortBy === 'author') {
                $query->join('users', 'articles.user_id', '=', 'users.id')
                      ->orderBy('users.name', $sortOrder)
                      ->select('articles.*');
            } else {
                $query->orderBy('articles.created_at', $sortOrder);
            }

            return $query;
        };

        $buildLaporanQuery = function () use ($request, $selectedKategori, $selectedBulan, $selectedTahun, $sortBy, $sortOrder, $laporanCategories) {
            $query = ReportBirokrasi::with(['user', 'kategoris', 'tanggapan'])->withCount([
                'notes' => fn ($nq) => $nq->whereNull('resolved_at'),
            ]);

            if ($request->filled('search')) {
                $search = trim($request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('report_birokrasi.title', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            if ($selectedKategori !== 'Semua Kategori' && $selectedKategori !== 'Unggulan') {
                $matchedCat = $laporanCategories->first(fn ($c) => $c->slug === $selectedKategori || $c->name === $selectedKategori);
                $kategoriSlug = $matchedCat ? $matchedCat->slug : $selectedKategori;
                $query->whereHas('kategoris', function ($cq) use ($kategoriSlug) {
                    $cq->where('kategori', $kategoriSlug);
                });
            }

            if ($selectedBulan > 0) {
                $query->whereMonth('report_birokrasi.created_at', $selectedBulan);
            }

            if ($selectedTahun > 0) {
                $query->whereYear('report_birokrasi.created_at', $selectedTahun);
            }

            if ($sortBy === 'author') {
                $query->join('users', 'report_birokrasi.user_id', '=', 'users.id')
                      ->orderBy('users.name', $sortOrder)
                      ->select('report_birokrasi.*');
            } else {
                $query->orderBy('report_birokrasi.created_at', $sortOrder);
            }

            return $query;
        };

        if ($selectedJenis === 'laporan') {
            $articles = $buildLaporanQuery()->paginate(8)->withQueryString();
        } elseif ($selectedJenis !== 'semua') {
            $articles = $buildArticleQuery()->paginate(8)->withQueryString();
        } elseif ($selectedKategori !== 'Semua Kategori') {
            $articles = $buildArticleQuery()->paginate(8)->withQueryString();
        } else {
            $articleItems = $buildArticleQuery()->get();
            $laporanItems = $buildLaporanQuery()->get();

            $combined = $articleItems->concat($laporanItems);
            if ($sortBy === 'author') {
                $combined = $sortOrder === 'asc'
                    ? $combined->sortBy(fn ($item) => strtolower((string) ($item->user->name ?? '')))->values()
                    : $combined->sortByDesc(fn ($item) => strtolower((string) ($item->user->name ?? '')))->values();
            } else {
                $combined = $sortOrder === 'asc'
                    ? $combined->sortBy('created_at')->values()
                    : $combined->sortByDesc('created_at')->values();
            }

            $perPage = 8;
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $currentItems = $combined->slice(($currentPage - 1) * $perPage, $perPage)->values();

            $articles = new LengthAwarePaginator(
                $currentItems,
                $combined->count(),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        }

        // Format tanggal bahasa Indonesia dan simpan timestamp
        foreach ($articles as $article) {
            $dt = Carbon::parse($article->created_at);
            $namaBulan = $this->bulanList[(int)$dt->format('n')] ?? $dt->format('F');
            $article->formatted_created_at = $dt->format('d') . ' ' . $namaBulan . ' ' . $dt->format('Y');
            $article->raw_timestamp = $dt->timestamp;
        }

        \App\Models\ContentNotificationRead::attachUnreadFlags(Auth::user(), $articles);

        $bulanList = $this->bulanList;
        $searchTerm = $request->input('search', '');

        return view('admin.statistik.berita', compact(
            'articles',
            'bulanList',
            'categories',
            'laporanCategories',
            'selectedJenis',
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
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus artikel berita.');
        }

        $article->delete();
        return redirect()->route('admin.statistik.berita')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Hapus laporan dari statistik
     */
    public function destroyLaporan(ReportBirokrasi $laporan)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus laporan.');
        }

        $laporan->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Halaman Tanggapan Laporan
     */
    public function tanggapanLaporan(Request $request, ReportBirokrasi $laporan)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $laporan);
        return $this->renderTanggapanPage($request, $laporan->tanggapan()->with('user'), $laporan, true);
    }

    public function destroyLaporanComment(ReportBirokrasiComment $comment)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus pesan tanggapan masyarakat.');
        }

        $comment->delete();
        return back()->with('success', 'Pesan tanggapan berhasil dihapus.');
    }

    public function updateLaporanCommentStatus(Request $request, ReportBirokrasiComment $comment)
    {
        return $this->applyModerationStatus($request, $comment);
    }

    public function acceptLaporanComment(ReportBirokrasiComment $comment)
    {
        return $this->applyModerationStatus(new Request(['status' => ReportBirokrasiComment::PERMISSION_ACCEPTED]), $comment);
    }

    public function rejectLaporanComment(ReportBirokrasiComment $comment)
    {
        return $this->applyModerationStatus(new Request(['status' => ReportBirokrasiComment::PERMISSION_REJECTED]), $comment);
    }

    /**
     * Halaman Tanggapan Berita
     */
    public function tanggapan(Request $request, Article $article)
    {
        \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $article);
        return $this->renderTanggapanPage($request, $article->comments()->with('user'), $article, false);
    }

    private function renderTanggapanPage(Request $request, $query, $article, bool $isLaporan)
    {
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('body', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', "%{$search}%");
                  });
            });
        }

        $selectedStatus = strtolower((string) $request->input('status', 'semua'));
        if (in_array($selectedStatus, ['pending', 'accepted', 'spam', 'rejected'], true)) {
            $query->where('permission_status', $selectedStatus);
        } else {
            $selectedStatus = 'semua';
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
            'isLaporan',
            'comments',
            'bulanList',
            'selectedStatus',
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
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus pesan tanggapan masyarakat.');
        }

        $comment->delete();
        return back()->with('success', 'Pesan tanggapan berhasil dihapus.');
    }

    public function updateCommentStatus(Request $request, Comment $comment)
    {
        return $this->applyModerationStatus($request, $comment);
    }

    /**
     * Terima tanggapan sehingga berstatus Disetujui
     */
    public function acceptComment(Comment $comment)
    {
        return $this->applyModerationStatus(new Request(['status' => Comment::PERMISSION_ACCEPTED]), $comment);
    }

    /**
     * Tolak tanggapan
     */
    public function rejectComment(Comment $comment)
    {
        return $this->applyModerationStatus(new Request(['status' => Comment::PERMISSION_REJECTED]), $comment);
    }

    private function applyModerationStatus(Request $request, Comment|ReportBirokrasiComment $comment)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah status tanggapan.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,spam,rejected',
        ]);

        $status = $validated['status'];
        $comment->permission_status = $status;
        $comment->is_approved = $status === Comment::PERMISSION_ACCEPTED;
        $comment->save();

        $label = Comment::STATUS_LABELS[$status] ?? $status;

        return back()->with('success', "Status tanggapan berhasil diubah menjadi {$label}.");
    }

    /**
     * Halaman Statistik Perkembangan (Visualisasi Pie/Donut Chart & Bar Chart)
     */
    public function perkembangan(Request $request)
    {
        $selectedMetrik = strtolower((string) $request->input('metrik', ''));
        if ($selectedMetrik === '' && strtolower((string) $request->input('tipe', '')) === 'pembaca') {
            $selectedMetrik = 'pembaca';
        }
        if (!in_array($selectedMetrik, ['unggahan', 'pembaca'], true)) {
            $selectedMetrik = 'unggahan';
        }

        $selectedJenis = strtolower((string) $request->input('jenis', 'berita'));
        if (!in_array($selectedJenis, ['berita', 'laporan'], true)) {
            $selectedJenis = 'berita';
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

        $metricKey = $selectedMetrik === 'pembaca' ? 'views' : 'uploads';
        $labelJenis = $selectedJenis === 'laporan' ? 'Laporan' : 'Berita';
        $labelMetrik = $selectedMetrik === 'pembaca' ? 'Pembaca' : 'unggahan';

        $cardTahunTitle = "Total {$labelMetrik} {$labelJenis} Tahun {$selectedTahun}";
        $cardBulanTitle = "Total {$labelMetrik} {$labelJenis} Bulan {$namaBulan}";
        $cardHistoryTitle = "Total {$labelMetrik} {$labelJenis} dari tahun ke tahun";

        $donutTahun = $this->donutFromCategoryRows(
            $selectedJenis === 'laporan'
                ? $this->laporanCategoryTotals($selectedTahun, null, $metricKey)
                : $this->articleCategoryTotals($selectedTahun, null, $metricKey),
            $palette
        );
        $donutBulan = $this->donutFromCategoryRows(
            $selectedJenis === 'laporan'
                ? $this->laporanCategoryTotals($selectedTahun, $selectedBulan, $metricKey)
                : $this->articleCategoryTotals($selectedTahun, $selectedBulan, $metricKey),
            $palette
        );
        $barHistory = $this->yearlyHistory($currentYear - 6, $currentYear, $metricKey, $palette, $selectedJenis);

        $bulanList = $this->bulanList;

        return view('admin.statistik.perkembangan', compact(
            'selectedMetrik',
            'selectedJenis',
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
     * Total laporan per kategori untuk satu tahun, opsional dibatasi satu bulan.
     */
    protected function laporanCategoryTotals(int $year, ?int $month, string $metric): array
    {
        $query = BirokrasiCategory::query()
            ->join('report_birokrasi_kategori', 'birokrasi_categories.slug', '=', 'report_birokrasi_kategori.kategori')
            ->join('report_birokrasi', 'report_birokrasi.id', '=', 'report_birokrasi_kategori.report_birokrasi_id')
            ->whereYear('report_birokrasi.created_at', $year)
            ->groupBy('birokrasi_categories.id', 'birokrasi_categories.name')
            ->orderByDesc('total')
            ->orderBy('birokrasi_categories.name');

        if ($month !== null) {
            $query->whereMonth('report_birokrasi.created_at', $month);
        }

        $query->selectRaw($metric === 'views'
            ? 'birokrasi_categories.name as name, COALESCE(SUM(report_birokrasi.views_count), 0) as total'
            : 'birokrasi_categories.name as name, COUNT(DISTINCT report_birokrasi.id) as total');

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
    protected function yearlyHistory(int $startYear, int $endYear, string $metric, array $palette, string $jenis = 'berita'): array
    {
        $history = [];

        for ($year = $startYear, $index = 0; $year <= $endYear; $year++, $index++) {
            if ($jenis === 'laporan') {
                $value = $metric === 'views'
                    ? (int) ReportBirokrasi::whereYear('created_at', $year)->sum('views_count')
                    : ReportBirokrasi::whereYear('created_at', $year)->count();
            } else {
                $value = $metric === 'views'
                    ? (int) Article::whereYear('created_at', $year)->sum('views_count')
                    : Article::whereYear('created_at', $year)->count();
            }

            $history[] = [
                'year' => (string) $year,
                'value' => $value,
                'color' => $palette[$index % count($palette)],
            ];
        }

        return $history;
    }
}
