<?php

namespace App\Http\Controllers;

use App\Models\BirokrasiCategory;
use App\Models\ReportBirokrasi;
use App\Models\ReportBirokrasiComment;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Halaman publik Reformasi Birokrasi.
 *
 * Mesinnya sengaja ditiru dari BeritaController: satu halaman daftar per kategori, halaman
 * detail dengan Terkini + Populer + Tanggapan, dan navigasi laporan sebelumnya/berikutnya.
 * Yang berbeda hanya wadah datanya (`report_birokrasi`, bukan `articles`) dan kategorinya,
 * yang diambil dari tabel birokrasi_categories, bukan tabel `categories` milik berita.
 */
class ReformasiBirokrasiController extends Controller
{
    /**
     * Segmen dasar URL seluruh halaman birokrasi.
     */
    public const BASE = 'reformasi-birokrasi';

    /**
     * Kunci wadah memo submenu di container.
     */
    protected const REGISTRY = 'birokrasi.submenu';

    /**
     * Registry submenu versi runtime: kunci => ['title', 'description']. Isinya dibaca dari tabel
     * birokrasi_categories supaya author bisa menambah submenu sendiri; slug-nya dipakai sebagai
     * segmen URL, isi kolom report_birokrasi_kategori.kategori, dan nilai checkbox widget Kategori
     * di form laporan — satu sumber untuk semuanya, seperti BeritaController::SATKERS pada berita.
     * Dimuat sekali per permintaan karena badge tabel petugas dan label halaman detail membacanya
     * per baris. Simpanannya ditaruh di container, bukan properti static, supaya tiap permintaan —
     * dan tiap tes — mulai dari kosong dan langsung melihat kategori yang baru dibuat author.
     */
    public static function kategori(): array
    {
        if (!app()->bound(self::REGISTRY)) {
            $submenu = BirokrasiCategory::aktif()->get()
                ->mapWithKeys(fn (BirokrasiCategory $c) => [
                    $c->slug => ['title' => $c->name, 'description' => (string) $c->description],
                ])
                ->all();

            app()->instance(self::REGISTRY, $submenu);
        }

        return app(self::REGISTRY);
    }

    /**
     * Pilihan widget "Jenis Laporan" pada form Tambahkan Laporan.
     */
    public const JENIS_LAPORAN = [
        'pengumuman' => 'Pengumuman',
        'informasi'  => 'Informasi',
        'laporan'    => 'Laporan',
        'artikel'    => 'Artikel',
        'infografis' => 'Infografis',
        'dokumen'    => 'Dokumen',
    ];

    /**
     * Halaman daftar laporan satu submenu.
     */
    public function index(string $kategori)
    {
        $config = self::kategoriConfig($kategori);

        return view('layouts.reformasi-birokrasi.kategori', [
            'kategoriKunci' => $kategori,
            'judulKategori' => $config['title'],
            'deskripsi'     => $config['description'],
            'laporanList'   => self::kategoriQuery($kategori)->with(['user', 'kategoris'])->get(),
        ]);
    }

    /**
     * Halaman induk: seluruh laporan tanpa menyaring submenu, sama seperti /satker pada berita.
     */
    public function induk()
    {
        return view('layouts.reformasi-birokrasi.kategori', [
            'kategoriKunci' => null,
            'judulKategori' => 'Reformasi Birokrasi',
            'deskripsi'     => 'Seluruh laporan Reformasi Birokrasi Badan Narkotika Nasional Kota Banjarmasin.',
            'laporanList'   => self::queryPublished()->with(['user', 'kategoris'])->get(),
        ]);
    }

    /**
     * Halaman detail satu laporan: Terkini, Populer, dan Tanggapan ikut dimuat.
     */
    public function show(string $kategori, string $slug)
    {
        $config = self::kategoriConfig($kategori);
        $laporan = self::findPublished($kategori, $slug);

        $laporan->increment('views_count');
        if (Auth::check()) {
            \App\Models\ContentNotificationRead::markAsSeen(Auth::user(), $laporan);
        }

        $tanggal = $laporan->published_at ?? $laporan->created_at;

        // Kartu navigasi memakai laporan sekategori lebih dulu; bila kategorinya hanya berisi satu
        // laporan, jatuh ke seluruh laporan supaya pengunjung tetap punya jalan lanjutan.
        $sebelumnya = self::laporanSebelumnya($kategori, $tanggal, $laporan->id)
            ?? self::laporanSebelumnya(null, $tanggal, $laporan->id);

        $sesudahnya = self::laporanSesudahnya($kategori, $tanggal, $laporan->id)
            ?? self::laporanSesudahnya(null, $tanggal, $laporan->id);

        return view('layouts.reformasi-birokrasi.detail', [
            'laporan'        => $laporan,
            'kategoriKunci'  => $kategori,
            'judulKategori'  => $config['title'],
            'sebelumnya'     => $sebelumnya,
            'sesudahnya'     => $sesudahnya,
            'terkini'        => self::sidebarTerkini($laporan),
            'populer'        => self::sidebarPopuler($laporan, $kategori),
            'tanggapanList'  => self::tanggapanTampil($laporan)->get(),
            'catatanLaporan' => $laporan->notes()->with('user.role')->orderBy('id')->get(),
        ]);
    }

