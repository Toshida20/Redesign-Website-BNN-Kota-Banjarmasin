<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMergeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_editor_bnnk_dan_author_bnn_berbagi_role_admin_dan_akses_fitur_gabungan(): void
    {
        $editor = User::where('name', 'editor-bnnk')->firstOrFail();
        $author = User::where('name', 'author-bnn')->firstOrFail();

        $this->assertSame('admin', $editor->role->name);
        $this->assertSame('admin', $author->role->name);

        foreach ([$editor, $author] as $staff) {
            // Akses halaman Author
            $resAuthor = $this->actingAs($staff)->get(route('author.dashboard'));
            $resAuthor->assertStatus(200);

            // Verifikasi urutan sidebar: menu Author berada di atas menu Editor, dan tidak ada Pengaturan ganda
            $html = $resAuthor->getContent();
            $posBerita = strpos($html, 'Postingan Berita');
            $posLaporan = strpos($html, 'Postingan Laporan');
            $posPpid = strpos($html, 'Postingan PPID');
            $posBeranda = strpos($html, 'Pengaturan Beranda');
            $posMenu = strpos($html, 'Pengaturan Menu');
            $posNavigasi = strpos($html, 'Pengaturan Navigasi');

            $this->assertNotFalse($posBerita);
            $this->assertNotFalse($posLaporan);
            $this->assertNotFalse($posPpid);
            $this->assertNotFalse($posBeranda);
            $this->assertNotFalse($posMenu);
            $this->assertNotFalse($posNavigasi);

            $this->assertTrue($posBerita < $posLaporan && $posLaporan < $posPpid && $posPpid < $posBeranda);
            $this->assertTrue($posBeranda < $posMenu && $posMenu < $posNavigasi);
            $this->assertStringNotContainsString(route('author.pengaturan.theme'), $html);

            // Akses halaman Editor
            $this->actingAs($staff)->get(route('editor.beranda.index'))->assertStatus(200);
            $this->actingAs($staff)->get(route('editor.konten-menu.index'))->assertStatus(200);
            $this->actingAs($staff)->get(route('editor.menu.index'))->assertStatus(200);
            $this->actingAs($staff)->get(route('editor.pengaturan.theme'))->assertStatus(200);

            // Ditolak / diarahkan dari area super_admin (/admin)
            $this->actingAs($staff)->get(route('admin.dashboard'))->assertRedirect(route('author.dashboard'));
        }
    }

    public function test_super_admin_tetap_terpisah_dan_mengelola_akun_admin(): void
    {
        $superAdmin = User::where('name', 'admin-bnnk')->firstOrFail();

        $this->assertSame('super_admin', $superAdmin->role->name);

        $res = $this->actingAs($superAdmin)->get(route('admin.dashboard'));
        $res->assertStatus(200);
        $res->assertSee('editor-bnnk');
        $res->assertSee('author-bnn');

        $this->actingAs($superAdmin)->get(route('admin.statistik.berita'))->assertStatus(200);
        $this->actingAs($superAdmin)->get(route('author.dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($superAdmin)->get(route('editor.beranda.index'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_portal_masuk_mengarahkan_role_sesuai_aturan_baru(): void
    {
        $this->post('/masuk', [
            'login' => 'author-bnn',
            'password' => 'password123',
        ])->assertRedirect(route('author.dashboard'));

        $this->post(route('masuk.logout'));

        $this->post('/masuk', [
            'login' => 'editor-bnnk',
            'password' => 'password123',
        ])->assertRedirect(route('author.dashboard'));

        $this->post(route('masuk.logout'));

        $this->post('/masuk', [
            'login' => 'admin-bnnk',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
    }
}
