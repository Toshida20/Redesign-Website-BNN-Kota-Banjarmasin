<?php

namespace Tests\Feature;

use App\Models\MediaLibrary;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorLhkpnMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, AdminSeeder::class]);
        Storage::fake('public');
    }

    protected function authorUser(): User
    {
        return User::where('email', 'author@bnnk.go.id')->firstOrFail();
    }

    public function test_author_bisa_mengakses_daftar_media_khusus_lhkpn(): void
    {
        $author = $this->authorUser();

        MediaLibrary::create([
            'user_id' => $author->id,
            'file_name' => 'Dokumen LHKPN 2026',
            'file_path' => 'storage/lhkpn/2026/lhkpn-sample.pdf',
            'file_size' => 102400,
            'file_type' => 'application/pdf',
            'category' => 'lhkpn',
        ]);

        MediaLibrary::create([
            'user_id' => $author->id,
            'file_name' => 'Berita Sisipan',
            'file_path' => 'storage/sisipan/2026/berita-sample.jpg',
            'file_size' => 50000,
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);

        $response = $this->actingAs($author)
            ->getJson(route('author.lhkpn.media.list'));

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonFragment(['file_name' => 'Dokumen LHKPN 2026'])
            ->assertJsonMissing(['file_name' => 'Berita Sisipan']);
    }

    public function test_author_bisa_mengunggah_berkas_pdf_docx_dan_gambar_ke_penyimpanan_lhkpn(): void
    {
        $author = $this->authorUser();

        $pdf = UploadedFile::fake()->create('laporan-harta-2026.pdf', 500, 'application/pdf');
        $docx = UploadedFile::fake()->create('analisis-kekayaan.docx', 300, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $gambar = UploadedFile::fake()->create('infografis-lhkpn.png', 200, 'image/png');

        $response = $this->actingAs($author)
            ->postJson(route('author.lhkpn.media.upload'), [
                'files' => [$pdf, $docx, $gambar],
                'alt_text' => 'Berkas Khusus LHKPN',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $uploaded = MediaLibrary::where('category', 'lhkpn')->get();
        $this->assertCount(3, $uploaded);

        foreach ($uploaded as $item) {
            $this->assertEquals('lhkpn', $item->category);
            $this->assertStringStartsWith('storage/lhkpn/', $item->file_path);
        }
    }

    public function test_author_bisa_menyaring_berkas_berdasarkan_tipe_di_pustaka_lhkpn(): void
    {
        $author = $this->authorUser();

        MediaLibrary::create([
            'user_id' => $author->id,
            'file_name' => 'Tabel PDF',
            'file_path' => 'storage/lhkpn/2026/tabel.pdf',
            'file_size' => 20000,
            'file_type' => 'application/pdf',
            'category' => 'lhkpn',
        ]);

        MediaLibrary::create([
            'user_id' => $author->id,
            'file_name' => 'Banner Poster JPG',
            'file_path' => 'storage/lhkpn/2026/banner.jpg',
            'file_size' => 30000,
            'file_type' => 'image/jpeg',
            'category' => 'lhkpn',
        ]);

        $resPdf = $this->actingAs($author)->getJson(route('author.lhkpn.media.list', ['tipe' => 'pdf']));
        $resPdf->assertOk()
            ->assertJsonFragment(['file_name' => 'Tabel PDF'])
            ->assertJsonMissing(['file_name' => 'Banner Poster JPG']);

        $resGambar = $this->actingAs($author)->getJson(route('author.lhkpn.media.list', ['tipe' => 'gambar']));
        $resGambar->assertOk()
            ->assertJsonFragment(['file_name' => 'Banner Poster JPG'])
            ->assertJsonMissing(['file_name' => 'Tabel PDF']);
    }

    public function test_author_bisa_menghapus_berkas_media_lhkpn(): void
    {
        $author = $this->authorUser();

        $media = MediaLibrary::create([
            'user_id' => $author->id,
            'file_name' => 'Hapus Saya',
            'file_path' => 'storage/lhkpn/2026/hapus-me.pdf',
            'file_size' => 12000,
            'file_type' => 'application/pdf',
            'category' => 'lhkpn',
        ]);

        $response = $this->actingAs($author)
            ->deleteJson(route('author.lhkpn.media.delete', $media->id));

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('media_libraries', ['id' => $media->id]);
    }

    public function test_author_dapat_membuka_form_tambah_lhkpn_dengan_tombol_tambahkan_file_dan_editor(): void
    {
        $author = $this->authorUser();

        $response = $this->actingAs($author)->get(route('author.lhkpn.create'));

        $response->assertOk()
            ->assertSee('Tambahkan File')
            ->assertSee('fa-file-lines')
            ->assertSee('perbaruiStatusPerataan')
            ->assertSee('mcedirectionrtl')
            ->assertSee('mcedirectionltr')
            ->assertSee('targetTableCell')
            ->assertSee('mediaTargetCellBadge')
            ->assertSee('deteksiCellAktif');
    }
}