    /**
     * Tanggapan yang layak tampil: yang sudah disetujui admin, plus milik penulis sendiri yang
     * masih menunggu persetujuan — persis aturan halaman berita.
     */
    protected static function tanggapanTampil(ReportBirokrasi $laporan)
    {
        return $laporan->tanggapan()
            ->with('user')
            ->where(function ($query) {
                $query->where('is_approved', true);

                if (Auth::check()) {
                    $query->orWhere(function ($own) {
                        $own->where('user_id', Auth::id())
                            ->where('permission_status', ReportBirokrasiComment::PERMISSION_PENDING);
                    });
                }
            })
            ->latest();
    }

    /**
     * Simpan tanggapan. Pengunjung wajib punya akun dan sudah masuk.
     */
    public function storeComment(Request $request, string $kategori, string $slug)
    {
        self::kategoriConfig($kategori);
        $laporan = self::findPublished($kategori, $slug);
        $redirectUrl = url(self::jalur($kategori) . '/' . $slug);

        $guard = \App\Support\TanggapanAntiSpam::validateAndGuard(
            $request,
            Auth::user(),
            ReportBirokrasiComment::class,
            'report_birokrasi_id',
            $laporan->id,
            $redirectUrl,
            'laporan'
        );

        if (!$guard['ok']) {
            return $guard['response'];
        }

        $komentar = ReportBirokrasiComment::create([
            'user_id' => Auth::id(),
            'report_birokrasi_id' => $laporan->id,
            'body' => $guard['body'],
            'is_approved' => false,
            'permission_status' => ReportBirokrasiComment::PERMISSION_PENDING,
        ]);

        \App\Support\TanggapanAntiSpam::recordSubmission(Auth::user());

        $pesan = 'Tanggapan Anda berhasil dikirim dan menunggu peninjauan admin.';

        if ($request->expectsJson()) {
            return response()->json([
                'sukses' => true,
                'pesan' => $pesan,
                'tanggapan' => view('layouts.berita.partials.tanggapan-item', ['comment' => $komentar])->render(),
                'jumlah' => self::tanggapanTampil($laporan)->count(),
            ]);
        }

        return redirect($redirectUrl)->with('success', $pesan);
    }

    /**
     * Ambil konfigurasi submenu dari kuncinya, hentikan permintaan bila tidak dikenal.
     */
    public static function kategoriConfig(string $kategori): array
    {
        $submenu = self::kategori();

        if (!array_key_exists($kategori, $submenu)) {
            abort(404, 'Kategori Reformasi Birokrasi tidak ditemukan.');
        }

        return $submenu[$kategori];
    }

    /**
     * Label satu kunci submenu. Dipakai badge tabel petugas dan tag halaman detail, jadi
     * nilai kosong atau nilai lama yang tidak dikenal tetap punya teks, bukan error 404.
     */
    public static function judulKategori(?string $kunci): string
    {
        return self::kategori()[$kunci]['title'] ?? 'Tanpa Kategori';
    }

    /**
     * Segmen URL lengkap satu submenu, misal reformasi-birokrasi/road-map.
     */
    public static function jalur(string $kategori): string
    {
        self::kategoriConfig($kategori);

        return self::BASE . '/' . $kategori;
    }

    /**
     * URL halaman daftar sebuah submenu; null bila kunci bukan submenu birokrasi.
     */
    public static function kategoriUrl(?string $kategori): ?string
    {
        return array_key_exists((string) $kategori, self::kategori()) ? url(self::jalur($kategori)) : null;
    }

