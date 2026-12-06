<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStatisticTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_guest_cannot_access_statistik_berita(): void
    {
        $response = $this->get('/admin/statistik/berita');
        $response->assertStatus(404);
        $response->assertSee('Page Not Found');
    }

    public function test_admin_can_access_statistik_berita_and_see_mockup_elements(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/statistik/berita');
        $response->assertStatus(200);

        // Sidebar dropdown submenu
        $response->assertSee('Lihat Unggahan');
        $response->assertSee('Berita Satuan Kerja');
        $response->assertSee('LHKPN');

        // Header controls
        $response->assertSee('Statistik Berita Satuan Kerja');
        $response->assertSee('Ketik yang ingin anda cari');
        $response->assertSee('Unggulan');
        $response->assertSee('Saring');

        // Table headers
        $response->assertSee('Judul Berita');
        $response->assertSee('Diunggah Oleh');
        $response->assertSee('Jumlah Pembaca');
        $response->assertSee('Dibuat sejak');

        // Aksi berupa dropdown bawah judul (standar author), bukan kolom "Aksi" terpisah
        $response->assertSee('author-row-actions', false);
        $response->assertSee('Lihat Tanggapan');
        $response->assertSee('Hapus Berita');
        $response->assertSee('btn-delete-berita', false);

        // Articles data. Tabel paginasi 8 baris dengan urutan lama-ke-baru, jadi berita
        // pembanding diambil lewat urutan terbaru-ke-lama agar tidak tergeser ke halaman dua.
        $beritaTerbaru = $this->actingAs($admin)->get('/admin/statistik/berita?sort_by=created_at&order=desc');

        $beritaTerbaru->assertStatus(200);
        $beritaTerbaru->assertSee('PERANG LAWAN MODUS BARU');
        $beritaTerbaru->assertSee('GELAR OPERASI GABUNGAN');
    }

    public function test_admin_can_access_statistik_lhkpn(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/statistik/lhkpn');
        $response->assertStatus(200);

        $response->assertSee('Statistik LHKPN');
        $response->assertSee('Judul Laporan LHKPN');
        $response->assertSee('Jumlah Pembaca');
    }

    public function test_admin_can_delete_article_from_statistic(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();

        $this->assertNotNull($article);

        $response = $this->actingAs($admin)->delete("/admin/statistik/berita/{$article->id}");
        $response->assertRedirect('/admin/statistik/berita');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_can_access_tanggapan_berita_and_see_mockup_data(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();

        $response = $this->actingAs($admin)->get("/admin/statistik/berita/{$article->id}/tanggapan");
        $response->assertStatus(200);

        $response->assertSee('Tanggapan Berita');
        $response->assertSee('admin-controls-top-row');
        $response->assertSee('admin-search-wrapper');
        $response->assertSee('admin-article-title-row');
        $response->assertSee('article-title-detail-link');
        $response->assertSee(strtoupper($article->title));
        $response->assertSee('freejpgtopng1@gmail.com');
        $response->assertSee('Berita yang sangat detail, sangat informatif.');
        $response->assertSee('author-row-actions', false);
        $response->assertSee('Hapus Tanggapan');
        $response->assertSee('btn-delete-tanggapan', false);
    }

    public function test_halaman_tanggapan_memakai_kolom_perizinan_dan_aksi_terima_tolak(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();
        $pengguna = User::where('email', 'freejpgtopng1@gmail.com')->first();

        $pending = Comment::create([
            'user_id' => $pengguna->id,
            'article_id' => $article->id,
            'body' => 'Tanggapan menunggu izin admin.',
            'is_approved' => false,
        ]);

        $response = $this->actingAs($admin)->get("/admin/statistik/berita/{$article->id}/tanggapan");
        $response->assertStatus(200);

        $response->assertSee('Perizinan');
        $response->assertSee('Izin Diterima');
        $response->assertSee('perizinan-status', false);
        $response->assertSee('/admin/statistik/tanggapan/' . $pending->id . '/terima', false);
        $response->assertSee('/admin/statistik/tanggapan/' . $pending->id . '/tolak', false);
    }

    public function test_admin_can_delete_tanggapan(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $comment = \App\Models\Comment::first();

        $this->assertNotNull($comment);

        $response = $this->actingAs($admin)->delete("/admin/statistik/tanggapan/{$comment->id}");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_guest_cannot_access_statistik_perkembangan(): void
    {
        $response = $this->get('/admin/statistik/perkembangan');
        $response->assertStatus(404);
        $response->assertSee('Page Not Found');
    }

    public function test_admin_can_access_statistik_perkembangan_and_see_mockup_elements(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/statistik/perkembangan');
        $response->assertStatus(200);

        // Sidebar link & icon
        $response->assertSee('Lihat Statistik Perkembangan');
        $response->assertSee('icon-perkembangan.png');

        // Main heading & layout
        $response->assertSee('Statistik Perkembangan');
        $response->assertSee('admin-perkembangan-card');
        $response->assertSee('donutChartTahun');
        $response->assertSee('donutChartBulan');
        $response->assertSee('barChartHistory');

        // Mockup card titles memakai tahun & bulan berjalan serta data asli database
        $response->assertSee('Total unggahan Berita Tahun ' . now()->year);
        $response->assertSee('Total unggahan Berita Bulan ' . $this->namaBulanSekarang());
        $response->assertSee('Total unggahan Berita dari tahun ke tahun');

        // Legend donut diisi dari kategori nyata di database
        $response->assertSee('perkembangan-legend-list', false);
    }

    public function test_admin_can_filter_statistik_perkembangan_by_pembaca_and_lhkpn(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        // 1. Filter Pembaca
        $responsePembaca = $this->actingAs($admin)->get('/admin/statistik/perkembangan?tipe=pembaca');
        $responsePembaca->assertStatus(200);
        $responsePembaca->assertSee('Total Pembaca Berita Tahun ' . now()->year);
        $responsePembaca->assertSee('Total Pembaca Berita Bulan ' . $this->namaBulanSekarang());
        $responsePembaca->assertSee('Total Pembaca Berita dari tahun ke tahun');

        // 2. Filter LHKPN
        $responseLhkpn = $this->actingAs($admin)->get('/admin/statistik/perkembangan?tipe=lhkpn');
        $responseLhkpn->assertStatus(200);
        $responseLhkpn->assertSee('Total Laporan LHKPN Tahun ' . now()->year);
        $responseLhkpn->assertSee('Total Laporan LHKPN Bulan ' . $this->namaBulanSekarang());
        $responseLhkpn->assertSee('Total Laporan LHKPN dari tahun ke tahun');
    }

    protected function namaBulanSekarang(): string
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $bulan[(int) now()->format('n')];
    }
}
