<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleHistory;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use App\Support\MediaPath;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorBeritaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    protected function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    protected function userPublik(): User
    {
        $role = Role::firstOrCreate(['name' => 'user']);

        return User::create([
            'role_id' => $role->id,
            'name' => 'Masyarakat Pemerhati',
            'email' => 'masyarakat@example.test',
            'password' => 'rahasia123',
        ]);
    }

    public function test_author_dapat_membuka_form_tambah_berita(): void
    {
        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->get('/author/articles/create')
            ->assertStatus(200)
            ->assertSee('Tambahkan Postingan Berita')
            ->assertSee('Ambil warna layar')
            ->assertSee('Warna Garis Kustom');
    }

    public function test_author_dapat_menerbitkan_berita_baru(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();

        $response = $this->actingAs($this->akun('author@bnnk.go.id'))->post('/author/articles', [
            'title' => 'PENYULUHAN ANTI NARKOBA SAMBANGI SMA SE-KOTA BANJARMASIN',
            'content' => '<p>Paragraf pertama berisi uraian kegiatan penyuluhan.</p><p>Paragraf kedua berisi harapan tindak lanjut.</p>',
            'category_ids' => [$kategori->id],
            'action' => 'publish',
        ]);

        $response->assertRedirect(route('author.dashboard'));

        $berita = Article::where('title', 'PENYULUHAN ANTI NARKOBA SAMBANGI SMA SE-KOTA BANJARMASIN')->first();

        $this->assertNotNull($berita, 'Berita author tidak tersimpan.');
        $this->assertSame('published', $berita->status);
        $this->assertNotNull($berita->published_at);
        $this->assertSame(User::where('email', 'author@bnnk.go.id')->value('id'), $berita->user_id);

        $this->get('/satker/utama')->assertSee('PENYULUHAN ANTI NARKOBA SAMBANGI SMA SE-KOTA BANJARMASIN');
    }

    public function test_author_dapat_menyimpan_berita_sebagai_draft(): void
    {
        $kategori = Category::where('slug', 'berita-kegiatan')->first();

        $this->actingAs($this->akun('author@bnnk.go.id'))->post('/author/articles', [
            'title' => 'RANCANGAN LAPORAN KEGIATAN BULANAN',
            'content' => '<p>Draf yang belum siap tayang.</p>',
            'category_ids' => [$kategori->id],
            'action' => 'draft',
        ])->assertRedirect(route('author.dashboard'));

        $berita = Article::where('title', 'RANCANGAN LAPORAN KEGIATAN BULANAN')->first();

        $this->assertSame('draft', $berita->status);
        $this->assertNull($berita->published_at);

        $this->get('/satker/kegiatan')->assertDontSee('RANCANGAN LAPORAN KEGIATAN BULANAN');
    }

    public function test_admin_ditolak_dari_area_penulisan_berita(): void
    {
        $this->actingAs($this->akun('admin@bnnk.go.id'))
            ->get('/author/articles/create')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->akun('admin@bnnk.go.id'))
            ->post('/author/articles', ['title' => 'BERITA KARANGAN ADMIN', 'action' => 'publish'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseMissing('articles', ['title' => 'BERITA KARANGAN ADMIN']);
    }

    public function test_editor_ditolak_dari_area_penulisan_berita(): void
    {
        $this->actingAs($this->akun('editor@bnnk.go.id'))
            ->get('/author/articles/create')
            ->assertRedirect(route('editor.dashboard'));
    }

    public function test_user_publik_ditolak_dari_area_penulisan_berita(): void
    {
        $this->actingAs($this->userPublik())
            ->get('/author/articles/create')
            ->assertStatus(403);
    }

    public function test_tamu_diarahkan_ke_halaman_masuk_staff(): void
    {
        $this->get('/author/articles/create')->assertRedirect(route('masuk'));
        $this->get('/editor/dashboard')->assertRedirect(route('masuk'));
    }

    public function test_menerbitkan_berita_tanpa_isi_dan_tanpa_kategori_ditolak(): void
    {
        $this->actingAs($this->akun('author@bnnk.go.id'))->post('/author/articles', [
            'title' => 'BERITA HANTAM KOSONG',
            'content' => '',
            'action' => 'publish',
        ])->assertSessionHasErrors(['content', 'category_ids']);

        $this->assertDatabaseMissing('articles', ['title' => 'BERITA HANTAM KOSONG']);
    }

    public function test_menyimpan_draft_tetap_diperbolehkan_tanpa_isi_dan_kategori(): void
    {
        $this->actingAs($this->akun('author@bnnk.go.id'))->post('/author/articles', [
            'title' => 'CATATAN SEMENTARA RESENSI KEGIATAN',
            'content' => '',
            'action' => 'draft',
        ])->assertRedirect(route('author.dashboard'));

        $this->assertDatabaseHas('articles', [
            'title' => 'CATATAN SEMENTARA RESENSI KEGIATAN',
            'status' => 'draft',
        ]);
    }

    public function test_duplikasi_berita_menjadi_draf_tanpa_tanggal_terbit(): void
    {
        $sumber = Article::where('status', 'published')->whereHas('categories')->firstOrFail();
        $author = $this->akun('author@bnnk.go.id');

        $this->actingAs($author)->post("/author/articles/{$sumber->id}/duplicate")
            ->assertRedirect();

        $salinan = Article::where('slug', 'like', $sumber->slug . '-salinan-%')->first();

        $this->assertNotNull($salinan, 'Duplikasi berita tidak tersimpan.');
        $this->assertSame('draft', $salinan->status);
        $this->assertNull($salinan->published_at, 'Draf hasil duplikasi tidak boleh membawa tanggal terbit.');

        foreach (['utama', 'kegiatan', 'kasubbag-umum', 'dayamas', 'rehab', 'berantas'] as $satker) {
            $this->get('/' . \App\Http\Controllers\BeritaController::basePath($satker))->assertDontSee($salinan->title);
        }
    }

    public function test_halaman_sunting_memuat_judul_dan_isi_berita_terpilih(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->get("/author/articles/{$berita->id}/edit")
            ->assertStatus(200)
            ->assertSee('Sunting Postingan Berita')
            ->assertSee('Ambil warna layar')
            ->assertSee('Warna Garis Kustom')
            ->assertSee($berita->title)
            ->assertSee('name="_method" value="PUT"', false);
    }

    public function test_revisi_teks_lewat_halaman_sunting_mengubah_isi_dan_excerpt(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $isiBaru = '<p>Paragraf hasil revisi teks berita.</p>';

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->put("/author/articles/{$berita->id}", [
                'title' => $berita->title,
                'slug' => $berita->slug,
                'status' => 'published',
                'content' => $isiBaru,
            ])
            ->assertRedirect(route('author.dashboard'))
            ->assertSessionHas('success');

        $berita->refresh();
        $this->assertSame($isiBaru, $berita->content);
        $this->assertStringContainsString('Paragraf hasil revisi teks berita.', $berita->excerpt);
    }

    public function test_edit_cepat_tanpa_field_content_mempertahankan_isi_berita(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $isiSemula = $berita->content;

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->put("/author/articles/{$berita->id}", [
                'title' => 'JUDUL HASIL EDIT CEPAT',
                'slug' => $berita->slug,
                'status' => 'published',
            ])
            ->assertRedirect();

        $berita->refresh();
        $this->assertSame('JUDUL HASIL EDIT CEPAT', $berita->title);
        $this->assertSame($isiSemula, $berita->content, 'Edit cepat tidak boleh mengubah isi berita.');
    }

    public function test_berita_tanpa_gambar_unggulan_otomatis_memakai_gambar_bawaan(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();

        $this->actingAs($this->akun('author@bnnk.go.id'))->post('/author/articles', [
            'title' => 'KUMPUL BULAN TANPA GAMBAR PILIHAN',
            'content' => '<p>Berita yang pengunggahannya tidak memilih gambar unggulan.</p>',
            'category_ids' => [$kategori->id],
            'featured_image' => '',
            'action' => 'publish',
        ])->assertRedirect(route('author.dashboard'));

        $berita = Article::where('title', 'KUMPUL BULAN TANPA GAMBAR PILIHAN')->firstOrFail();

        $this->assertSame(MediaPath::DEFAULT_UNGGULAN, $berita->featured_image);

        $this->get(\App\Http\Controllers\BeritaController::detailUrl($berita))
            ->assertSee('unggulan/default', false);
    }

    public function test_mengosongkan_gambar_unggulan_kembali_ke_gambar_bawaan(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['featured_image' => 'storage/unggulan/2026/unggulan-1700000000-abcdef.jpg']);

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->put("/author/articles/{$berita->id}", [
                'title' => $berita->title,
                'slug' => $berita->slug,
                'status' => 'published',
                'featured_image' => '',
            ])->assertRedirect();

        $this->assertSame(MediaPath::DEFAULT_UNGGULAN, $berita->refresh()->featured_image);
    }

    public function test_melepas_gambar_unggulan_lewat_tabel_menyimpan_gambar_bawaan(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['featured_image' => 'storage/unggulan/2026/unggulan-1794121549-TnfdKj.webp']);

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->deleteJson("/author/articles/{$berita->id}/image")
            ->assertStatus(200);

        $this->assertSame(MediaPath::DEFAULT_UNGGULAN, $berita->refresh()->featured_image);
    }

    public function test_waktu_terbit_berawalan_nol_diterima_edit_cepat(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->put("/author/articles/{$berita->id}", [
                'title' => $berita->title,
                'slug' => $berita->slug,
                'status' => 'published',
                'bulan' => '11',
                'tanggal' => '07',
                'tahun' => '2026',
                'jam' => '01',
                'menit' => '05',
            ])->assertSessionHasNoErrors();

        $terbit = $berita->refresh()->published_at;

        $this->assertSame('07', $terbit->format('d'));
        $this->assertSame('01', $terbit->format('H'));
        $this->assertSame('05', $terbit->format('i'));
    }

    public function test_pratinjau_sunting_tidak_mengubah_artikel_tersimpan(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $sebelum = $berita->getAttributes();
        $jumlahBerita = Article::count();
        $jumlahRiwayat = ArticleHistory::count();

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->from(route('author.articles.edit', $berita))
            ->post(route('author.articles.preview'), [
                'title' => 'JUDUL REVISI BELUM DISIMPAN',
                'slug' => $berita->slug,
                'content' => '<p>Isi revisi sementara.</p>',
                'jenis' => 'berita',
                'category_ids' => $berita->categories->pluck('id')->all(),
                'featured_image' => MediaPath::DEFAULT_UNGGULAN,
            ])
            ->assertOk()
            ->assertSee('JUDUL REVISI BELUM DISIMPAN')
            ->assertSee('<p>Isi revisi sementara.</p>', false)
            ->assertSee('catatan-bar-link-kembali');

        $this->assertSame($sebelum, $berita->fresh()->getAttributes());
        $this->assertSame($jumlahBerita, Article::count());
        $this->assertSame($jumlahRiwayat, ArticleHistory::count());
    }

    public function test_gaya_tabel_utuh_di_pratinjau_draf_dan_terbit(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->firstOrFail();
        $baris = '<tr><td style="border: 1px solid #64748b; font-family: Arial; background-color: #123456; color: #ffffff;">Isi sel</td>'
            . '<td style="border: 1px solid #64748b;">&nbsp;</td>'
            . '<td style="border: none; font-size: 18pt;">Tanpa garis</td></tr>';
        $konten = '<table style="border-collapse: collapse; width: 100%;" border="1"><tbody>'
            . str_repeat($baris, 7) . '</tbody></table>';
        $data = [
            'title' => 'UJI TABEL 3 X 7',
            'content' => $konten,
            'jenis' => 'berita',
            'category_ids' => [$kategori->id],
        ];
        $this->actingAs($this->akun('author@bnnk.go.id'));

        $this->post(route('author.articles.preview'), $data)->assertOk()->assertSee($konten, false);
        $this->assertDatabaseMissing('articles', ['title' => $data['title']]);
        $this->post(route('author.articles.store'), $data + ['action' => 'draft'])
            ->assertRedirect(route('author.dashboard'));
        $berita = Article::where('title', $data['title'])->firstOrFail();
        $this->assertSame($konten, $berita->content);
        $this->assertSame('draft', $berita->status);

        $this->put(route('author.articles.update', $berita), $data + [
            'slug' => $berita->slug,
            'status' => 'published',
        ])->assertRedirect(route('author.dashboard'));
        $this->assertSame($konten, $berita->fresh()->content);
        $this->get(\App\Http\Controllers\BeritaController::detailUrl($berita->fresh()))
            ->assertOk()->assertSee($konten, false);
    }

    public function test_pratinjau_merender_detail_publik_tanpa_menyimpan_berita(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();
        $jumlahBeritaSebelum = Article::count();
        $jumlahRiwayatSebelum = ArticleHistory::count();

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->post('/author/articles/preview', [
                'title' => 'UJI PRATINJAU BELUM DITERBITKAN',
                'content' => '<p>Paragraf uji yang hanya ada di pratinjau.</p>',
                'jenis' => 'berita',
                'category_ids' => [$kategori->id],
            ])
            ->assertStatus(200)
            ->assertSee('UJI PRATINJAU BELUM DITERBITKAN')
            ->assertSee('Paragraf uji yang hanya ada di pratinjau.')
            ->assertSee('Mode Pratinjau');

        $this->assertSame($jumlahBeritaSebelum, Article::count(), 'Pratinjau ikut menyimpan berita.');
        $this->assertSame($jumlahRiwayatSebelum, ArticleHistory::count(), 'Pratinjau ikut mencatat riwayat.');
    }
}