    /**
     * URL halaman detail sebuah laporan. Submenu pertama yang menaunginya dipakai sebagai jalur,
     * sama seperti berita yang jatuh ke kategori pertamanya.
     */
    public static function detailUrl(ReportBirokrasi $laporan, ?string $kategori = null): string
    {
        $kategori = $kategori
            ?? $laporan->kategoriKunci()[0]
            ?? array_key_first(self::kategori());

        return url(self::jalur($kategori) . '/' . $laporan->slug);
    }

    /**
     * URL tujuan pengiriman tanggapan sebuah laporan.
     */
    public static function tanggapanUrl(string $kategori, string $slug): string
    {
        return url(self::jalur($kategori) . '/' . $slug . '/tanggapan');
    }

    /**
     * Label jenis untuk ditampilkan, memakai registry agar nilai lama tetap punya nama.
     */
    public static function jenisLabel(?string $jenis): string
    {
        return self::JENIS_LAPORAN[$jenis] ?? ($jenis ? ucfirst($jenis) : 'Laporan');
    }

    /**
     * Laporan terbit, disaring satu submenu bila kuncinya diberikan.
     */
    protected static function queryPublished(?string $kategori = null, ?int $kecualiId = null)
    {
        $query = ReportBirokrasi::query()->where('report_birokrasi.status', 'published');

        if ($kategori !== null) {
            $query->whereHas('kategoris', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        }

        if ($kecualiId !== null) {
            $query->where('report_birokrasi.id', '!=', $kecualiId);
        }

        return $query->orderByRaw('COALESCE(report_birokrasi.published_at, report_birokrasi.created_at) DESC');
    }

    /**
     * Query daftar satu submenu, terurut terbaru.
     */
    protected static function kategoriQuery(string $kategori)
    {
        return self::queryPublished($kategori);
    }

    protected static function findPublished(string $kategori, string $slug): ReportBirokrasi
    {
        return self::queryPublished($kategori)->where('report_birokrasi.slug', $slug)->firstOrFail();
    }

    /**
     * Satu langkah ke laporan sebelumnya, pada submenu tujuan atau pada seluruh laporan bila null.
     */
    protected static function laporanSebelumnya(?string $kategori, $tanggal, int $kecualiId): ?ReportBirokrasi
    {
        return self::queryPublished($kategori, $kecualiId)
            ->whereRaw('COALESCE(report_birokrasi.published_at, report_birokrasi.created_at) < ?', [$tanggal])
            ->with(['kategoris'])
            ->first();
    }

    /**
     * Satu langkah ke laporan berikutnya.
     */
    protected static function laporanSesudahnya(?string $kategori, $tanggal, int $kecualiId): ?ReportBirokrasi
    {
        return self::queryPublished($kategori, $kecualiId)
            ->whereRaw('COALESCE(report_birokrasi.published_at, report_birokrasi.created_at) > ?', [$tanggal])
            ->orderByRaw('COALESCE(report_birokrasi.published_at, report_birokrasi.created_at) ASC')
            ->with(['kategoris'])
            ->first();
    }

    /**
     * Sidebar Terkini: laporan terbit terbaru apa pun submenu-nya.
     */
    public static function sidebarTerkini(ReportBirokrasi $dibaca)
    {
        return ReportBirokrasi::query()
            ->where('status', 'published')
            ->where('id', '!=', $dibaca->id)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(4)
            ->with(['kategoris'])
            ->get();
    }

    /**
     * Sidebar Populer: laporan terpopuler di submenu yang sama dengan yang sedang dibaca.
     */
    public static function sidebarPopuler(ReportBirokrasi $dibaca, string $kategori)
    {
        return self::queryPublished($kategori, $dibaca->id)
            ->reorder()
            ->orderByDesc('report_birokrasi.views_count')
            ->orderByRaw('COALESCE(report_birokrasi.published_at, report_birokrasi.created_at) DESC')
            ->limit(6)
            ->with(['kategoris'])
            ->get();
    }

    /**
     * URL gambar sampul laporan, memakai gambar cadangan berita bila belum dipasang.
     */
    public static function gambarUtama(ReportBirokrasi $laporan): string
    {
        return $laporan->featured_image
            ? asset(ltrim($laporan->featured_image, '/'))
            : asset(MediaPath::DEFAULT_UNGGULAN);
    }

    /**
     * Format tanggal Indonesia, memakai mesin format yang sama dengan berita.
     */
    public static function formatTanggal($tanggal): string
    {
        return BeritaController::formatTanggal($tanggal);
    }
}
