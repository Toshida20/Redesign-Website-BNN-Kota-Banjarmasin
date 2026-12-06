<?php

namespace Tests\Feature;

use App\Models\BirokrasiCategory;
use App\Models\Category;
use App\Models\ReportBirokrasi;
use App\Models\ReportBirokrasiKategori;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterJenisPostinganTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_author_dashboard_memisahkan_jenis_dan_kategori_termasuk_laporan(): void
    {
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();

        $laporanCat = BirokrasiCategory::firstOrCreate(
            ['slug' => 'road-map'],
            ['name' => 'Road Map', 'is_active' => true]
        );

        $laporan = ReportBirokrasi::create([
            'user_id' => $author->id,
            'title' => 'Laporan Road Map 2026',
            'slug' => 'laporan-road-map-2026',
            'jenis' => 'laporan',
            'status' => 'published',
        ]);

        ReportBirokrasiKategori::create([
            'report_birokrasi_id' => $laporan->id,
            'kategori' => $laporanCat->slug,
        ]);

        // 1. Default Author Dashboard (Postingan Berita -> Semua Postingan):
        // Tidak menampilkan Laporan di dropdown Jenis, kategori Foto tampil sebagai kategori, kategori Video tidak di dropdown Kategori
        $res = $this->actingAs($author)->get(route('author.dashboard'));
        $res->assertStatus(200);
        $res->assertSee('Semua Jenis');
        $res->assertSee('Postingan Laporan');
        $res->assertSee('Semua Postingan');
        $res->assertSee('Tambahkan Postingan');
        $res->assertDontSee('Laporan Road Map 2026');

        $html = $res->getContent();
        $this->assertSame(1, preg_match('/<select[^>]*id="filterJenisPostingan"[^>]*>(.*?)<\/select>/s', $html, $jenisMatches));
        $this->assertStringNotContainsString('Laporan', $jenisMatches[1]);
        $this->assertStringNotContainsString('Foto', $jenisMatches[1]);

        $this->assertSame(1, preg_match('/<select[^>]*id="filterKategoriPostingan"[^>]*>(.*?)<\/select>/s', $html, $matches));
        $kategoriDropdownHtml = $matches[1];

        $fotoCat = Category::where('slug', 'berita-foto')->first();
        $videoCat = Category::where('slug', 'berita-video')->first();
        if ($fotoCat) {
            $this->assertStringContainsString($fotoCat->name, $kategoriDropdownHtml);
        }
        if ($videoCat) {
            $this->assertStringNotContainsString($videoCat->name, $kategoriDropdownHtml);
        }

        // 2. Filter jenis = berita/video dan kategori = berita-foto di Author Berita
        $this->actingAs($author)->get(route('author.dashboard', ['jenis' => 'berita']))->assertStatus(200);
        $this->actingAs($author)->get(route('author.dashboard', ['kategori' => 'berita-foto']))->assertStatus(200);
        $this->actingAs($author)->get(route('author.dashboard', ['jenis' => 'video']))->assertStatus(200);

        // 3. Author Postingan Laporan -> Semua Postingan: memiliki dropdown Jenis Laporan (khusus jenis laporan, tanpa Berita)
        $pengumumanLaporan = ReportBirokrasi::create([
            'user_id' => $author->id,
            'title' => 'Pengumuman Khusus RB',
            'slug' => 'pengumuman-khusus-rb',
            'jenis' => 'pengumuman',
            'status' => 'published',
        ]);
        ReportBirokrasiKategori::create([
            'report_birokrasi_id' => $pengumumanLaporan->id,
            'kategori' => $laporanCat->slug,
        ]);

        $resBirokrasi = $this->actingAs($author)->get(route('author.birokrasi.index', ['jenis' => 'pengumuman']));
        $resBirokrasi->assertStatus(200);
        $resBirokrasi->assertSee('Pengumuman Khusus RB');
        $resBirokrasi->assertDontSee('Laporan Road Map 2026');

        $biroHtml = $resBirokrasi->getContent();
        $this->assertSame(1, preg_match('/<select[^>]*id="filterJenisLaporan"[^>]*>(.*?)<\/select>/s', $biroHtml, $laporanJenisMatches));
        $this->assertStringContainsString('Pengumuman', $laporanJenisMatches[1]);
        $this->assertStringContainsString('Dokumen', $laporanJenisMatches[1]);
        $this->assertStringNotContainsString('Berita', $laporanJenisMatches[1]);
    }

    public function test_admin_statistik_berita_memisahkan_jenis_dan_menghapus_submenu_pos_berita(): void
    {
        $admin = User::where('email', 'admin@bnnk.go.id')->firstOrFail();
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();

        $laporanCat = BirokrasiCategory::firstOrCreate(
            ['slug' => 'road-map'],
            ['name' => 'Road Map', 'is_active' => true]
        );

        $laporan = ReportBirokrasi::create([
            'user_id' => $author->id,
            'title' => 'Laporan RB Admin Test',
            'slug' => 'laporan-rb-admin-test',
            'jenis' => 'laporan',
            'status' => 'published',
        ]);

        ReportBirokrasiKategori::create([
            'report_birokrasi_id' => $laporan->id,
            'kategori' => $laporanCat->slug,
        ]);

        // 1. Admin Statistik Berita: dropdown Jenis ada, submenu Pos Berita tidak ada, kategori Foto ada, kategori Video tidak ada
        $res = $this->actingAs($admin)->get(route('admin.statistik.berita', ['search' => 'Laporan RB Admin Test']));
        $res->assertStatus(200);
        $res->assertSee('Semua Jenis');
        $res->assertSee('Lihat Unggahan');
        $res->assertDontSee('Pos Berita');
        $res->assertSee('<option value="berita-foto"', false);
        $res->assertDontSee('<option value="berita-video"', false);
        $res->assertSee('Laporan RB Admin Test');

        // 2. Filter jenis = laporan
        $resLaporan = $this->actingAs($admin)->get(route('admin.statistik.berita', ['jenis' => 'laporan', 'kategori' => 'road-map']));
        $resLaporan->assertStatus(200);
        $resLaporan->assertSee('Laporan RB Admin Test');
        $resLaporan->assertSee('<option value="road-map" selected>' . e($laporanCat->name) . '</option>', false);

        // 3. Filter jenis = berita/video
        $this->actingAs($admin)->get(route('admin.statistik.berita', ['jenis' => 'berita']))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.statistik.berita', ['jenis' => 'video']))->assertStatus(200);
    }
}
