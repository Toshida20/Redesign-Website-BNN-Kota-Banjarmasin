<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\NavbarItem;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Navbar beranda dibaca dari navbar_items: tujuh menu dengan kotak isinya masing-masing, plus
 * sidebar "Menu yang tersedia" untuk item yang belum dipakai.
 *
 * Susunan dikirim browser sebagai satu JSON saat tombol Simpan ditekan, jadi halaman ini diuji
 * dengan kiriman yang sama — termasuk kiriman rusak yang harus ditolak tanpa mengubah baris mana pun.
 */
class NavbarDinamisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, AdminSeeder::class]);
    }

    protected function editor(): User
    {
        return User::where('email', 'editor@bnnk.go.id')->firstOrFail();
    }

    protected function penulis(): User
    {
        return User::where('email', 'author@bnnk.go.id')->firstOrFail();
    }

    /**
     * Hanya blok menu navbar beranda, tanpa tombol Masuk di sebelahnya.
     */
    protected function navbar(): string
    {
        $html = $this->get('/')->getContent();
        $awal = strpos($html, 'navbar-second');
        $selesai = strpos($html, 'login-user');

        $this->assertNotFalse($awal, 'Navbar kedua tidak ditemukan pada halaman beranda.');
        $this->assertNotFalse($selesai, 'Blok login tidak ditemukan pada halaman beranda.');

        return substr($html, $awal, $selesai - $awal);
    }

    protected function barisKategori(string $slug): NavbarItem
    {
        return NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)
            ->where('source_id', Category::where('slug', $slug)->value('id'))
            ->firstOrFail();
    }

    protected function barisTautan(string $label): NavbarItem
    {
        return NavbarItem::where('source', NavbarItem::SUMBER_LINK)->where('label', $label)->firstOrFail();
    }

    /**
     * Baris navbar milik sebuah halaman registry (Foto, Video, Artikel, Siaran Pers).
     *
     * Pada database kerja halaman itu punya kategori sehingga item navbar ikut kategori; pada
     * database hasil migrasi bersih migrasi pembuat baris menautkannya sebagai link. Keduanya
     * menuju URL yang sama, jadi tes ini tidak perlu tahu database mana yang sedang dipakai.
     */
    protected function barisHalaman(string $slug, string $label): NavbarItem
    {
        $kategori = Category::where('slug', $slug)->value('id');

        if ($kategori) {
            $baris = NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)
                ->where('source_id', $kategori)
                ->first();

            if ($baris) {
                return $baris;
            }
        }

        return $this->barisTautan($label);
    }

    /**
     * Susunan seperti yang dikirim builder: seluruh item terpakai, urut seperti di database.
     * `$tambahan` menempatkan pil tingkat atas baru, `$buang` mengembalikan pil ke sidebar, dan
     * `$sisip` menyisipkan pil ke akhir kotak anak sebuah grup.
     */
    protected function susunan(array $tambahan = [], array $buang = [], array $sisip = []): string
    {
        $payload = [];

        foreach (config('navbar.menus') as $menu) {
            foreach (NavbarItem::pohon($menu['kunci']) as $cabang) {
                $item = $cabang['item'];

                if (in_array($item->id, $buang, true)) {
                    continue;
                }

                $payload[] = [
                    'menu' => $menu['kunci'],
                    'id' => $item->id,
                    'anak' => array_merge(
                        collect($cabang['anak'])
                            ->pluck('id')
                            ->reject(fn ($id) => in_array($id, $buang, true))
                            ->values()
                            ->all(),
                        $sisip[$item->id] ?? []
                    ),
                ];
            }
        }

        return json_encode(array_merge($payload, $tambahan));
    }

    public function test_backfill_menyalin_susunan_navbar_lama(): void
    {
        $organisasi = NavbarItem::pohon('organisasi');
        $berita = NavbarItem::pohon('berita');
        $informasi = NavbarItem::pohon('informasi');

        $this->assertCount(4, $organisasi);
        $this->assertCount(3, $berita);
        $this->assertCount(2, $informasi);
        $this->assertCount(3, NavbarItem::pohon('layanan'));
        $this->assertCount(2, NavbarItem::pohon('publikasi'));
        $this->assertCount(0, NavbarItem::pohon('beranda'));
        $this->assertCount(0, NavbarItem::pohon('kontak'));

        // Flyout lama tetap grup, dengan anak yang sama banyaknya seperti di Blade lama.
        $this->assertTrue($organisasi[3]['item']->is_group);
        $this->assertCount(5, $organisasi[3]['anak']);
        $this->assertTrue($berita[0]['item']->is_group);
        $this->assertCount(6, $berita[0]['anak']);
        $this->assertTrue($informasi[1]['item']->is_group);
        $this->assertCount(7, $informasi[1]['anak']);

        $this->assertSame('Berita Satker', $berita[0]['item']->labelText());
        $this->assertSame('/informasi-profil', parse_url($organisasi[0]['item']->href(), PHP_URL_PATH));
        $this->assertSame('/satker', parse_url($berita[0]['item']->href(), PHP_URL_PATH));
        $this->assertSame('https://boss.bnn.go.id/', NavbarItem::pohon('layanan')[0]['item']->href());
    }

    public function test_navbar_menampilkan_label_dan_url_hasil_backfill(): void
    {
        $navbar = $this->navbar();

        foreach ([
            'ORGANISASI',
            'Informasi Profil',
            'BNN Provinsi, Kabupaten/Kota dan Balai Rehabilitasi',
            'BERITA',
            'Berita Satker',
            '/satker/bidang-rehabilitasi',
            '/satker/foto',
            'PUBLIKASI',
            '/siaran-pers',
            'LAYANAN',
            'https://perpustakaan.bnn.go.id/id',
            'INFORMASI',
            'Reformasi Birokrasi',
            '/reformasi-birokrasi/zona-integritas',
        ] as $patokan) {
            $this->assertStringContainsString($patokan, $navbar);
        }
    }

    public function test_kategori_baru_dari_penulis_masuk_sidebar_belum_navbar(): void
    {
        $response = $this->actingAs($this->penulis())
            ->postJson(route('author.articles.kategori.store'), ['nama' => 'Pengembangan Kompetensi'])
            ->assertStatus(200);

        $kategori = Category::where('slug', 'pengembangan-kompetensi')->firstOrFail();
        $baris = NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)
            ->where('source_id', $kategori->id)
            ->firstOrFail();

        $this->assertSame($kategori->id, $response->json('kategori.nilai'));
        $this->assertNull($baris->menu);
        $this->assertNull($baris->parent_id);
        $this->assertStringNotContainsString('Pengembangan Kompetensi', $this->navbar());

        // Builder memunculkan pilnya di kartu "Menu yang tersedia", bukan di dalam kotak menu.
        $halaman = $this->actingAs($this->editor())->get(route('editor.menu.index'))
            ->assertStatus(200)
            ->getContent();

        $pool = substr($halaman, strpos($halaman, 'menu-drop-box--pool'));

        $this->assertStringContainsString('Pengembangan Kompetensi', $pool);
    }

    public function test_kategori_baru_tampil_di_flyout_setelah_editor_memindahkannya(): void
    {
        $this->actingAs($this->penulis())
            ->postJson(route('author.articles.kategori.store'), ['nama' => 'Pengembangan Kompetensi'])
            ->assertStatus(200);

        $kategori = Category::where('slug', 'pengembangan-kompetensi')->firstOrFail();
        $baris = NavbarItem::where('source', NavbarItem::SUMBER_KATEGORI)->where('source_id', $kategori->id)->firstOrFail();
        $grup = $this->barisKategori('berita-satker');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => $this->susunan([], [], [$grup->id => [$baris->id]]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHas('success');

        $baris->refresh();

        $this->assertSame('berita', $baris->menu);
        $this->assertSame($grup->id, $baris->parent_id);
        $this->assertSame(7, $baris->urutan, 'Pil baru mendarat di akhir flyout Berita Satker.');
        $this->assertStringContainsString('Pengembangan Kompetensi', $this->navbar());
        $this->assertStringContainsString('/satker/pengembangan-kompetensi', $this->navbar());
    }

    public function test_item_yang_dikembalikan_ke_sidebar_hilang_dari_navbar(): void
    {
        $video = $this->barisHalaman('berita-video', 'Video');

        $this->assertStringContainsString('/satker/video', $this->navbar());

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => $this->susunan([], [$video->id]),
        ])->assertRedirect(route('editor.menu.index'));

        $video->refresh();

        $this->assertNull($video->menu);
        $this->assertNull($video->parent_id);
        $this->assertStringNotContainsString('/satker/video', $this->navbar());
    }

    public function test_urutan_dropdown_mengikuti_susunan_yang_disimpan(): void
    {
        $boss = $this->barisTautan('BNN One Stop Service (BOSS)');
        $perpustakaan = $this->barisTautan('Perpustakaan Digital');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'layanan', 'id' => $perpustakaan->id, 'anak' => []],
                ['menu' => 'layanan', 'id' => $boss->id, 'anak' => []],
            ]),
        ])->assertRedirect(route('editor.menu.index'));

        $navbar = $this->navbar();

        $this->assertLessThan(
            strpos($navbar, 'https://boss.bnn.go.id/'),
            strpos($navbar, 'https://perpustakaan.bnn.go.id/id'),
            'Perpustakaan Digital harus berada di depan BOSS sesuai susunan editor.'
        );
    }

    public function test_anak_dalam_grup_tersimpan_dan_tampil_sebagai_dropdown_kedua(): void
    {
        $grup = $this->barisTautan('Satuan Kerja');
        $katim = $this->barisTautan('Katim Bidang Rehabilitasi');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'organisasi', 'id' => $grup->id, 'anak' => [$katim->id]],
            ]),
        ])->assertRedirect(route('editor.menu.index'));

        $katim->refresh();

        $this->assertSame('organisasi', $katim->menu);
        $this->assertSame($grup->id, $katim->parent_id);
        $this->assertSame(1, $katim->urutan);

        $navbar = $this->navbar();

        $this->assertStringContainsString('Katim Bidang Rehabilitasi', $navbar);
        $this->assertStringNotContainsString('Kepala Sub Bagian Umum', $navbar);
    }

    public function test_anak_tanpa_grup_ditolak_tanpa_mengubah_baris(): void
    {
        $foto = $this->barisHalaman('berita-foto', 'Foto');
        $urutanSemula = $foto->urutan;

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'berita', 'id' => $foto->id, 'anak' => [$this->barisHalaman('berita-video', 'Video')->id]],
            ]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHasErrors('struktur');

        $this->assertSame('berita', $foto->refresh()->menu);
        $this->assertSame($urutanSemula, $foto->urutan);
        $this->assertSame('berita', $this->barisHalaman('berita-video', 'Video')->refresh()->menu);
    }

    public function test_grup_masuk_grup_ditolak(): void
    {
        $grupSatuanKerja = $this->barisTautan('Satuan Kerja');
        $grupBirokrasi = $this->barisTautan('Reformasi Birokrasi');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'informasi', 'id' => $grupBirokrasi->id, 'anak' => [$grupSatuanKerja->id]],
            ]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHasErrors('struktur');

        $this->assertStringContainsString('Kepala Sub Bagian Umum', $this->navbar());
    }

    public function test_menu_yang_bukan_menu_navbar_ditolak(): void
    {
        $ppid = $this->barisTautan('Informasi Publik (PPID)');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'beranda-berita', 'id' => $ppid->id, 'anak' => []],
            ]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHasErrors('struktur');

        $this->assertSame('informasi', $ppid->refresh()->menu);
    }

    public function test_menu_tautan_langsung_seperti_beranda_tidak_bisa_diisi(): void
    {
        $ppid = $this->barisTautan('Informasi Publik (PPID)');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'beranda', 'id' => $ppid->id, 'anak' => []],
            ]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHasErrors('struktur');

        $this->assertSame('informasi', $ppid->refresh()->menu);
    }

    public function test_item_hilang_atau_duplikat_ditolak(): void
    {
        $ppid = $this->barisTautan('Informasi Publik (PPID)');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'informasi', 'id' => 99999, 'anak' => []],
            ]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHasErrors('struktur');

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [
            'struktur' => json_encode([
                ['menu' => 'informasi', 'id' => $ppid->id, 'anak' => []],
                ['menu' => 'layanan', 'id' => $ppid->id, 'anak' => []],
            ]),
        ])->assertRedirect(route('editor.menu.index'))->assertSessionHasErrors('struktur');

        $this->assertSame('informasi', $ppid->refresh()->menu);
    }

    public function test_struktur_tidak_terbaca_ditolak(): void
    {
        $this->actingAs($this->editor())->post(route('editor.menu.update'), ['struktur' => 'bukan json'])
            ->assertRedirect(route('editor.menu.index'))
            ->assertSessionHasErrors('struktur');

        // Kiriman tanpa field sama sekali diarahkan Laravel ke halaman asal, jadi halaman builder
        // dibuka dulu supaya "asal" itu ada.
        $this->actingAs($this->editor())->get(route('editor.menu.index'));

        $this->actingAs($this->editor())->post(route('editor.menu.update'), [])
            ->assertRedirect(route('editor.menu.index'))
            ->assertSessionHasErrors('struktur');
    }

    public function test_kategori_nonaktif_masih_disimpan_tetapi_tidak_tampil(): void
    {
        $kategori = Category::where('slug', 'berita-kegiatan')->firstOrFail();
        $baris = $this->barisKategori('berita-kegiatan');

        $this->assertStringContainsString('/satker/kegiatan', $this->navbar());

        $kategori->update(['is_active' => false]);

        $navbar = $this->navbar();

        $this->assertStringNotContainsString('/satker/kegiatan', $navbar);
        $this->assertSame('berita', $baris->refresh()->menu, 'Pilihan editor tidak boleh ikut terhapus.');

        // Builder tetap memperlihatkan pilnya, dengan penanda bahwa kategorinya mati.
        $this->actingAs($this->editor())->get(route('editor.menu.index'))
            ->assertStatus(200)
            ->assertSee('Berita Kegiatan')
            ->assertSee('is-off', false);
    }

    public function test_halaman_pengaturan_menu_memuat_kotak_per_menu_dan_kartu_pool(): void
    {
        $response = $this->actingAs($this->editor())->get(route('editor.menu.index'));

        $response->assertStatus(200);

        $halaman = $response->getContent();

        foreach (['organisasi', 'berita', 'publikasi', 'kontak', 'layanan', 'informasi'] as $kunci) {
            $this->assertStringContainsString('data-menu="' . $kunci . '"', $halaman);
        }

        // BERANDA hanya tautan kembali ke halaman utama, jadi tidak muncul di builder sama sekali.
        $this->assertStringNotContainsString('data-menu="beranda"', $halaman);
        $this->assertStringNotContainsString('menu-builder-menu-nama">BERANDA', $halaman);
        $this->assertStringContainsString('6 menu', $halaman);

        $this->assertStringContainsString('Menu yang tersedia', $halaman);
        $this->assertStringContainsString('id="menuStruktur"', $halaman);
        $this->assertStringContainsString('Simpan Pengaturan Menu', $halaman);

        // Enam kotak menu + satu kotak pool, dan dua kartu yang masing-masing punya scrollpad.
        $this->assertSame(7, substr_count($halaman, 'data-menu="'));
        $this->assertSame(2, substr_count($halaman, 'menu-builder-scrollpad'));
        $this->assertSame(2, substr_count($halaman, 'menu-builder-card-judul'));
    }

    public function test_penulis_tidak_mengelola_pengaturan_menu(): void
    {
        $ppid = $this->barisTautan('Informasi Publik (PPID)');

        $this->actingAs($this->penulis())->post(route('editor.menu.update'), [
            'struktur' => json_encode([]),
        ])->assertRedirect(route('author.dashboard'));

        $this->assertSame('informasi', $ppid->refresh()->menu);
    }
}
