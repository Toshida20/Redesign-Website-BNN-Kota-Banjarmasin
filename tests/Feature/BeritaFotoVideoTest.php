<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaFotoVideoTest extends TestCase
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

    public function test_wadah_daftar_foto_dan_video_tersedia(): void
    {
        $this->get('/satker/foto')
            ->assertStatus(200)
            ->assertSee('Category')
            ->assertSee('Foto')
            ->assertSee('DOKUMENTASI KEGIATAN SOSIALISASI BAHAYA NARKOBA');

        $this->get('/satker/video')
            ->assertStatus(200)
            ->assertSee('Video')
            ->assertSee('VIDEO KEGIATAN PENCEGAHAN DAN PEMBERDAYAAN MASYARAKAT');
    }

    public function test_daftar_foto_dan_video_terpisah_isinya(): void
    {
        $this->get('/satker/foto')
            ->assertDontSee('VIDEO KEGIATAN PENCEGAHAN');

        $this->get('/satker/video')
            ->assertDontSee('DOKUMENTASI KEGIATAN SOSIALISASI');
    }

    public function test_detail_foto_tampil_beserta_galeri_yang_bisa_discroll(): void
    {
        $artikel = $this->beritaKategori('berita-foto');

        $response = $this->get('/satker/foto/' . $artikel->slug);

        $response->assertStatus(200)
            ->assertSee($artikel->title)
            ->assertSee('class="article-gallery"', false)
            ->assertSee('article-gallery-track', false)
            ->assertDontSee('article-video-frame', false);

        $jumlahGaleri = substr_count($response->getContent(), 'class="article-gallery-img"');
        $this->assertGreaterThan(3, $jumlahGaleri, 'Galeri foto harus berisi beberapa gambar pendukung.');
    }

    public function test_detail_video_pakai_bingkai_video_dengan_poster_gambar_unggulan(): void
    {
        $artikel = $this->beritaKategori('berita-video');
        $poster = basename($artikel->featured_image ?: \App\Support\MediaPath::DEFAULT_UNGGULAN);

        $response = $this->get('/satker/video/' . $artikel->slug);

        $response->assertStatus(200)
            ->assertSee($artikel->title)
            ->assertSee('article-video-frame', false)
            ->assertSee('article-video-play', false)
            ->assertSee($poster, false)
            ->assertDontSee('article-gallery-track', false);
    }

    public function test_detail_berita_biasa_tanpa_galeri_dan_bingkai_video(): void
    {
        $artikel = $this->beritaKategori('berita-utama');

        $response = $this->get('/satker/utama/' . $artikel->slug);

        $response->assertStatus(200)
            ->assertDontSee('article-gallery', false)
            ->assertDontSee('article-video-frame', false);
    }

    public function test_detail_video_ditolak_saat_dibuka_lewat_kategori_foto(): void
    {
        $artikel = $this->beritaKategori('berita-video');

        $this->get('/satker/foto/' . $artikel->slug)->assertStatus(404);
    }

    public function test_wadah_foto_menampilkan_form_tanggapan_seperti_berita(): void
    {
        $artikel = $this->beritaKategori('berita-foto');

        $this->get('/satker/foto/' . $artikel->slug)
            ->assertSee('Kirim Tanggapan')
            ->assertSee('Masuk Untuk Mengirim Tanggapan');
    }

    public function test_kategori_foto_dan_video_terdaftar_di_registry_kategori(): void
    {
        foreach (['berita-foto' => 'Foto', 'berita-video' => 'Video'] as $slug => $nama) {
            $kategori = Category::where('slug', $slug)->first();

            $this->assertNotNull($kategori, "Kategori {$slug} belum dibuat.");
            $this->assertSame($nama, $kategori->name);
        }
    }

    public function test_tautan_menu_dan_halaman_menggunakan_jalur_satker(): void
    {
        $beranda = $this->get('/')->getContent();

        $this->assertStringContainsString('href="' . url('/satker/foto') . '"', $beranda);
        $this->assertStringContainsString('href="' . url('/satker/video') . '"', $beranda);
        $this->assertStringNotContainsString('/berita/satker/foto', $beranda);
        $this->assertStringNotContainsString('/berita/satker/video', $beranda);

        $artikel = $this->beritaKategori('berita-video');

        $this->get('/satker/video')
            ->assertSee('href="' . url('/satker/video/' . $artikel->slug) . '"', false);
    }

    public function test_jalur_lama_foto_dan_video_dialihkan(): void
    {
        $artikel = $this->beritaKategori('berita-foto');

        $this->get('/berita/satker/foto')->assertRedirect('/satker/foto');
        $this->get('/berita/satker/video')->assertRedirect('/satker/video');
        $this->get('/berita/satker/foto/' . $artikel->slug)
            ->assertRedirect('/satker/foto/' . $artikel->slug);
    }

    public function test_streaming_video_mendukung_http_range_untuk_seek_progress_bar(): void
    {
        $relPath = 'storage/video/test-stream-' . uniqid() . '.mp4';
        $fullPath = storage_path('app/public/' . substr($relPath, strlen('storage/')));
        @mkdir(dirname($fullPath), 0777, true);
        file_put_contents($fullPath, str_repeat('0123456789ABCDEF', 8));

        try {
            $resFull = $this->get('/media/video/' . $relPath);
            $resFull->assertStatus(200)
                ->assertHeader('Accept-Ranges', 'bytes')
                ->assertHeader('Content-Length', '128');

            $resRange = $this->withHeaders(['Range' => 'bytes=0-15'])->get('/media/video/' . $relPath);
            $resRange->assertStatus(206)
                ->assertHeader('Accept-Ranges', 'bytes')
                ->assertHeader('Content-Range', 'bytes 0-15/128')
                ->assertHeader('Content-Length', '16');

            $this->get('/media/video/../../.env')->assertStatus(404);
        } finally {
            @unlink($fullPath);
        }
    }
}
