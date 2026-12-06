<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleHistory;
use App\Models\ArticleNote;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use App\Support\MediaPath;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorBeritaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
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

    public function test_form_tambah_dan_sunting_tidak_memiliki_layar_memuat_pratinjau(): void
    {
        $berita = Article::firstOrFail();
        $this->actingAs($this->akun('author@bnnk.go.id'));

        foreach ([route('author.articles.create'), route('author.articles.edit', $berita)] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('id="btnPreviewArticle"', false)
                ->assertSee('id="authorPreviewStatus" class="author-preview-error" role="alert" hidden', false)
                ->assertSee('<dialog id="authorPreview" class="author-preview" aria-label="Pratinjau berita"></dialog>', false)
                ->assertDontSee('Memuat pratinjau')
                ->assertDontSee('author-preview-status');
        }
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

    public function test_lihat_author_membuka_pratinjau_semua_status_tanpa_mengubah_berita(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $kembali = route('author.dashboard', ['search' => $berita->title]);
        $jumlahRiwayat = ArticleHistory::count();
        $this->actingAs($this->akun('author@bnnk.go.id'));

        foreach (['draft', 'published', 'archived'] as $status) {
            $berita->update(['status' => $status]);
            $sebelum = $berita->fresh()->getAttributes();

            $this->from($kembali)->get(route('author.articles.preview.saved', $berita))
                ->assertOk()
                ->assertViewIs('layouts.berita.detail')
                ->assertViewHas('pratinjau', true)
                ->assertSee($berita->title)
                ->assertSee('href="' . e($kembali) . '"', false)
                ->assertSee('catatanBarToggle')
                ->assertSee('thumbnail-skeleton')
                ->assertDontSee('Sunting Pos')
                ->assertDontSee('navigation-tab')
                ->assertSee('Mode Pratinjau')
                ->assertDontSee('button-kirim');

            $this->assertSame($sebelum, $berita->fresh()->getAttributes());
            $this->assertSame($jumlahRiwayat, ArticleHistory::count());
        }
    }

    public function test_tautan_lihat_di_tabel_author_menuju_pratinjau_tersimpan(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['status' => 'draft']);

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->get(route('author.dashboard', ['search' => $berita->title]))
            ->assertOk()
            ->assertSee('href="' . route('author.articles.preview.saved', $berita) . '">Lihat</a>', false)
            ->assertDontSee(\App\Http\Controllers\BeritaController::detailUrl($berita) . '?lihat=1', false);
    }

    public function test_pratinjau_tersimpan_hanya_bisa_diakses_author(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['status' => 'draft']);
        $url = route('author.articles.preview.saved', $berita);

        $this->get($url)->assertRedirect(route('masuk'));
        $this->actingAs($this->userPublik())->get($url)->assertForbidden()->assertDontSee($berita->title);
        $this->actingAs($this->akun('admin@bnnk.go.id'))->get($url)->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->akun('editor@bnnk.go.id'))->get($url)->assertRedirect(route('editor.dashboard'));
    }

    public function test_draf_tetap_tidak_tersedia_di_halaman_publik(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['status' => 'draft']);

        $this->get(\App\Http\Controllers\BeritaController::detailUrl($berita))->assertNotFound();
        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->get(route('author.articles.preview.saved', ['article' => Article::max('id') + 1]))
            ->assertNotFound();
    }

    public function test_catatan_pos_tetap_tersedia_di_pratinjau_tersimpan(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['status' => 'draft']);
        $catatan = ArticleNote::create([
            'article_id' => $berita->id,
            'user_id' => $this->akun('admin@bnnk.go.id')->id,
            'body' => 'Periksa kembali tabel berita ini.',
        ]);

        $this->actingAs($this->akun('author@bnnk.go.id'))
            ->get(route('author.articles.preview.saved', $berita))
            ->assertOk()
            ->assertViewHas('catatanPos', fn ($notes) => $notes->contains('id', $catatan->id))
            ->assertSee($catatan->body)
            ->assertSee('data-store-url="' . route('catatan-pos.store', $berita) . '"', false)
            ->assertDontSee('Hanya admin yang dapat menambah catatan dan tanda revisi.')
            ->assertDontSee('catatan-readonly-note', false)
            ->assertDontSee('Catatan pos tersedia setelah berita ini diterbitkan.')
            ->assertDontSee('catatanComposer');

        $this->assertNull($catatan->fresh()->resolved_at);
    }

    public function test_sunting_teks_hanya_membuka_konfirmasi_selesai_setelah_kutipan_berubah(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['content' => '<p>Kalimat perlu revisi.</p><p>Info pendamping.</p>']);
        $response = $this->actingAs($this->akun('admin@bnnk.go.id'))
            ->postJson(route('catatan-pos.store', $berita), [
                'body' => 'Perbaiki kalimat terpilih.',
                'quote' => 'Kalimat perlu revisi.',
                'mark_target' => 'body',
                'mark_start' => 0,
                'mark_end' => strlen('Kalimat perlu revisi.'),
            ])->assertCreated()->assertJsonPath('note.mark_active', true);
        $catatan = ArticleNote::findOrFail($response->json('note.id'));
        $urlSelesai = '/catatan-pos/' . $berita->id . '/notes/' . $catatan->id . '/selesai';
        $this->actingAs($this->akun('author@bnnk.go.id'));

        $this->get(route('author.articles.preview.saved', $berita))->assertOk()
            ->assertSee('&quot;mark_active&quot;:true', false)
            ->assertDontSee('catatan-readonly-note', false);
        $this->postJson($urlSelesai)->assertUnprocessable();

        foreach ([
            ['<p>Pembuka baru.</p><p><strong>Kalimat perlu revisi.</strong></p><p>Info diubah.</p>', true],
            ['<p>Pembuka baru.</p><p>Kalimat sudah direvisi.</p><p>Info diubah.</p>', false],
        ] as [$content, $aktif]) {
            $this->put(route('author.articles.update', $berita), [
                'title' => $berita->title,
                'slug' => $berita->slug,
                'status' => 'published',
                'content' => $content,
            ])->assertSessionHasNoErrors()->assertRedirect(route('author.dashboard'));

            $this->assertSame($aktif, $catatan->fresh()->tandaAktif($berita->fresh()));
            $this->assertNull($catatan->fresh()->resolved_at, 'Menyunting tidak otomatis menyelesaikan catatan.');
            $this->get(route('author.articles.preview.saved', $berita))->assertOk()
                ->assertSee('&quot;mark_active&quot;:' . ($aktif ? 'true' : 'false'), false)
                ->assertSee('&quot;resolved&quot;:false', false);
            if ($aktif) {
                $this->postJson($urlSelesai)->assertUnprocessable();
            }
        }

        $this->postJson($urlSelesai)->assertOk()->assertJsonPath('resolved', true);
        $this->get(route('author.articles.preview.saved', $berita))->assertOk()
            ->assertSee('&quot;mark_active&quot;:false', false)
            ->assertSee('&quot;resolved&quot;:true', false);
        $this->assertSame($this->akun('author@bnnk.go.id')->id, $catatan->fresh()->resolved_by);
    }

    public function test_sinkron_galeri_mempertahankan_tanda_foto_yang_sumbernya_tidak_diganti(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->update(['jenis' => 'foto']);
        $berita->images()->delete();
        $foto = $berita->images()->create([
            'file_path' => 'storage/galeri/2026/terpilih.jpg', 'file_name' => 'terpilih.jpg', 'sort_order' => 0,
        ]);
        $tetap = $berita->images()->create([
            'file_path' => 'storage/galeri/2026/tetap.jpg', 'file_name' => 'tetap.jpg', 'sort_order' => 1,
        ]);
        $notes = [];
        foreach ([$foto, $tetap] as $image) {
            $response = $this->actingAs($this->akun('admin@bnnk.go.id'))
                ->postJson(route('catatan-pos.store', $berita), [
                    'body' => 'Periksa foto ini.', 'mark_target' => 'image', 'mark_image' => 'galeri-' . $image->id,
                ])->assertCreated()->assertJsonPath('note.mark_active', true);
            $notes[] = ArticleNote::findOrFail($response->json('note.id'));
        }
        [$catatanFoto, $catatanTetap] = $notes;
        $this->actingAs($this->akun('author@bnnk.go.id'));

        // Mengubah urutan tidak boleh dianggap sebagai penggantian foto terpilih.
        $this->put(route('author.articles.update', $berita), [
            'title' => $berita->title, 'slug' => $berita->slug, 'status' => 'published',
            'content' => $berita->content, 'gallery_images' => [$tetap->file_path, $foto->file_path],
        ])->assertSessionHasNoErrors()->assertRedirect(route('author.dashboard'));
        foreach ($notes as $note) {
            $this->assertTrue($note->fresh()->tandaAktif($berita->fresh()));
            $this->postJson('/catatan-pos/' . $berita->id . '/notes/' . $note->id . '/selesai')->assertUnprocessable();
        }

        $this->put(route('author.articles.update', $berita), [
            'title' => $berita->title, 'slug' => $berita->slug, 'status' => 'published',
            'content' => $berita->content,
            'gallery_images' => ['storage/galeri/2026/pengganti.jpg', $tetap->file_path],
        ])->assertSessionHasNoErrors()->assertRedirect(route('author.dashboard'));

        $this->assertDatabaseMissing('article_images', ['id' => $foto->id]);
        $this->assertDatabaseHas('article_images', ['id' => $tetap->id, 'file_path' => $tetap->file_path]);
        $this->assertFalse($catatanFoto->fresh()->tandaAktif($berita->fresh()));
        $this->assertTrue($catatanTetap->fresh()->tandaAktif($berita->fresh()));
        $this->assertSame($foto->file_path, $catatanFoto->fresh()->mark_source);
        $this->assertNull($catatanFoto->fresh()->resolved_at);
        $this->get(route('author.articles.preview.saved', $berita))->assertOk()
            ->assertSee('&quot;mark_active&quot;:false', false)
            ->assertSee('&quot;mark_active&quot;:true', false);
        $this->postJson('/catatan-pos/' . $berita->id . '/notes/' . $catatanFoto->id . '/selesai')->assertOk();
        $this->postJson('/catatan-pos/' . $berita->id . '/notes/' . $catatanTetap->id . '/selesai')->assertUnprocessable();
        $this->assertNull($catatanTetap->fresh()->resolved_at);
    }

    public function test_pratinjau_tersimpan_memuat_foto_video_dan_draf_tanpa_kategori(): void
    {
        $berita = Article::whereHas('categories')->firstOrFail();
        $berita->categories()->detach();
        $berita->update([
            'status' => 'draft',
            'content' => '',
            'featured_video' => 'storage/video/2026/contoh.mp4',
        ]);
        $foto = $berita->images()->create([
            'file_path' => 'storage/galeri/2026/contoh.jpg',
            'file_name' => 'contoh.jpg',
            'sort_order' => 0,
        ]);
        $this->actingAs($this->akun('author@bnnk.go.id'));

        foreach (['berita', 'foto', 'video'] as $jenis) {
            $berita->update(['jenis' => $jenis]);
            $response = $this->get(route('author.articles.preview.saved', $berita))
                ->assertOk()
                ->assertSee('Isi berita belum tersedia.');
            if ($jenis === 'foto') {
                $response->assertSee($foto->file_path, false)->assertSee('article-gallery');
            } elseif ($jenis === 'video') {
                $response->assertSee($berita->featured_video, false)->assertSee('<video', false);
            }
        }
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
            ->assertSee('Mode Pratinjau')
            ->assertDontSee('catatan-readonly-note', false)
            ->assertDontSee('Hanya admin yang dapat menambah catatan dan tanda revisi.')
            ->assertDontSee('Catatan pos tersedia setelah berita ini diterbitkan.');

        $this->assertSame($jumlahBeritaSebelum, Article::count(), 'Pratinjau ikut menyimpan berita.');
        $this->assertSame($jumlahRiwayatSebelum, ArticleHistory::count(), 'Pratinjau ikut mencatat riwayat.');
    }
}
