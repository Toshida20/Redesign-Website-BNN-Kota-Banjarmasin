<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\MediaLibrary;
use App\Models\User;
use App\Support\MediaPath;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Jenis postingan Video: video andalan disimpan di rak khusus, terpisah dari
 * gambar, sejak unggahan Pustaka Media sampai tampilan halaman berita.
 */
class AuthorVideoAndalanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    private function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function video(string $nama = 'kegiatan.mp4'): UploadedFile
    {
        return UploadedFile::fake()->create($nama, 400, 'video/mp4');
    }

    private function gambar(string $nama = 'dokumentasi.jpg'): UploadedFile
    {
        return UploadedFile::fake()->create($nama, 40, 'image/jpeg');
    }

    private function beritaVideo(): Article
    {
        return Article::whereHas('categories', function ($q) {
            $q->where('slug', 'berita-video');
        })->firstOrFail();
    }

    public function test_unggah_video_mendarat_di_folder_video(): void
    {
        $tahun = now()->format('Y');

        $response = $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', [
                'files' => [$this->video()],
                'jenis' => MediaPath::VIDEO,
            ]);

        $response->assertOk();

        $path = $response->json('data.0.file_path');
        $this->assertMatchesRegularExpression("#^storage/video/{$tahun}/video-\d{10}-[A-Za-z0-9]{6}\.mp4$#", $path);
        Storage::disk('public')->assertExists(substr($path, strlen('storage/')));

        $pustaka = MediaLibrary::where('file_path', $path)->firstOrFail();
        $this->assertSame('video/mp4', $pustaka->file_type);
    }

    public function test_rak_video_menolak_berkas_gambar(): void
    {
        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', [
                'files' => [$this->gambar()],
                'jenis' => MediaPath::VIDEO,
            ])
            ->assertSessionHasErrors('files.0');

        $this->assertSame(0, MediaLibrary::where('file_type', 'like', 'video/%')->count());
    }

    public function test_pustaka_media_memisah_rak_video_dari_rak_gambar(): void
    {
        $author = $this->akun('author@bnnk.go.id');

        $pathGambar = $this->actingAs($author)->post('/author/media/upload', [
            'files' => [$this->gambar()],
        ])->json('data.0.file_path');

        $pathVideo = $this->actingAs($author)->post('/author/media/upload', [
            'files' => [$this->video()],
            'jenis' => MediaPath::VIDEO,
        ])->json('data.0.file_path');

        $gambar = $this->actingAs($author)->getJson('/author/media?category=berita')->json('data');
        $video = $this->actingAs($author)->getJson('/author/media?category=berita&tipe=video')->json('data');

        $this->assertSame([$pathGambar], collect($gambar)->pluck('file_path')->all());
        $this->assertSame([$pathVideo], collect($video)->pluck('file_path')->all());
    }

    public function test_tambah_postingan_video_menyimpan_video_andalan(): void
    {
        $path = 'storage/video/' . now()->format('Y') . '/video-1793800000-abcdef.mp4';

        $this->actingAs($this->akun('author@bnnk.go.id'))->post('/author/articles', [
            'title' => 'VIDEO KEGIATAN PENCEGAHAN DI KELURAHAN SE-KOTA BANJARMASIN',
            'content' => '<p>Cuplikan kegiatan pencegahan.</p>',
            'jenis' => 'video',
            'featured_video' => $path,
            'action' => 'publish',
        ])->assertSessionHasNoErrors();

        $berita = Article::where('title', 'VIDEO KEGIATAN PENCEGAHAN DI KELURAHAN SE-KOTA BANJARMASIN')->firstOrFail();

        $this->assertSame('video', $berita->jenis);
        $this->assertSame($path, $berita->featured_video);
        // Poster berita tetap punya gambar, walau author tidak memilih satu pun.
        $this->assertSame(MediaPath::DEFAULT_UNGGULAN, $berita->featured_image);
    }

    public function test_sunting_video_andalan_bisa_diganti_dihapus(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $berita = $this->beritaVideo();
        $pathBaru = 'storage/video/' . now()->format('Y') . '/video-1793800001-ghijkl.mp4';

        $payload = [
            'title' => $berita->title,
            'slug' => $berita->slug,
            'status' => 'published',
            'jenis' => 'video',
        ];

        $this->actingAs($author)->put("/author/articles/{$berita->id}", $payload + ['featured_video' => $pathBaru]);
        $this->assertSame($pathBaru, $berita->fresh()->featured_video);

        $this->actingAs($author)->put("/author/articles/{$berita->id}", $payload + ['featured_video' => '']);
        $this->assertNull($berita->fresh()->featured_video);
    }

    public function test_daftar_postingan_memakai_bingkai_pertama_video_sebagai_thumbnail(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $berita = $this->beritaVideo();
        $path = 'storage/video/' . now()->format('Y') . '/video-1793800003-stuvwx.mp4';

        $this->actingAs($author)->put("/author/articles/{$berita->id}", [
            'title' => $berita->title,
            'slug' => $berita->slug,
            'status' => 'published',
            'jenis' => 'video',
            'featured_video' => $path,
        ]);

        $daftar = $this->actingAs($author)
            ->get('/author/dashboard?search=' . urlencode($berita->title))
            ->assertOk();

        $daftar->assertSee('video-1793800003-stuvwx.mp4#t=0.1', false);
        $daftar->assertSee('author-thumb-video', false);
    }

    public function test_detail_video_menampilkan_pemutar_video_dan_poster_gambar_unggulan(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $berita = $this->beritaVideo();
        $path = 'storage/video/' . now()->format('Y') . '/video-1793800002-mnopqr.mp4';

        $this->actingAs($author)->put("/author/articles/{$berita->id}", [
            'title' => $berita->title,
            'slug' => $berita->slug,
            'status' => 'published',
            'jenis' => 'video',
            'featured_video' => $path,
        ]);

        $tayang = $this->get('/satker/video/' . $berita->slug)->assertOk();
        $tayang->assertSee('video-1793800002-mnopqr.mp4', false);

        // Tanpa video, halaman berita kembali menampilkan poster, bukan pemutar video.
        $this->actingAs($author)->put("/author/articles/{$berita->id}", [
            'title' => $berita->title,
            'slug' => $berita->slug,
            'status' => 'published',
            'jenis' => 'video',
            'featured_video' => '',
        ]);

        $poster = $this->get('/satker/video/' . $berita->slug)->assertOk();
        $poster->assertDontSee('video-1793800002-mnopqr.mp4', false);
        $poster->assertSee('article-video-play', false);
    }
}
