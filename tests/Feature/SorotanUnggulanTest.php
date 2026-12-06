<?php

namespace Tests\Feature;

use App\Http\Controllers\BeritaController;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SorotanUnggulanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    protected function buatBerita(string $judul, array $kategoriSlugs, string $publishedAt): Article
    {
        $article = Article::create([
            'user_id' => User::where('role_id', 4)->value('id') ?? 1,
            'title' => $judul,
            'slug' => Str::slug($judul),
            'excerpt' => 'Ringkasan ' . $judul,
            'content' => '<p>Isi ' . $judul . '</p>',
            'status' => 'published',
            'published_at' => $publishedAt,
        ]);

        // Seeder berita hanya menyiapkan Berita Utama & Berita Kegiatan, jadi kategori bidang
        // harus dibuat lebih dulu agar relasinya tidak kosong.
        $ids = array_map(function (string $slug) {
            return Category::firstOrCreate(['slug' => $slug], ['name' => Str::headline($slug), 'is_active' => true])->id;
        }, $kategoriSlugs);

        $article->categories()->sync($ids);

        return $article;
    }

    public function test_kategori_unggulan_dan_berita_satker_terdaftar_di_database_dan_registry(): void
    {
        $this->assertDatabaseHas('categories', ['slug' => 'berita-unggulan', 'name' => 'Unggulan']);
        $this->assertSame('unggulan', BeritaController::satkerFromCategorySlug('berita-unggulan'));
        $this->assertSame('unggulan', BeritaController::basePath('unggulan'));

        $this->assertDatabaseHas('categories', ['slug' => 'berita-satker', 'name' => 'Berita Satker']);
        $this->assertSame('berita-satker', BeritaController::satkerFromCategorySlug('berita-satker'));
        $this->assertSame('satker', BeritaController::basePath('berita-satker'));
    }

    public function test_halaman_unggulan_hanya_mengisi_berita_berkategori_unggulan(): void
    {
        $this->buatBerita('SOROTAN PALING PENTING', ['berita-unggulan'], '2026-12-05 08:00:00');
        $this->buatBerita('BUKAN SOROTAN', ['berita-utama'], '2026-12-06 08:00:00');

        $response = $this->get('/unggulan');

        $response->assertStatus(200);
        $response->assertSee('Unggulan');
        $response->assertSee('SOROTAN PALING PENTING');
        $response->assertDontSee('BUKAN SOROTAN');
    }

    public function test_sorotan_beranda_mendahulukan_unggulan_lalu_ditutup_berita_terbaru(): void
    {
        $lama = $this->buatBerita('SOROTAN LAMA', ['berita-unggulan'], '2026-10-01 08:00:00');
        $baru = $this->buatBerita('SOROTAN BARU', ['berita-unggulan'], '2026-12-01 08:00:00');
        $terbaruSeluruhnya = $this->buatBerita('TERBARU BUKAN SOROTAN', ['berita-utama'], '2026-12-31 08:00:00');

        $sorotan = BeritaController::sorotanBeranda();

        $this->assertSame(4, $sorotan->count(), 'Sorotan wajib selalu empat slot.');
        $this->assertSame(4, $sorotan->pluck('id')->unique()->count(), 'Slot cadangan tidak boleh mengulang berita.');
        $this->assertEqualsCanonicalizing(
            [$baru->slug, $lama->slug, $terbaruSeluruhnya->slug],
            $sorotan->take(3)->pluck('slug')->all()
        );
    }

    public function test_highlight_beranda_memakai_berita_nyata_bukan_teks_dummy(): void
    {
        $unggulan = $this->buatBerita('RENCANA KERJA TAHUN DEPAN', ['berita-unggulan'], '2026-12-05 08:00:00');

        $html = $this->get('/')->getContent();

        // Gambar bawaan masih dipakai seksi galeri lain di beranda, jadi pemeriksaan
        // "bukan teks dummy" dibatasi pada blok sorotan saja.
        $awal = strpos($html, '<section class="news-highlight">');
        $this->assertNotFalse($awal, 'Blok sorotan tidak ter-render.');
        $sorotanHtml = substr($html, $awal, strpos($html, '</section>', $awal) - $awal);

        $this->assertStringContainsString('RENCANA KERJA TAHUN DEPAN', $sorotanHtml);
        $this->assertStringContainsString('data-link="http://localhost/unggulan/' . $unggulan->slug . '"', $sorotanHtml);
        $this->assertStringContainsString('data-author="', $sorotanHtml);
        $this->assertStringNotContainsString('storage/unggulan/bawaan/Berita-1.jpeg', $sorotanHtml);
        $this->assertStringContainsString('href="http://localhost/unggulan" class="news-unggulan-link"', $sorotanHtml);
        $this->assertStringContainsString('class="news-author-name" title="Profil penulis segera hadir"', $sorotanHtml);
    }

    public function test_halaman_berita_satker_hanya_mengisi_berita_yang_ditandai(): void
    {
        // Aturan penulis: berita bidang harus memakai kategori Berita Satker agar masuk /satker.
        $this->buatBerita('PENGUMUMAN SUB BAGIAN', ['berita-satker', 'bidang-sub-bagian-umum'], '2026-12-02 08:00:00');
        $this->buatBerita('LIPUTAN REHABILITASI', ['berita-satker', 'bidang-rehabilitasi'], '2026-12-03 08:00:00');
        $lupa = $this->buatBerita('BERITA BIDANG TANPA TANDA', ['bidang-rehabilitasi'], '2026-12-04 08:00:00');

        $html = $this->get('/satker')->getContent();
        $this->assertStringContainsString('PENGUMUMAN SUB BAGIAN', $html);
        $this->assertStringContainsString('LIPUTAN REHABILITASI', $html);
        $this->assertStringNotContainsString($lupa->slug, $html);

        // Halaman kategori biasa: tidak ada baris tombol filter di bawah judul.
        $this->assertStringNotContainsString('berita-pill', $html);
    }

    public function test_kartu_di_halaman_berita_satker_menuju_detail_satker_sendiri(): void
    {
        $berita = $this->buatBerita('OPERASI GABUNGAN', ['berita-satker', 'bidang-pemberantasan'], '2026-12-05 08:00:00');

        $html = $this->get('/satker')->getContent();

        $this->assertStringContainsString('href="http://localhost/satker/' . $berita->slug . '"', $html);
        $this->get('/satker/' . $berita->slug)->assertStatus(200)->assertSee('OPERASI GABUNGAN');
    }

    public function test_item_dropdown_berita_satker_menuju_halaman_induk(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('<a href="http://localhost/satker">', $html);
    }
}
