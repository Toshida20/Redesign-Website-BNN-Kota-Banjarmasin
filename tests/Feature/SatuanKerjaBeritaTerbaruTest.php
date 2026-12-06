<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SatuanKerjaBeritaTerbaruTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman bidang => kunci satker pada registry berita
     */
    protected const BIDANG = [
        '/satuan-kerja/kasubbag-umum' => 'kasubbag-umum',
        '/satuan-kerja/katim-bidang-pemberantasan' => 'berantas',
        '/satuan-kerja/katim-bidang-pencegahan-dan-pemberdayaan-masyarakat' => 'dayamas',
        '/satuan-kerja/katim-bidang-rehabilitasi' => 'rehab',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    protected function kategoriBidang(string $satker): Category
    {
        $config = \App\Http\Controllers\BeritaController::satkerConfig($satker);

        return Category::firstOrCreate(
            ['slug' => $config['category_slug']],
            ['name' => $config['title'], 'is_active' => true]
        );
    }

    protected function buatBerita(string $judul, Category $kategori, string $publishedAt): Article
    {
        $article = Article::create([
            'user_id' => User::where('role_id', 4)->value('id') ?? 1,
            'title' => $judul,
            'slug' => 'berita-' . strtolower(str_replace(' ', '-', $judul)),
            'excerpt' => 'Ringkasan ' . $judul,
            'content' => '<p>Isi ' . $judul . '</p>',
            'status' => 'published',
            'published_at' => $publishedAt,
        ]);

        $article->categories()->sync([$kategori->id]);

        return $article;
    }

    public function test_halaman_bidang_menampilkan_berita_terbaru_bidangnya_sendiri(): void
    {
        $umum = $this->kategoriBidang('kasubbag-umum');
        $berantas = $this->kategoriBidang('berantas');

        $this->buatBerita('BERITA PERTAMA SUBBAG UMUM', $umum, '2026-11-01 10:00:00');
        $this->buatBerita('BERITA KEDUA SUBBAG UMUM', $umum, '2026-11-02 10:00:00');
        $this->buatBerita('BERITA MILIK PEMBERANTASAN', $berantas, '2026-11-03 10:00:00');

        $halaman = $this->get('/satuan-kerja/kasubbag-umum');

        $halaman->assertStatus(200);
        $halaman->assertSee('Berita Terbaru');
        $halaman->assertSee('BERITA PERTAMA SUBBAG UMUM');
        $halaman->assertSee('BERITA KEDUA SUBBAG UMUM');

        // Berita bidang lain tidak boleh ikut tampil
        $halaman->assertDontSee('BERITA MILIK PEMBERANTASAN');
    }

    public function test_hanya_enam_berita_terbaru_yang_ditampilkan(): void
    {
        $umum = $this->kategoriBidang('kasubbag-umum');

        for ($nomor = 1; $nomor <= 9; $nomor++) {
            $this->buatBerita('BERITA NOMOR ' . $nomor, $umum, '2026-11-' . sprintf('%02d', $nomor) . ' 10:00:00');
        }

        $halaman = $this->get('/satuan-kerja/kasubbag-umum');

        $this->assertSame(6, substr_count($halaman->getContent(), 'class="berita-card"'));

        // Yang tersisa adalah enam berita paling baru
        $halaman->assertSee('BERITA NOMOR 9');
        $halaman->assertSee('BERITA NOMOR 4');
        $halaman->assertDontSee('BERITA NOMOR 3');
    }

    public function test_tombol_lihat_semua_berita_mengarah_ke_kategori_bidang(): void
    {
        foreach (self::BIDANG as $halaman => $satker) {
            $this->buatBerita('BERITA ' . strtoupper($satker), $this->kategoriBidang($satker), '2026-11-05 10:00:00');

            $this->get($halaman)->assertSee(
                'href="' . url(\App\Http\Controllers\BeritaController::basePath($satker)) . '" class="btn-lihat-berita"',
                false
            );
        }
    }

    public function test_semua_halaman_bidang_punya_bagian_berita_terbaru(): void
    {
        foreach (self::BIDANG as $halaman => $satker) {
            $judul = 'BERITA UJI ' . strtoupper($satker);
            $this->buatBerita($judul, $this->kategoriBidang($satker), '2026-11-05 10:00:00');

            $this->get($halaman)
                ->assertStatus(200)
                ->assertSee('Berita Terbaru')
                ->assertSee($judul);
        }
    }

    public function test_bagian_berita_terbaru_tidak_ditampilkan_bila_bidang_belum_punya_berita(): void
    {
        $this->kategoriBidang('kasubbag-umum');

        $halaman = $this->get('/satuan-kerja/kasubbag-umum');

        $halaman->assertStatus(200);
        $halaman->assertDontSee('Berita Terbaru');
        $halaman->assertDontSee('Lihat Semua Berita');
    }

    public function test_berita_draft_tidak_masuk_bagian_berita_terbaru(): void
    {
        $umum = $this->kategoriBidang('kasubbag-umum');

        $draft = $this->buatBerita('BERITA MASIH DRAFT', $umum, '2026-11-06 10:00:00');
        $draft->update(['status' => 'draft']);

        $this->buatBerita('BERITA SUDAH TERBIT', $umum, '2026-11-01 10:00:00');

        $this->get('/satuan-kerja/kasubbag-umum')
            ->assertSee('BERITA SUDAH TERBIT')
            ->assertDontSee('BERITA MASIH DRAFT');
    }

    public function test_tag_kartu_hanya_kategori_bidang_yang_sedang_dibuka(): void
    {
        $umum = $this->kategoriBidang('kasubbag-umum');
        $utama = Category::where('slug', 'berita-utama')->first();

        $berita = $this->buatBerita('BERITA DUA KATEGORI', $umum, '2026-11-04 10:00:00');
        $berita->categories()->attach($utama->id);

        $bagian = $this->bagianBeritaTerbaru($this->get('/satuan-kerja/kasubbag-umum')->getContent());

        $this->assertStringContainsString('Bidang Sub Bagian Umum', $bagian);
        $this->assertStringNotContainsString('Berita Utama', $bagian);
        $this->assertSame(1, substr_count($bagian, 'berita-tag-item'));
    }

    protected function bagianBeritaTerbaru(string $html): string
    {
        preg_match('/<section class="bidang-berita".*?<\/section>/s', $html, $match);

        return $match[0] ?? '';
    }
}
