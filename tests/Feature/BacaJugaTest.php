<?php

namespace Tests\Feature;

use App\Http\Controllers\BeritaController;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Support\BacaJuga;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BacaJugaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    private function buatBerita(string $judul, Category $kategori, string $status = 'published'): Article
    {
        $article = Article::create([
            'user_id' => User::where('role_id', 4)->value('id') ?? 1,
            'title' => $judul,
            'slug' => 'bj-' . strtolower(str_replace(' ', '-', $judul)),
            'excerpt' => 'Ringkasan ' . $judul,
            'content' => '<p>Isi ' . $judul . '</p>',
            'status' => $status,
            'published_at' => now(),
        ]);

        $article->categories()->sync([$kategori->id]);

        return $article;
    }

    public function test_penanda_baca_juga_terganti_kotak_tautan_di_halaman_detail(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->firstOrFail();
        $target = $this->buatBerita('TARGET UJI BACA JUGA', $kategori);
        $sumber = $this->buatBerita('SUMBER UJI BACA JUGA', $kategori);

        $sumber->update(['content' => '<p>Paragraf biasa.</p><p>[baca-juga slug="' . $target->slug . '"]</p>']);

        $response = $this->get(BeritaController::categoryUrl('berita-utama') . '/' . $sumber->slug);

        $response->assertOk();
        $response->assertSee('class="baca-juga"', false);
        $response->assertSee($target->title);
        $response->assertSee($target->slug);
        $response->assertDontSee('[baca-juga', false);
    }

    public function test_penanda_ke_draft_hilang_tanpa_jejak(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->firstOrFail();
        $target = $this->buatBerita('DRAFT UJI BACA JUGA', $kategori, 'draft');
        $sumber = $this->buatBerita('SUMBER UJI DRAFT', $kategori);

        $sumber->update(['content' => '<p>[baca-juga slug="' . $target->slug . '"]</p>']);

        $response = $this->get(BeritaController::categoryUrl('berita-utama') . '/' . $sumber->slug);

        $response->assertOk();
        $response->assertDontSee('baca-juga-link', false);
        $response->assertDontSee('[baca-juga', false);
    }

    public function test_penanda_slug_asing_hilang_dan_paragraf_tidak_kosong(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->firstOrFail();
        $sumber = $this->buatBerita('SUMBER UJI SLUG ASING', $kategori);

        $sumber->update(['content' => '<p>[baca-juga slug="tidak-ada-artikel-ini"]</p>']);

        $response = $this->get(BeritaController::categoryUrl('berita-utama') . '/' . $sumber->slug);

        $response->assertOk();
        $response->assertDontSee('[baca-juga', false);
        $response->assertDontSee('<p></p>', false);
    }

    public function test_strip_membuang_penanda_dari_teks_biasa(): void
    {
        $hasil = BacaJuga::strip('Ringkasan dengan [baca-juga slug=abc] penanda di tengah.');

        $this->assertStringNotContainsString('baca-juga', $hasil);
        $this->assertStringContainsString('Ringkasan dengan', $hasil);
    }

    public function test_daftar_kategori_tidak_bocatkan_penanda_mentah(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->firstOrFail();
        $sumber = $this->buatBerita('EXCERPT UJI BACA JUGA', $kategori);

        $sumber->update([
            'content' => '<p>[baca-juga slug="apa-ada-saja"]</p><p>Isi berita uji.</p>',
            'excerpt' => 'Isi berita uji dengan [baca-juga slug="apa-ada-saja"] penanda mentah.',
        ]);

        $response = $this->get(BeritaController::categoryUrl('berita-utama'));

        $response->assertOk();
        $response->assertDontSee('[baca-juga', false);
    }
}
