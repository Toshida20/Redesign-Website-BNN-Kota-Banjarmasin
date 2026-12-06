<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\BnnLeader;
use App\Models\MediaLibrary;
use App\Models\OrganizationMember;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugfixVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_update_leader_menerima_tanggal_lahir_berawalan_nol(): void
    {
        $staff = User::where('name', 'editor-bnnk')->firstOrFail();

        $leader = BnnLeader::create([
            'nama_lengkap' => 'Kepala Test',
            'periode' => '2020 - 2024',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $res = $this->actingAs($staff)->putJson(route('editor.konten-menu.leader.update', $leader->id), [
            'nama_lengkap' => 'Kepala Test',
            'periode' => '2020 - 2024',
            'tempat_lahir' => 'Banjarmasin',
            'lahir_tanggal' => '09',
            'lahir_bulan' => '05',
            'lahir_tahun' => '1960',
        ]);

        $res->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSame('1960-05-09', $leader->fresh()->tanggal_lahir->format('Y-m-d'));
    }

    public function test_delete_media_otomatis_mengganti_foto_anggota_dan_kepala_ke_default(): void
    {
        $staff = User::where('name', 'editor-bnnk')->firstOrFail();
        $path = 'images/organisasi/contoh-pejabat.jpg';

        $media = MediaLibrary::create([
            'file_name' => 'contoh-pejabat.jpg',
            'file_path' => $path,
            'file_type' => 'image/jpeg',
            'file_size' => 1024,
            'category' => 'organisasi-satker',
        ]);

        $member = OrganizationMember::create([
            'kode' => 'p2m',
            'label' => 'Katim P2M',
            'kategori' => 'satker',
            'jabatan' => 'Katim P2M',
            'nama' => 'Pejabat P2M',
            'foto' => $path,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $leader = BnnLeader::create([
            'nama_lengkap' => 'Kepala BNNK',
            'periode' => '2024',
            'foto' => $path,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $res = $this->actingAs($staff)->deleteJson(route('editor.konten-menu.media.delete', $media->id));
        $res->assertStatus(200)->assertJson(['success' => true]);

        $this->assertSame('images/team-member-default.jpg', $member->fresh()->foto);
        $this->assertSame('images/team-member-default.jpg', $leader->fresh()->foto);
    }

    public function test_topbar_backoffice_memiliki_dropdown_informasi_profil_dan_keluar(): void
    {
        $superAdmin = User::where('name', 'admin-bnnk')->firstOrFail();
        $staff = User::where('name', 'author-bnn')->firstOrFail();

        foreach ([
            [$superAdmin, route('admin.dashboard')],
            [$staff, route('author.dashboard')],
            [$staff, route('editor.beranda.index')],
        ] as [$user, $url]) {
            $res = $this->actingAs($user)->get($url);
            $res->assertStatus(200);
            $res->assertSee('adminProfileTrigger');
            $res->assertSee('Informasi Profil');
            $res->assertSee(route('user.profile'));
            $res->assertSee('Keluar');
            $res->assertSee('fa-circle-user');
            $res->assertSee('fa-arrow-right-from-bracket');
            $res->assertDontSee('logout-backoffice-form');
        }
    }

    public function test_super_admin_bisa_menulis_dan_menghapus_catatan_pos_berita(): void
    {
        $superAdmin = User::where('name', 'admin-bnnk')->firstOrFail();
        $staff = User::where('name', 'author-bnn')->firstOrFail();
        $article = Article::whereHas('categories')->firstOrFail();

        $detailUrl = \App\Http\Controllers\BeritaController::detailUrl($article) . '?lihat=1';

        // Super Admin bisa membuka drawer dalam mode tulis dan tombol Kembali mengarah ke statistik berita saat previous sama dengan halaman ini
        $resSuper = $this->actingAs($superAdmin)->from($detailUrl)->get($detailUrl);
        $resSuper->assertStatus(200);
        $resSuper->assertSee('data-boleh-menulis="1"', false);
        $resSuper->assertSee('catatanComposer');
        $resSuper->assertSee('href="' . route('admin.statistik.berita') . '"', false);

        // Super Admin bisa mengirim catatan pos baru
        $postRes = $this->actingAs($superAdmin)->postJson(route('catatan-pos.store', $article), [
            'body' => 'Perbaiki ejaan paragraf pertama.',
        ]);
        $postRes->assertStatus(201)->assertJson(['ok' => true]);
        $noteId = $postRes->json('note.id');

        // Role admin (gabungan author/editor) hanya mode baca & tombol Sunting Pos, tidak bisa mengedit catatan
        $resStaff = $this->actingAs($staff)->get($detailUrl);
        $resStaff->assertStatus(200);
        $resStaff->assertSee('data-boleh-menulis="0"', false);
        $resStaff->assertSee('Sunting Pos');

        $this->actingAs($staff)
            ->patchJson(route('catatan-pos.update', [$article, $noteId]), ['body' => 'Tidak boleh'])
            ->assertStatus(302);

        // Super Admin bisa mengedit catatan pos
        $this->actingAs($superAdmin)
            ->patchJson(route('catatan-pos.update', [$article, $noteId]), ['body' => 'Perbaiki ejaan paragraf kedua.'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'body' => 'Perbaiki ejaan paragraf kedua.']);

        // Super Admin bisa menghapus catatan pos
        $this->actingAs($superAdmin)
            ->deleteJson(route('catatan-pos.destroy', [$article, $noteId]))
            ->assertStatus(200)
            ->assertJson(['ok' => true]);
    }

    public function test_mode_pratinjau_laporan_konsisten_dengan_pratinjau_berita(): void
    {
        $staff = User::where('name', 'editor-bnnk')->firstOrFail();

        $resPreview = $this->actingAs($staff)->post(route('author.birokrasi.preview'), [
            'title' => 'Laporan Pratinjau Konsisten',
            'content' => '<p>Isi pratinjau laporan.</p>',
            'jenis' => 'laporan',
        ]);

        $resPreview->assertStatus(200);
        $resPreview->assertSee('catatanBar');
        $resPreview->assertSee('thumbnail-skeleton');
        $resPreview->assertDontSee('Mode Pratinjau');
        $resPreview->assertDontSee('Ikuti Kami');
        $resPreview->assertDontSee('main-navbar');

        $laporan = \App\Models\ReportBirokrasi::create([
            'user_id' => $staff->id,
            'title' => 'Laporan Tersimpan Lihat',
            'slug' => 'laporan-tersimpan-lihat',
            'jenis' => 'laporan',
            'status' => 'draft',
            'content' => '<p>Konten laporan tersimpan.</p>',
        ]);

        $resLihat = $this->actingAs($staff)->get(route('author.birokrasi.preview.saved', $laporan));
        $resLihat->assertStatus(200);
        $resLihat->assertSee('catatanBar');
        $resLihat->assertSee('Sunting Pos');
        $resLihat->assertSee('thumbnail-skeleton');
        $resLihat->assertDontSee('Mode Pratinjau');
        $resLihat->assertDontSee('Ikuti Kami');
    }

    public function test_unggulan_laporan_memiliki_menu_lihat_tanggapan_hapus_dan_catatan(): void
    {
        $superAdmin = User::where('name', 'admin-bnnk')->firstOrFail();
        $staff = User::where('name', 'author-bnn')->firstOrFail();
        $laporan = \App\Models\ReportBirokrasi::create([
            'user_id' => $staff->id,
            'title' => 'Laporan Uji Unggahan',
            'slug' => 'laporan-uji-unggulan',
            'jenis' => 'laporan',
            'status' => 'published',
            'published_at' => now(),
            'content' => '<p>Konten laporan uji.</p>',
        ]);
        \App\Models\ReportBirokrasiKategori::create([
            'report_birokrasi_id' => $laporan->id,
            'kategori' => 'road-map',
        ]);

        $resIndex = $this->actingAs($superAdmin)->get(route('admin.statistik.berita', ['jenis' => 'laporan']));
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Unggahan');
        $resIndex->assertSee('Lihat Tanggapan');
        $resIndex->assertSee('Hapus Laporan');

        $detailUrl = \App\Http\Controllers\ReformasiBirokrasiController::detailUrl($laporan) . '?lihat=1';
        $resDetail = $this->actingAs($superAdmin)->get($detailUrl);
        $resDetail->assertStatus(200);
        $resDetail->assertSee('data-boleh-menulis="1"', false);
        $resDetail->assertSee('catatanComposer');

        $postRes = $this->actingAs($superAdmin)->postJson(route('catatan-laporan.store', $laporan), [
            'body' => 'Perbaiki lampiran laporan.',
        ]);
        $postRes->assertStatus(201)->assertJson(['ok' => true]);
        $noteId = $postRes->json('note.id');

        $this->actingAs($superAdmin)
            ->patchJson(route('catatan-laporan.update', [$laporan, $noteId]), ['body' => 'Perbaiki lampiran revisi.'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'body' => 'Perbaiki lampiran revisi.']);

        $this->actingAs($superAdmin)
            ->deleteJson(route('catatan-laporan.destroy', [$laporan, $noteId]))
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.laporan.tanggapan', $laporan))
            ->assertStatus(200)
            ->assertSee('Tanggapan Laporan');
    }

    public function test_statistik_perkembangan_memiliki_filter_metrik_dan_jenis_serta_empty_state_terpusat(): void
    {
        $superAdmin = User::where('email', 'superadmin@bnnk.go.id')->first();
        if (!$superAdmin) {
            $role = \App\Models\Role::firstOrCreate(['name' => 'super_admin']);
            $superAdmin = User::create([
                'name' => 'Super Admin',
                'email' => 'superadmin@bnnk.go.id',
                'password' => bcrypt('password'),
                'role_id' => $role->id,
            ]);
        }

        $resDefault = $this->actingAs($superAdmin)->get(route('admin.statistik.perkembangan', ['tahun' => 2020]));
        $resDefault->assertStatus(200)
            ->assertSee('name="metrik"', false)
            ->assertSee('name="jenis"', false)
            ->assertSee('Unggahan')
            ->assertSee('Pembaca')
            ->assertSee('Berita')
            ->assertSee('Laporan')
            ->assertSee('perkembangan-donut-empty');

        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.perkembangan', ['metrik' => 'pembaca', 'jenis' => 'laporan']))
            ->assertStatus(200)
            ->assertSee('Total Pembaca Laporan');
    }

    public function test_mengubah_judul_berita_dan_laporan_otomatis_memperbarui_slug(): void
    {
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();

        $berita = \App\Models\Article::firstOrFail();
        $this->actingAs($author)->put('/author/articles/' . $berita->id, [
            'title' => 'Laporan Infografis Pada Tahun 2020-2023',
            'slug' => $berita->slug,
            'status' => 'terbit',
            'content' => '<p>Isi berita diperbarui.</p>',
        ])->assertStatus(302);

        $this->assertSame('laporan-infografis-pada-tahun-2020-2023', $berita->fresh()->slug);

        $laporan = \App\Models\ReportBirokrasi::create([
            'user_id' => $author->id,
            'title' => 'testtt',
            'slug' => 'testtt',
            'jenis' => 'laporan',
            'status' => 'published',
            'published_at' => now(),
            'content' => '<p>Konten awal.</p>',
        ]);

        $this->actingAs($author)->put(route('author.birokrasi.update', $laporan), [
            'title' => 'Laporan Infografis Pada Tahun 2020-2023',
            'slug' => 'testtt',
            'status' => 'terbit',
            'content' => '<p>Konten diperbarui.</p>',
        ])->assertStatus(302);

        $this->assertSame('laporan-infografis-pada-tahun-2020-2023', $laporan->fresh()->slug);
    }

    public function test_akun_petugas_ditolak_saat_login_melalui_login_publik(): void
    {
        $admin = User::where('email', 'author@bnnk.go.id')->firstOrFail();
        $admin->update(['password' => bcrypt('rahasia123')]);

        $res = $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ]);

        $res->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Email atau password salah. Silakan coba lagi.',
            ]);
        $this->assertGuest();

        $this->post('/masuk', [
            'login' => $admin->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('author.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_badge_diperbaharui_dan_diterbitkan_hilang_setelah_dilihat(): void
    {
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();
        $superAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->firstOrFail();

        $berita = \App\Models\Article::where('status', 'published')->firstOrFail();
        $berita->update([
            'notif_updated_at' => null,
            'notif_published_at' => null,
        ]);

        // 1. Sebelum ada aksi update/publish oleh admin, kedua badge tidak muncul
        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => $berita->title]))
            ->assertOk()
            ->assertDontSee('notification-badge--diperbarui', false)
            ->assertDontSee('notification-badge--diterbitkan', false);

        // 2. Admin memperbarui berita yang sudah terbit -> memicu badge "Baru Saja Diperbaharui"
        $this->actingAs($author)->put(route('author.articles.update', $berita), [
            'title' => $berita->title,
            'slug' => $berita->slug,
            'status' => 'terbit',
            'content' => '<p>Konten diperbarui admin.</p>',
        ])->assertStatus(302);

        $berita->refresh();
        $this->assertNotNull($berita->notif_updated_at);

        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => $berita->title]))
            ->assertOk()
            ->assertSee('notification-badge--diperbarui', false);

        // 3. Setelah super admin melihat berita, badge "Baru Saja Diperbaharui" hilang
        $this->actingAs($superAdmin)
            ->get(\App\Http\Controllers\BeritaController::detailUrl($berita) . '?lihat=1')
            ->assertOk();

        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => $berita->title]))
            ->assertOk()
            ->assertDontSee('notification-badge--diperbarui', false);

        // 4. Admin menerbitkan berita baru -> memicu badge "Baru Saja Diterbitkan"
        $this->actingAs($author)->post(route('author.articles.store'), [
            'title' => 'Berita Baru Diterbitkan Uji',
            'status' => 'terbit',
            'jenis' => 'berita',
            'category_ids' => [$berita->categories->firstOrFail()->id],
            'content' => '<p>Isi berita baru.</p>',
        ])->assertStatus(302);

        $baru = \App\Models\Article::where('title', 'Berita Baru Diterbitkan Uji')->firstOrFail();
        $this->assertNotNull($baru->notif_published_at);

        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => 'Berita Baru Diterbitkan Uji']))
            ->assertOk()
            ->assertSee('notification-badge--diterbitkan', false);

        // 5. Setelah dilihat, badge "Baru Saja Diterbitkan" hilang
        $this->actingAs($superAdmin)
            ->get(\App\Http\Controllers\BeritaController::detailUrl($baru) . '?lihat=1')
            ->assertOk();

        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => 'Berita Baru Diterbitkan Uji']))
            ->assertOk()
            ->assertDontSee('notification-badge--diterbitkan', false);
    }

    public function test_admin_biasa_bisa_lihat_tanggapan_tetapi_tidak_bisa_menghapus_tanggapan(): void
    {
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();
        $superAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->firstOrFail();

        $berita = \App\Models\Article::where('status', 'published')->firstOrFail();
        $komentar = \App\Models\Comment::create([
            'article_id' => $berita->id,
            'user_id' => $author->id,
            'body' => 'Tanggapan berita uji coba.',
            'is_approved' => true,
            'permission_status' => 'accepted',
        ]);

        $laporan = \App\Models\ReportBirokrasi::create([
            'user_id' => $author->id,
            'title' => 'Laporan Uji Tanggapan',
            'slug' => 'laporan-uji-tanggapan',
            'jenis' => 'laporan',
            'status' => 'published',
            'published_at' => now(),
            'content' => '<p>Konten laporan.</p>',
        ]);
        $tanggapanLaporan = \App\Models\ReportBirokrasiComment::create([
            'report_birokrasi_id' => $laporan->id,
            'user_id' => $author->id,
            'body' => 'Tanggapan laporan uji coba.',
            'is_approved' => true,
            'permission_status' => 'accepted',
        ]);

        // 1. Admin biasa melihat tombol "Lihat Tanggapan" pada tabel berita & laporan
        $this->actingAs($author)->get(route('author.dashboard'))
            ->assertOk()
            ->assertSee('Lihat Tanggapan');
        $this->actingAs($author)->get(route('author.birokrasi.index'))
            ->assertOk()
            ->assertSee('Lihat Tanggapan');

        // 2. Admin biasa dapat membuka halaman Lihat Tanggapan, tetapi tidak melihat tombol Hapus Tanggapan
        $this->actingAs($author)->get(route('author.articles.tanggapan', $berita))
            ->assertOk()
            ->assertSee('Tanggapan berita uji coba.')
            ->assertDontSee('Hapus Tanggapan');
        $this->actingAs($author)->get(route('author.birokrasi.tanggapan', $laporan))
            ->assertOk()
            ->assertSee('Tanggapan laporan uji coba.')
            ->assertDontSee('Hapus Tanggapan');

        // 3. Admin biasa ditolak jika mencoba menghapus tanggapan langsung
        $this->actingAs($author)->delete(route('admin.statistik.tanggapan.destroy', $komentar))
            ->assertStatus(302);
        $this->assertDatabaseHas('comments', ['id' => $komentar->id]);

        $this->actingAs($author)->delete(route('admin.statistik.laporan.tanggapan.destroy', $tanggapanLaporan))
            ->assertStatus(302);
        $this->assertDatabaseHas('report_birokrasi_comments', ['id' => $tanggapanLaporan->id]);

        // 4. Super Admin melihat tombol Hapus Tanggapan dan dapat menghapus tanggapan
        $this->actingAs($superAdmin)->get(route('admin.statistik.berita.tanggapan', $berita))
            ->assertOk()
            ->assertSee('Hapus Tanggapan');
        $this->actingAs($superAdmin)->delete(route('admin.statistik.tanggapan.destroy', $komentar))
            ->assertStatus(302);
        $this->assertDatabaseMissing('comments', ['id' => $komentar->id]);
    }

    public function test_badge_hilang_saat_lihat_tanggapan_edit_keluar_dan_tetap_ada_saat_edit_cepat(): void
    {
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();
        $superAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->firstOrFail();

        $berita = \App\Models\Article::where('status', 'published')->firstOrFail();
        $berita->update([
            'notif_updated_at' => now(),
            'notif_published_at' => now(),
        ]);

        // 1. Edit Cepat (tanpa field content) tetap mempertahankan kedua badge
        $this->actingAs($author)->put(route('author.articles.update', $berita), [
            'title' => $berita->title,
            'slug' => $berita->slug,
            'status' => 'terbit',
        ])->assertStatus(302);

        $this->actingAs($author)
            ->get(route('author.dashboard', ['search' => $berita->title]))
            ->assertOk()
            ->assertSee('notification-badge--diperbarui', false)
            ->assertSee('notification-badge--diterbitkan', false);

        // 2. Membuka Edit Berita menghilangkan kedua badge untuk user tersebut
        $this->actingAs($author)->get(route('author.articles.edit', $berita))->assertOk();
        $this->actingAs($author)
            ->get(route('author.dashboard', ['search' => $berita->title]))
            ->assertOk()
            ->assertDontSee('notification-badge--diperbarui', false)
            ->assertDontSee('notification-badge--diterbitkan', false);

        // 3. Super Admin membuka Lihat Tanggapan -> kedua badge hilang
        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => $berita->title]))
            ->assertOk()
            ->assertSee('notification-badge--diperbarui', false)
            ->assertSee('notification-badge--diterbitkan', false);

        $this->actingAs($superAdmin)->get(route('admin.statistik.berita.tanggapan', $berita))->assertOk();
        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => $berita->title]))
            ->assertOk()
            ->assertDontSee('notification-badge--diperbarui', false)
            ->assertDontSee('notification-badge--diterbitkan', false);

        // 4. Ketika ada pembaruan baru dan admin keluar dari dashboard (logout), badge hilang saat login lagi
        $berita->update([
            'notif_updated_at' => now()->addSecond(),
            'notif_published_at' => now()->addSecond(),
        ]);

        $this->actingAs($superAdmin)->post(route('masuk.logout'))->assertStatus(302);
        $this->actingAs($superAdmin)
            ->get(route('admin.statistik.berita', ['order' => 'desc', 'search' => $berita->title]))
            ->assertOk()
            ->assertDontSee('notification-badge--diperbarui', false)
            ->assertDontSee('notification-badge--diterbitkan', false);
    }

    public function test_badge_ppid_baru_saja_diedit_hilang_setelah_dilihat_atau_keluar(): void
    {
        $author = User::where('email', 'author@bnnk.go.id')->firstOrFail();
        $category = \App\Models\PpidCategory::first() ?? \App\Models\PpidCategory::create([
            'name' => 'Bahan Ajar',
            'slug' => 'bahan-ajar',
            'icon' => 'fa-book',
            'sort_order' => 1,
        ]);

        // 1. Update isi PPID -> memicu badge "Baru saja diedit"
        $this->actingAs($author)->put(route('author.ppid.update', $category), [
            'content' => '<h1>Judul PPID Uji</h1><p>Isi kategori PPID.</p>',
        ])->assertStatus(302);

        $this->actingAs($author)
            ->get(route('author.ppid.index', ['search' => $category->name]))
            ->assertOk()
            ->assertSee('Baru saja diedit');

        // 2. Setelah membuka Lihat (previewCategory), badge hilang
        $this->actingAs($author)->get(route('author.ppid.category.preview', $category))->assertOk();
        $this->actingAs($author)
            ->get(route('author.ppid.index', ['search' => $category->name]))
            ->assertOk()
            ->assertDontSee('Baru saja diedit');

        // 3. Update lagi lalu keluar ke Beranda -> badge hilang
        $this->actingAs($author)->put(route('author.ppid.update', $category), [
            'content' => '<h1>Judul PPID Uji 2</h1><p>Isi diperbarui.</p>',
        ])->assertStatus(302);

        $this->actingAs($author)->get(route('beranda'))->assertOk();
        $this->actingAs($author)
            ->get(route('author.ppid.index', ['search' => $category->name]))
            ->assertOk()
            ->assertDontSee('Baru saja diedit');
    }
}
