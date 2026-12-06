<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\HomepageKegiatan;
use App\Models\HomepageSlider;
use App\Models\MediaLibrary;
use App\Models\User;
use App\Support\MediaPath;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageStrukturTest extends TestCase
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

    public function test_seed_article_menyiapkan_berkas_contoh_di_disk(): void
    {
        Storage::disk('public')->assertExists('unggulan/bawaan/Berita-1.jpeg');
        Storage::disk('public')->assertExists('kegiatan/bawaan/rapat.jpeg');
    }

    public function test_unggahan_galeri_author_mendarat_di_folder_galeri(): void
    {
        $tahun = now()->format('Y');

        $response = $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', [
                'files' => [UploadedFile::fake()->create('dokumentasi.jpg', 40, 'image/jpeg')],
                'jenis' => MediaPath::GALERI,
            ]);

        $response->assertOk();

        $path = $response->json('data.0.file_path');
        $this->assertMatchesRegularExpression("#^storage/galeri/{$tahun}/galeri-\d{10}-[A-Za-z0-9]{6}\.jpg$#", $path);
        Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
    }

    public function test_unggahan_tanpa_jenis_mendarat_di_folder_unggulan(): void
    {
        $tahun = now()->format('Y');

        $response = $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', [
                'files' => [UploadedFile::fake()->create('sambi.jpg', 40, 'image/jpeg')],
            ]);

        $response->assertOk();

        $this->assertStringStartsWith("storage/unggulan/{$tahun}/unggulan-", $response->json('data.0.file_path'));
    }

    public function test_unggahan_gambar_sisipan_mendarat_di_folder_sisipan(): void
    {
        $tahun = now()->format('Y');

        $response = $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', [
                'files' => [UploadedFile::fake()->create('ilustrasi.jpg', 40, 'image/jpeg')],
                'jenis' => MediaPath::SISIPAN,
            ]);

        $response->assertOk();

        $path = $response->json('data.0.file_path');
        $this->assertMatchesRegularExpression("#^storage/sisipan/{$tahun}/sisipan-\d{10}-[A-Za-z0-9]{6}\.jpg$#", $path);
        Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
    }

    public function test_rak_sisipan_terpisah_dari_rak_gambar_andalan(): void
    {
        $author = $this->akun('author@bnnk.go.id');

        $pathAndalan = $this->actingAs($author)->post('/author/media/upload', [
            'files' => [UploadedFile::fake()->create('unggulan-baru.jpg', 40, 'image/jpeg')],
        ])->json('data.0.file_path');

        $pathSisipan = $this->actingAs($author)->post('/author/media/upload', [
            'files' => [UploadedFile::fake()->create('sisipan-baru.jpg', 40, 'image/jpeg')],
            'jenis' => MediaPath::SISIPAN,
        ])->json('data.0.file_path');

        $andalan = $this->actingAs($author)->getJson('/author/media?category=berita')->json('data');
        $sisipan = $this->actingAs($author)->getJson('/author/media?category=berita&rak=sisipan')->json('data');

        $this->assertSame([$pathAndalan], collect($andalan)->pluck('file_path')->all());
        $this->assertSame([$pathSisipan], collect($sisipan)->pluck('file_path')->all());
    }

    public function test_gambar_yang_disisipkan_di_isi_berita_pindah_ke_rak_sisipan(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $berita = Article::firstOrFail();

        $pathLama = 'storage/unggulan/2025/unggulan-1750000000-abc123.jpg';
        $pathRelatif = 'storage/unggulan/2025/unggulan-1750000002-ghi789.jpg';
        MediaLibrary::create([
            'file_path' => $pathLama,
            'file_name' => 'unggulan-1750000000-abc123.jpg',
            'file_size' => '40 KB',
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);
        MediaLibrary::create([
            'file_path' => $pathRelatif,
            'file_name' => 'unggulan-1750000002-ghi789.jpg',
            'file_size' => '40 KB',
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);

        // TinyMCE menyimpan URL absolut dan relatif, keduanya harus terbaca.
        $berita->update(['content' => '<p><img src="' . asset($pathLama) . '" alt="sisipan" />'
            . '<img src="../../' . $pathRelatif . '" alt="sisipan" /></p>']);

        $rakAndalan = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita')->json('data'))->pluck('file_path');
        $this->assertNotContains($pathLama, $rakAndalan);
        $this->assertNotContains($pathRelatif, $rakAndalan);

        $sisipan = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita&rak=sisipan')->json('data'));

        $item = $sisipan->firstWhere('file_path', $pathLama);
        $this->assertNotNull($item);
        $this->assertSame('Disisipkan Diberita ' . $berita->id, $item['used_in_article']);

        $itemRelatif = $sisipan->firstWhere('file_path', $pathRelatif);
        $this->assertNotNull($itemRelatif);
        $this->assertSame('Disisipkan Diberita ' . $berita->id, $itemRelatif['used_in_article']);
    }

    public function test_gambar_andalan_tetap_di_raknya_walau_disisipkan_di_berita_lain(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $pemilik = Article::firstOrFail();
        $penyisip = Article::where('id', '!=', $pemilik->id)->firstOrFail();

        $pathAndalan = 'storage/unggulan/2025/unggulan-1750000001-def456.jpg';
        MediaLibrary::create([
            'file_path' => $pathAndalan,
            'file_name' => 'unggulan-1750000001-def456.jpg',
            'file_size' => '40 KB',
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);

        $pemilik->update(['featured_image' => $pathAndalan]);
        $penyisip->update(['content' => '<p><img src="' . asset($pathAndalan) . '" /></p>']);

        $rakAndalan = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita')->json('data'))->pluck('file_path');
        $this->assertContains($pathAndalan, $rakAndalan);

        $rakSisipan = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita&rak=sisipan')->json('data'))->pluck('file_path');
        $this->assertNotContains($pathAndalan, $rakSisipan);
    }

    public function test_semua_gambar_galeri_berita_foto_berlabel_sedang_digunakan_berita_foto(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $foto = Article::firstOrFail();
        $beritaLain = Article::where('id', '!=', $foto->id)->firstOrFail();

        $pathGaleri = [
            'storage/galeri/2025/galeri-1750000003-jkl012.jpg',
            'storage/galeri/2025/galeri-1750000004-mno345.jpg',
        ];
        $pathAndalanBerita = 'storage/unggulan/2025/unggulan-1750000005-pqr678.jpg';

        foreach (array_merge($pathGaleri, [$pathAndalanBerita]) as $path) {
            MediaLibrary::create([
                'file_path' => $path,
                'file_name' => basename($path),
                'file_size' => '40 KB',
                'file_type' => 'image/jpeg',
                'category' => 'berita',
            ]);
        }

        $foto->update(['jenis' => 'foto']);
        $beritaLain->update(['jenis' => 'berita', 'featured_image' => $pathAndalanBerita]);

        foreach ($pathGaleri as $index => $path) {
            ArticleImage::create([
                'article_id' => $foto->id,
                'file_path' => $path,
                'file_name' => basename($path),
                'alt_text' => 'Dokumentasi kegiatan',
                'sort_order' => $index,
            ]);
        }

        $rakAndalan = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita')->json('data'));

        foreach ($pathGaleri as $path) {
            $this->assertContains($path, $rakAndalan->pluck('file_path'));
            $this->assertSame(
                'Sedang Digunakan Berita Foto ' . $foto->id,
                $rakAndalan->firstWhere('file_path', $path)['used_in_article']
            );
        }

        // Jenis lain tidak ikut diberi kata "Foto".
        $this->assertSame(
            'Sedang Digunakan Berita ' . $beritaLain->id,
            $rakAndalan->firstWhere('file_path', $pathAndalanBerita)['used_in_article']
        );

        // Gambar galeri bukan sisipan, jadi tidak boleh muncul di rak sisipan.
        $rakSisipan = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita&rak=sisipan')->json('data'))->pluck('file_path');
        $this->assertEmpty(array_intersect($pathGaleri, $rakSisipan->all()));
    }

    public function test_andalan_berita_foto_berlabel_sama_dengan_galerinya(): void
    {
        $author = $this->akun('author@bnnk.go.id');
        $foto = Article::firstOrFail();

        $pathAndalan = 'storage/galeri/2025/galeri-1750000006-stu901.jpg';
        MediaLibrary::create([
            'file_path' => $pathAndalan,
            'file_name' => basename($pathAndalan),
            'file_size' => '40 KB',
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);

        $foto->update(['jenis' => 'foto', 'featured_image' => $pathAndalan]);

        $rak = collect($this->actingAs($author)->getJson('/author/media?category=berita')->json('data'));

        $this->assertSame(
            'Sedang Digunakan Berita Foto ' . $foto->id,
            $rak->firstWhere('file_path', $pathAndalan)['used_in_article']
        );
    }

    public function test_hapus_baris_pustaka_media_menghilangkan_gambarnya_dari_daftar(): void
    {
        $author = $this->akun('author@bnnk.go.id');

        $unggah = $this->actingAs($author)->post('/author/media/upload', [
            'files' => [UploadedFile::fake()->create('dibuang.jpg', 40, 'image/jpeg')],
        ])->json('data.0');

        $this->actingAs($author)
            ->deleteJson("/author/media/{$unggah['id']}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNull(MediaLibrary::find($unggah['id']));

        $daftar = collect($this->actingAs($author)
            ->getJson('/author/media?category=berita')->json('data'))->pluck('file_path');
        $this->assertNotContains($unggah['file_path'], $daftar);

        // Berkasnya tetap ada di disk: berita yang sudah memakai gambar itu tidak pecah.
        Storage::disk('public')->assertExists(substr($unggah['file_path'], strlen('storage/')));
    }

    public function test_author_tidak_bisa_menghapus_baris_pustaka_bagian_lain(): void
    {
        $slider = MediaLibrary::create([
            'file_path' => 'storage/slider/2025/slider-1750000003-jkl012.png',
            'file_name' => 'slider-1750000003-jkl012.png',
            'file_size' => '40 KB',
            'file_type' => 'image/png',
            'category' => 'slider',
        ]);

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->deleteJson("/author/media/{$slider->id}")
            ->assertNotFound();

        $this->assertNotNull(MediaLibrary::find($slider->id));
    }

    public function test_editor_menghapus_baris_pustaka_miliknya_sendiri(): void
    {
        $editor = $this->akun('editor@bnnk.go.id');

        $unggah = $this->actingAs($editor)->post('/editor/beranda/media/upload', [
            'files' => [UploadedFile::fake()->create('banner-hapus.webp', 40, 'image/webp')],
        ])->json('data.0');

        $this->actingAs($editor)
            ->deleteJson("/editor/beranda/media/{$unggah['id']}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNull(MediaLibrary::find($unggah['id']));
        Storage::disk('public')->assertExists(substr($unggah['file_path'], strlen('storage/')));
    }

    public function test_unggahan_banyak_sekaligus_semua_masuk_pustaka(): void
    {
        $response = $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', [
                'files' => [
                    UploadedFile::fake()->create('foto-1.jpg', 40, 'image/jpeg'),
                    UploadedFile::fake()->create('foto-2.jpg', 40, 'image/jpeg'),
                    UploadedFile::fake()->create('foto-3.jpg', 40, 'image/jpeg'),
                ],
            ]);

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_unggahan_melebihi_sepuluh_berkas_ditolak(): void
    {
        $files = [];
        for ($i = 1; $i <= 11; $i++) {
            $files[] = UploadedFile::fake()->create("foto-{$i}.jpg", 8, 'image/jpeg');
        }

        $response = $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/media/upload', ['files' => $files]);

        $response->assertSessionHasErrors('files');
    }

    public function test_pustaka_media_editor_menyimpan_gambar_di_folder_slider(): void
    {
        $tahun = now()->format('Y');

        $response = $this->actingAs($this->akun('editor@bnnk.go.id'))
            ->post('/editor/beranda/media/upload', [
                'files' => [UploadedFile::fake()->create('banner.webp', 40, 'image/webp')],
            ]);

        $response->assertOk();

        $path = $response->json('data.0.file_path');
        $this->assertMatchesRegularExpression("#^storage/slider/{$tahun}/slider-\d{10}-[A-Za-z0-9]{6}\.webp$#", $path);
        $this->assertSame('banner.webp', $response->json('data.0.file_name'));
        Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
    }

    public function test_ganti_gambar_kegiatan_menggunakan_folder_kegiatan(): void
    {
        $kegiatan = HomepageKegiatan::create([
            'title' => 'JUMAT BERSINAR',
            'description' => 'Kegiatan bersih-bersih.',
            'image' => 'storage/kegiatan/bawaan/rapat.jpeg',
            'order' => 1,
        ]);

        $response = $this->actingAs($this->akun('editor@bnnk.go.id'))
            ->post('/editor/beranda/kegiatan/' . $kegiatan->id . '/image', [
                'image' => UploadedFile::fake()->create('kegiatan-baru.png', 40, 'image/png'),
            ]);

        $response->assertOk();

        $this->assertMatchesRegularExpression(
            '#^storage/kegiatan/' . now()->format('Y') . '/kegiatan-\d{10}-[A-Za-z0-9]{6}\.png$#',
            $kegiatan->fresh()->image
        );
    }

    public function test_gambar_slider_lama_hasil_unggah_dibuang_dari_penyimpanan(): void
    {
        $lama = 'slider/' . now()->format('Y') . '/slider-1730000000-abcdef.jpg';
        Storage::disk('public')->put($lama, 'lama');

        $slider = HomepageSlider::create([
            'order' => 1,
            'image' => 'storage/' . $lama,
            'title' => 'Slider lama',
        ]);

        $this->actingAs($this->akun('editor@bnnk.go.id'))
            ->post('/editor/beranda/slider/' . $slider->id . '/image', [
                'image' => UploadedFile::fake()->create('baru.jpg', 40, 'image/jpeg'),
            ])
            ->assertOk();

        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists(substr($slider->fresh()->image, strlen('storage/')));
    }

    public function test_aset_statis_foto_profil_dan_contoh_tidak_pernah_dihapus(): void
    {
        Storage::disk('public')->put('images/bnn-featured-thumbnail.jpg', 'logo');
        Storage::disk('public')->put('avatars/1.jpg', 'profil');
        Storage::disk('public')->put('kegiatan/bawaan/rapat.jpeg', 'contoh');
        Storage::disk('public')->put('unggulan/default/bnn-featured-1600x900-900x604.jpg', 'bawaan');

        MediaPath::hapus('images/bnn-featured-thumbnail.jpg');
        MediaPath::hapus('storage/avatars/1.jpg');
        MediaPath::hapus('storage/kegiatan/bawaan/rapat.jpeg');
        MediaPath::hapus(MediaPath::DEFAULT_UNGGULAN);
        MediaPath::hapus('https://luar.example/gambar.jpg');

        Storage::disk('public')->assertExists('images/bnn-featured-thumbnail.jpg');
        Storage::disk('public')->assertExists('avatars/1.jpg');
        Storage::disk('public')->assertExists('kegiatan/bawaan/rapat.jpeg');
        Storage::disk('public')->assertExists('unggulan/default/bnn-featured-1600x900-900x604.jpg');
    }

    public function test_galeri_berita_menerima_path_hasil_unggah(): void
    {
        $berita = $this->akun('author@bnnk.go.id');

        $kategoriFoto = \App\Models\Category::where('slug', 'berita-foto')->firstOrFail();
        $unggahan = 'storage/galeri/' . now()->format('Y') . '/galeri-1730000000-abcdef.jpg';

        $this->actingAs($berita)->post('/author/articles', [
            'title' => 'DOKUMENTASI PENYULUHAN DI SMA',
            'content' => '<p>Rangkaian foto.</p>',
            'category_ids' => [$kategoriFoto->id],
            'action' => 'publish',
            'gallery_images' => [$unggahan, '/storage/galeri/' . now()->format('Y') . '/galeri-1730000000-abcdef.jpg', 'storage/kegiatan/bawaan/rapat.jpeg'],
        ])->assertRedirect(route('author.dashboard'));

        $artikel = \App\Models\Article::where('title', 'DOKUMENTASI PENYULUHAN DI SMA')->firstOrFail();

        $this->assertSame([$unggahan, 'storage/kegiatan/bawaan/rapat.jpeg'], $artikel->images->pluck('file_path')->all());
    }

    public function test_baris_pustaka_media_lama_tetap_termasuk_di_daftar(): void
    {
        MediaLibrary::create([
            'file_path' => 'storage/unggulan/bawaan/Berita-1.jpeg',
            'file_name' => 'Berita-1.jpeg',
            'file_size' => '1 MB',
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->get('/author/media')
            ->assertOk();
    }
}
