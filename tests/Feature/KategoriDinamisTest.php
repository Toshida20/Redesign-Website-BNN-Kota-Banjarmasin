<?php

namespace Tests\Feature;

use App\Models\BirokrasiCategory;
use App\Models\Category;
use App\Models\NavbarItem;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kategori dinamis: penulis menambah kategori berita & submenu birokrasi sendiri dari widget
 * Kategori, dan editor yang memutuskan mana yang boleh muncul di dropdown navbar beranda.
 */
class KategoriDinamisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, AdminSeeder::class]);
    }

    protected function penulis(): User
    {
        return User::where('email', 'author@bnnk.go.id')->firstOrFail();
    }

    protected function penyunting(): User
    {
        return User::where('email', 'editor@bnnk.go.id')->firstOrFail();
    }

    /**
     * Isi flyout "Berita Satker" pada navbar beranda.
     */
    protected function submenuNavbar(string $patokan): string
    {
        $html = $this->get('/')->getContent();
        $awal = strpos($html, $patokan);
        $this->assertNotFalse($awal, "Submenu {$patokan} tidak ditemukan pada navbar.");

        return substr($html, $awal, strpos($html, '</div>', $awal) - $awal);
    }

    public function test_penulis_menambah_kategori_berita_baru(): void
    {
        $response = $this->actingAs($this->penulis())
            ->postJson(route('author.articles.kategori.store'), ['nama' => 'Bidang Hukum dan Kerja Sama']);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $kategori = Category::where('slug', 'bidang-hukum-dan-kerja-sama')->firstOrFail();

        $this->assertSame($kategori->id, $response->json('kategori.nilai'));
        $this->assertStringContainsString('/satker/bidang-hukum-dan-kerja-sama', $response->json('kategori.url'));
        $this->assertTrue((bool) $kategori->is_active);

        // Kategori baru belum menempati menu mana pun: ia menunggu sebagai pil di sidebar builder.
        $baris = NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)
            ->where('source_id', $kategori->id)
            ->firstOrFail();

        $this->assertNull($baris->menu);
        $this->assertNull($baris->parent_id);
    }

    public function test_kategori_berita_baru_punya_halaman_daftar_sendiri(): void
    {
        $this->actingAs($this->penulis())
            ->postJson(route('author.articles.kategori.store'), ['nama' => 'Kerja Sama Antar Daerah'])
            ->assertStatus(200);

        $response = $this->get('/satker/kerja-sama-antar-daerah');

        $response->assertStatus(200);
        $response->assertSee('Kerja Sama Antar Daerah');
    }

    public function test_nama_kategori_yang_sudah_dipakai_ditolak(): void
    {
        $sebelum = Category::count();

        // 'Berita Utama' sudah menjadi kategori, dan 'Foto' sudah menjadi segmen URL registry.
        foreach (['Berita Utama', 'Foto'] as $nama) {
            $response = $this->actingAs($this->penulis())
                ->postJson(route('author.articles.kategori.store'), ['nama' => $nama]);

            $response->assertStatus(422);
            $this->assertStringContainsString('sudah dipakai', $response->json('message'));
        }

        $this->assertSame($sebelum, Category::count());
    }

    public function test_nama_kategori_kosong_ditolak(): void
    {
        $this->actingAs($this->penulis())
            ->postJson(route('author.articles.kategori.store'), ['nama' => '   '])
            ->assertStatus(422);
    }

    public function test_penulis_menambah_submenu_birokrasi_baru(): void
    {
        $response = $this->actingAs($this->penulis())
            ->postJson(route('author.birokrasi.kategori.store'), ['nama' => 'Pengukuran Kinerja']);

        $response->assertStatus(200);

        $submenu = BirokrasiCategory::where('slug', 'pengukuran-kinerja')->firstOrFail();

        $this->assertSame($submenu->slug, $response->json('kategori.nilai'));
        $this->assertTrue((bool) $submenu->is_active);

        $baris = NavbarItem::where('source', NavbarItem::SUMBER_BIROKRASI)
            ->where('source_id', $submenu->id)
            ->firstOrFail();

        $this->assertNull($baris->menu);
        $this->assertNull($baris->parent_id);

        $this->get('/reformasi-birokrasi/pengukuran-kinerja')
            ->assertStatus(200)
            ->assertSee('Pengukuran Kinerja');
    }

    /**
     * Satu submenu birokrasi hasil karya penulis dipindah editor ke flyout Reformasi Birokrasi,
     * lalu dikembalikan ke sidebar. Kiriman builder memang hanya menyebut item yang dipakai, jadi
     * susunan di sini sengaja hanya berisi menu INFORMASI.
     */
    public function test_submenu_birokrasi_dipindah_editor_ke_flyout_lalu_kembali_ke_sidebar(): void
    {
        $this->actingAs($this->penulis())
            ->postJson(route('author.birokrasi.kategori.store'), ['nama' => 'Pengukuran Kinerja'])
            ->assertStatus(200);

        $pengukuran = NavbarItem::where('source', NavbarItem::SUMBER_BIROKRASI)
            ->where('source_id', BirokrasiCategory::where('slug', 'pengukuran-kinerja')->value('id'))
            ->firstOrFail();

        $grup = NavbarItem::where('source', NavbarItem::SUMBER_LINK)
            ->where('label', 'Reformasi Birokrasi')
            ->firstOrFail();

        $anak = NavbarItem::where('parent_id', $grup->id)->pluck('id')->all();

        $ini = fn (array $daftar) => json_encode([
            ['menu' => 'informasi', 'id' => $grup->id, 'anak' => $daftar],
        ]);

        $this->assertStringNotContainsString('Pengukuran Kinerja', $this->get('/')->getContent());

        $this->actingAs($this->penyunting())->post(route('editor.menu.update'), [
            'struktur' => $ini(array_merge($anak, [$pengukuran->id])),
        ])->assertRedirect(route('editor.menu.index'));

        $this->assertSame('informasi', $pengukuran->refresh()->menu);
        $this->assertSame($grup->id, $pengukuran->parent_id);
        $this->assertStringContainsString('Pengukuran Kinerja', $this->submenuNavbar('Reformasi Birokrasi'));

        $this->actingAs($this->penyunting())->post(route('editor.menu.update'), [
            'struktur' => $ini($anak),
        ])->assertRedirect(route('editor.menu.index'));

        $pengukuran->refresh();

        $this->assertNull($pengukuran->menu);
        $this->assertNull($pengukuran->parent_id);
        $this->assertStringNotContainsString('Pengukuran Kinerja', $this->get('/')->getContent());
    }

    public function test_halaman_pengaturan_menu_memuat_pil_kategori(): void
    {
        $this->actingAs($this->penulis())
            ->postJson(route('author.articles.kategori.store'), ['nama' => 'Pengembangan Kompetensi'])
            ->assertStatus(200);

        $response = $this->actingAs($this->penyunting())->get(route('editor.menu.index'));

        $response->assertStatus(200);
        $response->assertSee('Menu yang tersedia');
        $response->assertSee('Pengembangan Kompetensi');
        $response->assertSee('Berita Utama');
    }

    public function test_penulis_tidak_mengelola_pengaturan_menu(): void
    {
        $menuSemula = NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)
            ->where('source_id', Category::where('slug', 'berita-utama')->value('id'))
            ->value('menu');

        // Middleware role mengarahkan staf ke dashboard peranannya sendiri, bukan menampilkan 403.
        $this->actingAs($this->penulis())->post(route('editor.menu.update'), ['struktur' => '[]'])
            ->assertRedirect(route('author.dashboard'));

        $this->assertSame($menuSemula, NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)
            ->where('source_id', Category::where('slug', 'berita-utama')->value('id'))
            ->value('menu'));
    }
}
