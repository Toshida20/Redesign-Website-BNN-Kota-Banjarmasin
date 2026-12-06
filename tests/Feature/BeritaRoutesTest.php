<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    protected function buatBerita(string $judul, Category $kategori, string $publishedAt): Article
    {
        $article = Article::create([
            'user_id' => User::where('role_id', 4)->value('id') ?? 1,
            'title' => $judul,
            'slug' => 'berita-' . strtolower(str_replace(' ', '-', $judul)),
            'excerpt' => 'Ringkasan ' . $judul,
            'content' => '<p>Isi ' . $judul . '</p>',
            'status' => 'published',
            'published_at' => $publishedAt,
        ]);

        $article->categories()->sync([$kategori->id]);

        return $article;
    }

    public function test_kategori_satker_menampilkan_berita_dari_database(): void
    {
        $response = $this->get('/satker/utama');

        $response->assertStatus(200);
        $response->assertSee('Berita Utama');
        $response->assertSee('PERANG LAWAN MODUS BARU');
        $response->assertDontSee('GELAR OPERASI GABUNGAN');
    }

    public function test_kategori_satker_yang_belum_ada_beritanya(): void
    {
        $response = $this->get('/satker/bidang-sub-bagian-umum');

        $response->assertStatus(200);
        $response->assertSee('Bidang Sub Bagian Umum');
        $response->assertSee('Belum Ada Berita');
    }

    public function test_label_dropdown_berita_memakai_nama_bidang(): void
    {
        $html = $this->get('/')->getContent();

        $awal = strpos($html, 'Berita Satker');
        $this->assertNotFalse($awal, 'Submenu Berita Satker tidak ditemukan pada navbar.');

        $submenu = substr($html, $awal, strpos($html, '</div>', $awal) - $awal);

        foreach (['Bidang Sub Bagian Umum', 'Bidang Pencegahan dan Pemberdayaan Masyarakat', 'Bidang Rehabilitasi', 'Bidang Pemberantasan'] as $label) {
            $this->assertStringContainsString($label, $submenu);
        }

        $this->assertStringNotContainsString('Kassubag', $submenu);
        $this->assertStringNotContainsString('Katim', $submenu);
    }

    public function test_kategori_satker_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/satker/tidak-ada')->assertStatus(404);
    }

    public function test_detail_berita_memuat_isi_penulis_dan_tanggal(): void
    {
        $article = Article::first();

        $response = $this->get('/satker/utama/' . $article->slug);

        $response->assertStatus(200);
        $response->assertSee($article->title);
        $response->assertSee('Oleh');
        $response->assertSee('20 Oktober 2026');
        $response->assertSee('berhasil mengungkap dan memusnahkan 4.364 vape narkotika');
    }

    public function test_detail_berita_menaikkan_jumlah_dibaca(): void
    {
        $article = Article::first();
        $sebelum = $article->views_count;

        $this->get('/satker/utama/' . $article->slug);

        $this->assertSame($sebelum + 1, $article->fresh()->views_count);
    }

    public function test_detail_berita_dari_kategori_lain_menghasilkan_404(): void
    {
        $articleKegiatan = Article::whereHas('categories', fn ($q) => $q->where('slug', 'berita-kegiatan'))->first();

        $this->get('/satker/utama/' . $articleKegiatan->slug)->assertStatus(404);
    }

    public function test_detail_berita_dengan_slug_palsu_menghasilkan_404(): void
    {
        $this->get('/satker/utama/berita-tidak-ada')->assertStatus(404);
    }

    public function test_sidebar_menampilkan_terkini_dan_populer(): void
    {
        $article = Article::first();

        $response = $this->get('/satker/utama/' . $article->slug);

        $response->assertStatus(200);
        $response->assertSee('Terkini');
        $response->assertSee('Populer');
        $response->assertSee('GELAR OPERASI GABUNGAN');
    }

    public function test_kotak_kiri_untuk_berita_terdahulu_dan_kanan_untuk_berita_berikutnya(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();
        $terdahulu = $this->buatBerita('KOTAK TERDAHULU', $kategori, '2026-12-01 10:00:00');
        $dibaca = $this->buatBerita('KOTAK DIBACA', $kategori, '2026-12-02 10:00:00');
        $berikutnya = $this->buatBerita('KOTAK BERIKUTNYA', $kategori, '2026-12-03 10:00:00');

        $kotak = $this->kotakNavigasi($this->get('/satker/utama/' . $dibaca->slug)->getContent());

        $this->assertNotEmpty($kotak, 'Blok dua kotak navigasi berita tidak ter-render.');
        $this->assertLessThan(
            strpos($kotak, 'KOTAK BERIKUTNYA'),
            strpos($kotak, 'KOTAK TERDAHULU'),
            'Kotak kiri harus berisi berita terdahulu.'
        );
        $this->assertStringContainsString('nav-prev', $kotak);
        $this->assertStringContainsString('nav-next', $kotak);
        $this->assertStringContainsString('fa-arrow-left', $kotak);
        $this->assertStringContainsString('fa-arrow-right', $kotak);
        $this->assertSame(2, substr_count($kotak, 'col-md-6'), 'Dua kotak harus berbagi lebar sama rata.');
        $this->assertStringContainsString('/satker/utama/' . $terdahulu->slug, $kotak);
        $this->assertStringContainsString('/satker/utama/' . $berikutnya->slug, $kotak);
    }

    public function test_hanya_satu_kotak_bila_belum_ada_berita_di_sisi_tersebut(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();
        $this->buatBerita('KOTAK LAMA', $kategori, '2026-12-09 10:00:00');
        $terbaru = $this->buatBerita('KOTAK PALING BARU', $kategori, '2026-12-10 10:00:00');

        $kotak = $this->kotakNavigasi($this->get('/satker/utama/' . $terbaru->slug)->getContent());

        $this->assertStringContainsString('nav-prev', $kotak);
        $this->assertStringNotContainsString('nav-next', $kotak);
        $this->assertSame(1, substr_count($kotak, 'navigasi-thumb'));

        // Kotak tunggal dilebarkan memenuhi kontainer sehingga posisinya di tengah
        $this->assertStringContainsString('col-12', $kotak);
        $this->assertStringNotContainsString('col-md-6', $kotak);
    }

    public function test_kotak_navigasi_mengutamakan_berita_sekategori(): void
    {
        $utama = Category::where('slug', 'berita-utama')->first();
        $kegiatan = Category::where('slug', 'berita-kegiatan')->first();

        $this->buatBerita('SEKATEGORI JAUH', $utama, '2026-11-20 10:00:00');
        $this->buatBerita('LINTAS KATEGORI DEKAT', $kegiatan, '2026-11-30 10:00:00');
        $dibaca = $this->buatBerita('BERITA YANG DIBACA', $utama, '2026-12-01 10:00:00');

        $kotak = $this->kotakNavigasi($this->get('/satker/utama/' . $dibaca->slug)->getContent());

        // Berita kegiatan lebih dekat secara waktu, tetapi berita sekategori tetap menang
        $this->assertStringContainsString('SEKATEGORI JAUH', $kotak);
        $this->assertStringNotContainsString('LINTAS KATEGORI DEKAT', $kotak);
    }

    public function test_kotak_navigasi_jatuh_ke_semua_berita_bila_kategori_hanya_punya_satu_berita(): void
    {
        $rehab = Category::firstOrCreate(
            ['slug' => 'bidang-rehabilitasi'],
            ['name' => 'Bidang Rehabilitasi', 'is_active' => true]
        );

        $tunggal = $this->buatBerita('BERITA TUNGGAL REHAB', $rehab, '2026-10-20 10:00:00');

        $kotak = $this->kotakNavigasi($this->get('/satker/bidang-rehabilitasi/' . $tunggal->slug)->getContent());

        $this->assertStringContainsString('PERANG LAWAN MODUS BARU', $kotak);
        $this->assertStringContainsString('GELAR OPERASI GABUNGAN', $kotak);

        // Tautan kotak mengarah ke kategori milik berita tujuan, bukan kategori yang sedang dibuka
        $this->assertStringContainsString('/satker/utama/', $kotak);
        $this->assertStringContainsString('/satker/kegiatan/', $kotak);
    }

    public function test_judul_navigasi_yang_terlalu_panjang_diperkecil_ukurnya(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();

        $panjang = $this->buatBerita(strtoupper(str_repeat('kata ', 17)), $kategori, '2026-12-01 10:00:00');
        $dibaca = $this->buatBerita('JUDUL YANG DIBACA', $kategori, '2026-12-02 10:00:00');
        $pendek = $this->buatBerita('JUDUL PENDEK SAJA', $kategori, '2026-12-03 10:00:00');

        $kotak = $this->kotakNavigasi($this->get('/satker/utama/' . $dibaca->slug)->getContent());

        $this->assertSame(2, substr_count($kotak, 'col-md-6'));
        $this->assertSame(85, strlen($panjang->title));
        $this->assertStringContainsString('navigasi-title is-panjang', $kotak);
        $this->assertSame(1, substr_count($kotak, 'is-panjang'), 'Judul pendek tidak boleh ikut diperkecil.');
    }

    public function test_judul_navigasi_kotak_tunggal_memakai_ambang_yang_lebih_longgar(): void
    {
        $kategori = Category::where('slug', 'berita-utama')->first();

        // Kotak tunggal hanya muncul bila tidak ada berita berikutnya, jadi berita dibaca paling baru
        $panjang = $this->buatBerita(strtoupper(str_repeat('kata ', 22)), $kategori, '2026-12-01 10:00:00');
        $dibaca = $this->buatBerita('JUDUL PALING BARU', $kategori, '2027-01-05 10:00:00');

        $kotak = $this->kotakNavigasi($this->get('/satker/utama/' . $dibaca->slug)->getContent());

        // Kotak selebar kontainer muat memajang judul sepanjang ini dengan ukuran normal
        $this->assertStringContainsString('col-12', $kotak);
        $this->assertStringNotContainsString('col-md-6', $kotak);
        $this->assertStringContainsString($panjang->title, $kotak);
        $this->assertStringNotContainsString('is-panjang', $kotak);
    }

    public function test_menu_berita_mengarah_ke_kategori_berita_utama(): void
    {
        $beranda = $this->get('/')->getContent();

        $this->assertStringContainsString(
            'href="' . route('berita.satker.utama') . '" class="menu-nav-2',
            $beranda
        );
    }

    protected function kotakNavigasi(string $html): string
    {
        preg_match('/<div class="berita-navigasi">.*?(?=<section class="tanggapan-section")/s', $html, $match);

        return $match[0] ?? '';
    }

    public function test_form_tanggapan_terkunci_untuk_pengunjung_dan_terbuka_untuk_user(): void
    {
        $article = Article::first();
        $url = '/satker/utama/' . $article->slug;

        $halamanPengunjung = $this->get($url)->getContent();

        // Sama seperti menu KONTAK: form disensor (blur) dan tombol kirim tidak dirender sama sekali.
        $this->assertStringContainsString('blurred-overlay', $halamanPengunjung);
        $this->assertStringContainsString('form-blurred', $halamanPengunjung);
        $this->assertStringNotContainsString('button-kirim', $halamanPengunjung);

        $halamanUser = $this->actingAs($this->buatUserPublik())->get($url)->getContent();

        $this->assertStringNotContainsString('blurred-overlay', $halamanUser);
        $this->assertStringNotContainsString('form-blurred', $halamanUser);
        preg_match('/<button[^>]*class="button-kirim"[^>]*>/', $halamanUser, $tombolUser);
        $this->assertNotEmpty($tombolUser, 'Tombol kirim tidak ter-render untuk user yang sudah masuk.');
        $this->assertDoesNotMatchRegularExpression('/disabled/', $tombolUser[0]);
    }

    public function test_pengunjung_belum_login_diarahkan_ke_halaman_masuk(): void
    {
        $article = Article::first();
        $jumlahSebelum = Comment::count();

        $response = $this->post('/satker/utama/' . $article->slug . '/tanggapan', [
            'body' => 'Tanggapan dari pengunjung yang belum punya akun.',
        ]);

        $response->assertRedirect('/login');
        $this->assertSame($jumlahSebelum, Comment::count(), 'Tanggapan pengunjung tanpa akun tidak boleh tersimpan.');
    }

    public function test_user_login_mengirim_tanggapan_dengan_status_menunggu(): void
    {
        $user = $this->buatUserPublik();
        $article = Article::first();

        $response = $this->actingAs($user)->post(
            '/satker/utama/' . $article->slug . '/tanggapan',
            ['body' => 'Tanggapan perlu persetujuan admin.']
        );

        $response->assertRedirect();

        $komentar = Comment::latest('id')->first();
        $this->assertSame($user->id, $komentar->user_id);
        $this->assertSame($article->id, $komentar->article_id);
        $this->assertFalse((bool) $komentar->is_approved);
        $this->assertSame(Comment::PERMISSION_PENDING, $komentar->permission_status);
    }

    public function test_tanggapan_belum_disetujui_hanya_tampil_untuk_penulisnya(): void
    {
        $user = $this->buatUserPublik();
        $article = Article::first();

        $komentar = Comment::create([
            'user_id' => $user->id,
            'article_id' => $article->id,
            'body' => 'Tanggapan masih menunggu persetujuan.',
            'is_approved' => false,
        ]);

        $guest = $this->get('/satker/utama/' . $article->slug);
        $guest->assertStatus(200);
        $guest->assertDontSee($komentar->body);

        $owner = $this->actingAs($user)->get('/satker/utama/' . $article->slug);
        $owner->assertStatus(200);
        $owner->assertSee($komentar->body);
        $owner->assertSee('Menunggu persetujuan admin');
    }

    public function test_admin_menyetujui_tanggapan_lalu_tampil_di_publik(): void
    {
        $user = $this->buatUserPublik();
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();

        $this->actingAs($user)->post(
            '/satker/utama/' . $article->slug . '/tanggapan',
            ['body' => 'Tanggapan sudah disetujui admin.']
        );

        $komentar = Comment::latest('id')->first();

        $this->actingAs($admin)->patch('/admin/statistik/tanggapan/' . $komentar->id . '/terima');

        $segar = $komentar->fresh();
        $this->assertTrue((bool) $segar->is_approved);
        $this->assertSame(Comment::PERMISSION_ACCEPTED, $segar->permission_status);

        // Sesi "lihat" staf menyembunyikan bagian tanggapan, jadi klaim "tampil di publik" diuji sebagai tamu.
        auth()->logout();

        $response = $this->get('/satker/utama/' . $article->slug);
        $response->assertSee('Tanggapan sudah disetujui admin.');
    }

    public function test_admin_menolak_tanggapan_sehingga_tersembunyi(): void
    {
        $user = $this->buatUserPublik();
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();

        $komentar = Comment::create([
            'user_id' => $user->id,
            'article_id' => $article->id,
            'body' => 'Tanggapan khusus untuk uji penolakan izin.',
            'is_approved' => true,
            'permission_status' => Comment::PERMISSION_ACCEPTED,
        ]);

        $this->actingAs($admin)->patch('/admin/statistik/tanggapan/' . $komentar->id . '/tolak');

        $segar = $komentar->fresh();
        $this->assertFalse((bool) $segar->is_approved);
        $this->assertSame(Comment::PERMISSION_REJECTED, $segar->permission_status);

        $response = $this->get('/satker/utama/' . $article->slug);
        $response->assertDontSee($komentar->body);
    }

    public function test_tanggapan_kosong_ditolak(): void
    {
        $user = $this->buatUserPublik();
        $article = Article::first();

        $response = $this->actingAs($user)->post(
            '/satker/utama/' . $article->slug . '/tanggapan',
            ['body' => 'ab']
        );

        $response->assertSessionHasErrors('body');
    }

    public function test_notifikasi_tanggapan_tampil_sebagai_kotak_di_bawah_navbar(): void
    {
        $user = $this->buatUserPublik();
        $url = '/satker/utama/' . Article::first()->slug;

        $sukses = $this->actingAs($user)->followingRedirects()
            ->post($url . '/tanggapan', ['body' => 'Tanggapan untuk menguji notifikasi.'])
            ->getContent();

        $this->assertStringContainsString('id="notifFlashLayer"', $sukses);
        $this->assertStringContainsString('notif-flash notif-sukses', $sukses);
        $this->assertStringContainsString('Tanggapan Anda terkirim', $sukses);
        $this->assertStringContainsString('notif-flash-stack', $sukses);
        $this->assertStringNotContainsString('class="alert alert-success', $sukses);

        $gagal = $this->actingAs($user)->followingRedirects()
            ->post($url . '/tanggapan', ['body' => 'ab'])
            ->getContent();

        $this->assertStringContainsString('notif-flash notif-gagal', $gagal);

        // Perilaku tutup (klik & otomatis lima detik) kini hidup di app.js karena dipakai juga oleh AJAX
        $skrip = file_get_contents(base_path('resources/js/app.js'));

        $this->assertStringContainsString("kotak.addEventListener('click'", $skrip);
        $this->assertStringContainsString('window.tampilkanNotifikasi', $skrip);
    }

    public function test_tanggapan_lewat_json_tanpa_pindah_halaman(): void
    {
        $user = $this->buatUserPublik();
        $article = Article::first();
        $url = '/satker/utama/' . $article->slug;

        // Yang tampil untuk penulis = yang sudah disetujui + miliknya sendiri yang masih menunggu
        $setuju = Comment::where('article_id', $article->id)->where('is_approved', true)->count();

        $response = $this->actingAs($user)
            ->postJson($url . '/tanggapan', ['body' => 'Tanggapan lewat AJAX.'])
            ->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('jumlah', $setuju + 1);

        $content = $response->getContent();

        // Tidak ada redirect, jadi URL halaman tidak berubah dan tidak ada fragment #tanggapan
        $this->assertStringNotContainsString('#tanggapan', $content);
        $this->assertStringContainsString('Tanggapan lewat AJAX.', $response->json('tanggapan'));
        $this->assertStringContainsString('Menunggu persetujuan admin', $response->json('tanggapan'));

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'body' => 'Tanggapan lewat AJAX.',
        ]);
    }

    public function test_tanggapan_json_kosong_mengembalikan_pesan_validasi(): void
    {
        $user = $this->buatUserPublik();
        $url = '/satker/utama/' . Article::first()->slug;

        $this->actingAs($user)
            ->postJson($url . '/tanggapan', ['body' => 'ab'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('body');
    }

    public function test_tanggapan_hanya_bisa_dikirim_ke_berita_published(): void
    {
        $user = $this->buatUserPublik();
        $draft = Article::create([
            'user_id' => $user->id,
            'title' => 'Berita masih draft',
            'slug' => 'berita-masih-draft',
            'content' => '<p>Draf.</p>',
            'status' => 'draft',
        ]);
        $draft->categories()->sync([Category::where('slug', 'berita-utama')->first()->id]);

        $this->actingAs($user)
            ->post('/satker/utama/' . $draft->slug . '/tanggapan', ['body' => 'Tidak seharusnya bisa.'])
            ->assertStatus(404);
    }

    public function test_alias_lama_redirect_ke_rute_satker(): void
    {
        $this->get('/berita-utama')->assertRedirect(route('berita.satker.utama'));
        $this->get('/berita-kegiatan')->assertRedirect(route('berita.satker.kegiatan'));
    }

    public function test_url_lama_kategori_berita_mengarah_permanen_ke_jalur_tanpa_berita(): void
    {
        $slug = Article::where('status', 'published')->value('slug');

        foreach (['utama', 'kegiatan', 'kasubbag-umum', 'dayamas', 'rehab', 'berantas'] as $satker) {
            $jalur = '/' . \App\Http\Controllers\BeritaController::basePath($satker);

            $this->get('/berita/satker/' . $satker)
                ->assertStatus(301)
                ->assertRedirect($jalur);

            $this->get('/berita/satker/' . $satker . '/' . $slug)
                ->assertStatus(301)
                ->assertRedirect($jalur . '/' . $slug);
        }
    }

    public function test_kategori_tidak_dikenal_di_jalur_baru_menghasilkan_404(): void
    {
        $this->get('/satker/tidak-ada')->assertStatus(404);
        $this->get('/satker/tidak-ada/berita-tidak-ada')->assertStatus(404);
    }

    public function test_url_kategori_bidang_memakai_slug_kategorinya(): void
    {
        $bidang = [
            'kasubbag-umum' => 'bidang-sub-bagian-umum',
            'dayamas' => 'bidang-pencegahan-dan-pemberdayaan-masyarakat',
            'rehab' => 'bidang-rehabilitasi',
            'berantas' => 'bidang-pemberantasan',
        ];

        foreach ($bidang as $kunci => $jalur) {
            $this->get('/satker/' . $jalur)->assertStatus(200);
            $this->assertStringContainsString('/satker/' . $jalur, $this->get('/')->getContent());
        }
    }

    public function test_url_bidang_bentuk_pendek_tidak_lagi_dikenal(): void
    {
        foreach (['kasubbag-umum', 'dayamas', 'rehab', 'berantas'] as $kunci) {
            $this->get('/satker/' . $kunci)->assertStatus(404);
        }
    }

    public function test_url_lama_dengan_ejaan_salah_kassubag_dialihkan(): void
    {
        $slug = Article::where('status', 'published')->value('slug');

        $this->get('/berita/satker/kassubag-umum')
            ->assertStatus(301)
            ->assertRedirect('/satker/bidang-sub-bagian-umum');

        $this->get('/berita/satker/kassubag-umum/' . $slug)
            ->assertStatus(301)
            ->assertRedirect('/satker/bidang-sub-bagian-umum/' . $slug);

        // Ejaan salah tidak lagi menjadi jalur URL baru.
        $this->get('/satker/kassubag-umum')->assertStatus(404);
    }

    protected function buatUserPublik(): User
    {
        $role = Role::firstOrCreate(['name' => 'user']);

        return User::create([
            'role_id' => $role->id,
            'name' => 'Masyarakat Pemerhati',
            'email' => 'masyarakat@example.test',
            'password' => 'rahasia123',
        ]);
    }
}
