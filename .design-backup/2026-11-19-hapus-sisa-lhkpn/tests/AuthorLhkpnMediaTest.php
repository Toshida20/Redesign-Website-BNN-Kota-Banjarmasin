<?php

namespace Tests\Feature;

use App\Models\MediaLibrary;
use App\Models\User;
use App\Support\MediaPath;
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

    private function simpanKeRak(User $author, string $rak, string $nama, string $fileName, string $fileType, string $category = 'lhkpn'): MediaLibrary
    {
        return MediaLibrary::create([
            'user_id' => $author->id,
            'file_name' => $nama,
            'file_path' => 'storage/' . $rak . '/2026/' . $fileName,
            'file_size' => 20000,
            'file_type' => $fileType,
            'category' => $category,
        ]);
    }

    public function test_daftar_media_lhkpn_hanya_memuat_isi_rak_yang_diminta(): void
    {
        $author = $this->authorUser();

        $this->simpanKeRak($author, MediaPath::LHKPN_UNGGULAN, 'Gambar Andalan LHKPN', 'andalan.png', 'image/png');
        $this->simpanKeRak($author, MediaPath::LHKPN_POSTER, 'Poster LHKPN', 'poster.webp', 'image/webp');
        $this->simpanKeRak($author, MediaPath::LHKPN_BERKAS, 'Berkas LHKPN', 'tabel.pdf', 'application/pdf');
        $this->simpanKeRak($author, MediaPath::UNGGULAN, 'Gambar Berita', 'berita.jpg', 'image/jpeg', 'berita');

        $harapan = [
            'featured_image' => 'Gambar Andalan LHKPN',
            'poster' => 'Poster LHKPN',
            'editor' => 'Berkas LHKPN',
        ];

        foreach ($harapan as $rak => $muncul) {
            $response = $this->actingAs($author)->getJson(route('author.lhkpn.media.list', ['rak' => $rak]));

            $response->assertOk()->assertJson(['success' => true])->assertJsonFragment(['file_name' => $muncul]);

            foreach (array_diff($harapan, [$muncul]) as $hilang) {
                $response->assertJsonMissing(['file_name' => $hilang]);
            }

            $response->assertJsonMissing(['file_name' => 'Gambar Berita']);
        }

        // Modal yang dibuka tanpa konteks (tombol Ganti Gambar andalan) tetap ke rak unggulan.
        $this->actingAs($author)
            ->getJson(route('author.lhkpn.media.list'))
            ->assertOk()
            ->assertJsonFragment(['file_name' => 'Gambar Andalan LHKPN'])
            ->assertJsonMissing(['file_name' => 'Poster LHKPN'])
            ->assertJsonMissing(['file_name' => 'Berkas LHKPN']);
    }

    public function test_unggah_media_lhkpn_masuk_ke_rak_sesuai_konteks_modal(): void
    {
        $author = $this->authorUser();

        $perUsage = [
            'featured_image' => [UploadedFile::fake()->create('andalan-lhkpn.png', 100, 'image/png'), MediaPath::LHKPN_UNGGULAN],
            'poster' => [UploadedFile::fake()->create('poster-lhkpn.webp', 120, 'image/webp'), MediaPath::LHKPN_POSTER],
            'editor' => [UploadedFile::fake()->create('rekap-pengaduan.pdf', 500, 'application/pdf'), MediaPath::LHKPN_BERKAS],
        ];

        foreach ($perUsage as $usage => [$berkas, $rak]) {
            $this->actingAs($author)
                ->postJson(route('author.lhkpn.media.upload'), ['files' => [$berkas], 'usage' => $usage])
                ->assertOk()
                ->assertJson(['success' => true]);

            $media = MediaLibrary::where('category', 'lhkpn')->latest('id')->firstOrFail();

            $this->assertStringStartsWith('storage/' . $rak . '/', $media->file_path);
            Storage::disk('public')->assertExists(substr($media->file_path, strlen('storage/')));
        }

        $this->assertCount(3, MediaLibrary::where('category', 'lhkpn')->get());
    }

    public function test_gambar_ditolak_di_rak_berkas_dan_dokumen_ditolak_di_rak_poster(): void
    {
        $author = $this->authorUser();
        $sebelum = MediaLibrary::count();

        $this->actingAs($author)
            ->postJson(route('author.lhkpn.media.upload'), [
                'files' => [UploadedFile::fake()->create('infografis.png', 100, 'image/png')],
                'usage' => 'editor',
            ])
            ->assertStatus(422);

        $this->actingAs($author)
            ->postJson(route('author.lhkpn.media.upload'), [
                'files' => [UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf')],
                'usage' => 'poster',
            ])
            ->assertStatus(422);

        $this->assertSame($sebelum, MediaLibrary::count());
    }

    public function test_author_bisa_menyaring_berkas_berdasarkan_tipe_di_pustaka_lhkpn(): void
    {
        $author = $this->authorUser();

        $this->simpanKeRak($author, MediaPath::LHKPN_BERKAS, 'Tabel PDF', 'tabel.pdf', 'application/pdf');
        $this->simpanKeRak($author, MediaPath::LHKPN_BERKAS, 'Analisis Word', 'analisis.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $resPdf = $this->actingAs($author)
            ->getJson(route('author.lhkpn.media.list', ['rak' => 'editor', 'tipe' => 'pdf']));

        $resPdf->assertOk()
            ->assertJsonFragment(['file_name' => 'Tabel PDF'])
            ->assertJsonMissing(['file_name' => 'Analisis Word']);

        $resWord = $this->actingAs($author)
            ->getJson(route('author.lhkpn.media.list', ['rak' => 'editor', 'tipe' => 'docx']));

        $resWord->assertOk()
            ->assertJsonFragment(['file_name' => 'Analisis Word'])
            ->assertJsonMissing(['file_name' => 'Tabel PDF']);
    }

    public function test_author_bisa_menghapus_berkas_media_lhkpn(): void
    {
        $author = $this->authorUser();

        $media = $this->simpanKeRak($author, MediaPath::LHKPN_BERKAS, 'Hapus Saya', 'hapus-me.pdf', 'application/pdf');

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
            ->assertSee('deteksiCellAktif')
            ->assertSee("params.set('rak', mediaTargetContext)", false);
    }

    public function test_sidebar_pustaka_media_menawar_radio_atur_nama_dan_tetapkan(): void
    {
        $author = $this->authorUser();

        $html = $this->actingAs($author)->get(route('author.lhkpn.create'))->getContent();

        // Dua radio satu nama, "Atur Nama PDF" lebih dulu lalu "Tetapkan".
        $this->assertStringContainsString('name="pengaturanNamaLink" id="namaLinkKustom"', $html);
        $this->assertStringContainsString('name="pengaturanNamaLink" id="namaLinkAsli"', $html);
        $this->assertStringContainsString('Atur Nama PDF', $html);
        $this->assertStringContainsString('media-radio-row', $html);

        // Kolom nama hanya dibuka saat "Atur Nama PDF" dipilih.
        $this->assertStringContainsString('id="wrapperAltText"', $html);
        $this->assertStringContainsString('id="sectionNamaLink"', $html);
        $this->assertStringContainsString('function namaLinkTerkini', $html);
        $this->assertStringContainsString('function pangkasNamaTautan', $html);

        // Sel tabel: nama asli dipotong 13 karakter + "...", dan tautan selalu bawa ikon berkas.
        $this->assertStringContainsString("teks.length > 13 ? teks.slice(0, 13).trimEnd() + '...'", $html);
        $this->assertStringContainsString('fa-regular fa-file-pdf', $html);
        $this->assertStringNotContainsString('>Lihat</a>`', $html);

        // Pratinjau dokumen tidak lagi menumpuk style inline di Blade.
        $this->assertStringContainsString('class="media-doc-preview-card"', $html);
        $this->assertStringNotContainsString('id="mediaDocPreviewTitle" style=', $html);
    }
}
