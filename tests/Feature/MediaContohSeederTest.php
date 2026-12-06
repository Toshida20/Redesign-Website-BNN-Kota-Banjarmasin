<?php

namespace Tests\Feature;

use Database\Seeders\MediaContohSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaContohSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_fixture_repo_tersalin_ke_folder_contoh_disk_public(): void
    {
        Storage::disk('public')->assertMissing('unggulan/bawaan/Berita-1.jpeg');

        $this->seed(MediaContohSeeder::class);

        Storage::disk('public')->assertExists('unggulan/bawaan/Berita-1.jpeg');
        Storage::disk('public')->assertExists('unggulan/bawaan/artikel-1.jpg');
        Storage::disk('public')->assertExists('slider/bawaan/content-1-slideshow.avif');
        Storage::disk('public')->assertExists('kegiatan/bawaan/rapat.jpeg');
    }

    public function test_gambar_bawaan_unggulan_tersalin_ke_folder_default(): void
    {
        $path = 'unggulan/default/bnn-featured-1600x900-900x604.jpg';

        // Bersihkan sisa run sebelumnya supaya perbandingan isi berkas selalu dari nol.
        Storage::disk('public')->delete($path);

        $this->seed(MediaContohSeeder::class);

        $this->assertTrue(
            Storage::disk('public')->exists($path),
            'Berkas cadangan di subfolder default/ tidak tersalin ke disk public.'
        );
        $this->assertGreaterThan(0, Storage::disk('public')->size($path));
    }

    public function test_salinan_sesuai_isi_fixture_di_repo(): void
    {
        $this->seed(MediaContohSeeder::class);

        $this->assertSame(
            file_get_contents(database_path('seeders/assets/unggulan/Berita-1.jpeg')),
            Storage::disk('public')->get('unggulan/bawaan/Berita-1.jpeg')
        );
    }

    public function test_seed_ulang_tidak_menimpa_berkas_yang_sudah_diubah_runtime(): void
    {
        Storage::disk('public')->put('unggulan/bawaan/Berita-1.jpeg', 'sudah-diubah-runtime');

        $this->seed(MediaContohSeeder::class);
        $this->seed(MediaContohSeeder::class);

        $this->assertSame('sudah-diubah-runtime', Storage::disk('public')->get('unggulan/bawaan/Berita-1.jpeg'));
    }
}
