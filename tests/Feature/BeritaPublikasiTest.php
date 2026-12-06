<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaPublikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    protected function beritaKategori(string $slugKategori): Article
    {
        return Article::whereHas('categories', function ($q) use ($slugKategori) {
            $q->where('slug', $slugKategori);
        })->firstOrFail();
    }

    public function test_wadah_daftar_artikel_dan_siaran_pers_tersedia_di_url_root(): void
    {
        $this->get('/artikel')
            ->assertStatus(200)
            ->assertSee('Category')
            ->assertSee('Artikel')
            ->assertSee('MEMBACA ULANG STRATEGI P4GN');

        $this->get('/siaran-pers')
            ->assertStatus(200)
            ->assertSee('Siaran Pers')
            ->assertSee('PEMUSNAHAN BARANG BUKTI NARKOTA');
    }

    public function test_daftar_artikel_dan_siaran_pers_terpisah_isinya(): void
    {
        $this->get('/artikel')->assertDontSee('PEMUSNAHAN BARANG BUKTI NARKOTA');
        $this->get('/siaran-pers')->assertDontSee('MEMBACA ULANG STRATEGI P4GN');
    }

    public function test_detail_publikasi_memakai_struktur_berita_sama(): void
    {
        $artikel = $this->beritaKategori('berita-artikel');

        $response = $this->get('/artikel/' . $artikel->slug);

        $response->assertStatus(200)
            ->assertSee($artikel->title)
            ->assertSee('Oleh')
            ->assertSee('Kirim Tanggapan')
            ->assertSee('Terkini')
            ->assertSee('Populer')
            ->assertDontSee('article-gallery', false)
            ->assertDontSee('article-video-frame', false);
    }

    public function test_detail_siaran_pers_ditolak_saat_dibuka_lewat_kategori_artikel(): void
    {
        $siaranPers = $this->beritaKategori('berita-siaran-pers');

        $this->get('/artikel/' . $siaranPers->slug)->assertStatus(404);
    }

    public function test_tautan_detail_publikasi_menuju_url_root(): void
    {
        $artikel = $this->beritaKategori('berita-artikel');

        $daftar = $this->get('/artikel')->getContent();

        $this->assertStringContainsString('/artikel/' . $artikel->slug, $daftar);
        $this->assertStringNotContainsString('/berita/satker/artikel', $daftar);
    }

    public function test_jalur_lama_publikasi_dialihkan_ke_url_root(): void
    {
        $artikel = $this->beritaKategori('berita-artikel');

        $this->get('/berita/satker/artikel')
            ->assertRedirect('/artikel');

        $this->get('/berita/satker/siaran-pers')
            ->assertRedirect('/siaran-pers');

        $this->get('/berita/satker/artikel/' . $artikel->slug)
            ->assertRedirect('/artikel/' . $artikel->slug);
    }

    public function test_tanggapan_publikasi_dikirim_lewat_url_root(): void
    {
        $artikel = $this->beritaKategori('berita-artikel');
        $user = $this->buatUserPublik();

        $response = $this->actingAs($user)->post('/artikel/' . $artikel->slug . '/tanggapan', [
            'body' => 'Tanggapan pada artikel lewat URL publikasi.',
        ]);

        $response->assertRedirect(url('/artikel/' . $artikel->slug));
        $this->assertDatabaseHas('comments', [
            'article_id' => $artikel->id,
            'user_id' => $user->id,
            'body' => 'Tanggapan pada artikel lewat URL publikasi.',
        ]);
    }

    public function test_tautan_menu_dan_footer_menuju_url_root(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('href="' . route('berita.satker.artikel') . '"', false)
            ->assertSee('href="' . route('berita.satker.siaran-pers') . '"', false)
            ->assertDontSee('/berita/satker/artikel', false)
            ->assertDontSee('/berita/satker/siaran-pers', false);

        $this->assertSame(url('/artikel'), route('berita.satker.artikel'));
        $this->assertSame(url('/siaran-pers'), route('berita.satker.siaran-pers'));
    }

    public function test_kategori_artikel_dan_siaran_pers_terdaftar_di_registry_kategori(): void
    {
        foreach (['berita-artikel' => 'Artikel', 'berita-siaran-pers' => 'Siaran Pers'] as $slug => $nama) {
            $kategori = Category::where('slug', $slug)->first();

            $this->assertNotNull($kategori, "Kategori {$slug} belum dibuat.");
            $this->assertSame($nama, $kategori->name);
        }
    }

    protected function buatUserPublik(): User
    {
        $role = Role::firstOrCreate(['name' => 'user']);

        return User::create([
            'role_id' => $role->id,
            'name' => 'Masyarakat Pemerhati',
            'email' => 'masyarakat@example.test',
            'password' => 'rahasia123',
        ]);
    }
}
