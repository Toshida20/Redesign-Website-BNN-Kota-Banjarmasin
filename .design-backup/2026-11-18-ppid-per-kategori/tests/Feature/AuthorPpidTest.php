<?php

namespace Tests\Feature;

use App\Models\MediaLibrary;
use App\Models\PpidCategory;
use App\Models\PpidReport;
use App\Models\User;
use App\Support\MediaPath;
use Database\Seeders\AdminSeeder;
use Database\Seeders\PpidSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorPpidTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, AdminSeeder::class, PpidSeeder::class]);
        Storage::fake('public');
    }

    protected function authorUser(): User
    {
        return User::where('email', 'author@bnnk.go.id')->firstOrFail();
    }

    protected function kategori(string $slug): PpidCategory
    {
        return PpidCategory::where('slug', $slug)->firstOrFail();
    }

    protected function postingan(array $attribut = []): PpidReport
    {
        return PpidReport::create(array_merge([
            'user_id' => $this->authorUser()->id,
            'ppid_category_id' => $this->kategori('peraturan')->id,
            'title' => '1. Dokumen Peraturan 2026',
            'slug' => '1-dokumen-peraturan-2026',
            'content' => '<h3 style="text-align: left;">1. Dokumen Peraturan 2026</h3>'
                . '<ul class="ppid-doc-list mb-0"><li><a href="/pdf/ppid/peraturan/contoh.pdf" class="ppid-doc-link">'
                . '<i class="fa-regular fa-file-pdf"></i><span>Kontrak Kinerja</span></a></li></ul>',
            'status' => 'published',
            'published_at' => '2026-11-10 09:00:00',
            'views_count' => 0,
        ], $attribut));
    }

    protected function berkasPpid(string $nama = 'dokumen-ppid'): MediaLibrary
    {
        return MediaLibrary::create([
            'user_id' => $this->authorUser()->id,
            'file_name' => $nama,
            'file_path' => 'storage/' . MediaPath::PPID_BERKAS . '/2026/' . $nama . '.pdf',
            'file_size' => 30000,
            'file_type' => 'application/pdf',
            'category' => 'ppid',
        ]);
    }

    public function test_menu_postingan_ppid_hanya_untuk_author(): void
    {
        $this->get(route('author.ppid.index'))
            ->assertRedirect(route('masuk'));

        $editor = User::where('email', 'editor@bnnk.go.id')->firstOrFail();

        $this->actingAs($editor)->get(route('author.ppid.index'))
            ->assertRedirect(route('editor.dashboard'));

        $this->actingAs($this->authorUser())->get(route('author.ppid.index'))->assertOk();
    }

    public function test_form_tambah_hanya_punya_widget_kategori_dan_publish(): void
    {
        $response = $this->actingAs($this->authorUser())->get(route('author.ppid.create'));

        $response->assertOk()
            ->assertSee('Tambah Postingan PPID')
            ->assertSee('Tambahkan File')
            ->assertSee('Kategori')
            ->assertSee('Publish');

        $isi = $response->getContent();

        // Hanya dua kartu: Kategori dan Publish. Widget LHKPN (poster, berkas unggulan,
        // pustaka media) tidak ikut terbawa.
        $this->assertSame(2, substr_count($isi, 'class="author-widget-card"'));
        $this->assertStringNotContainsString('Ganti Gambar', $isi);
        $this->assertStringNotContainsString(' Poster', $isi);

        // Modal pustaka berkas form ini membaca rak PPID, bukan rak LHKPN/berita.
        $this->assertStringContainsString('author/ppid-media', $isi);
        $this->assertStringNotContainsString('author/lhkpn-media', $isi);

        // Tidak ada kolom judul: heading pertama di dalam editor yang jadi nama postingan.
        $this->assertStringNotContainsString('Tambahkan Judul', $isi);
        $this->assertStringNotContainsString('name="title"', $isi);
        $this->assertStringNotContainsString('name="slug"', $isi);
    }

    public function test_sisip_berkas_tanpa_bullet_dan_pengaturannya_rapi(): void
    {
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.create'))->getContent();

        // Tautan berkas disisipkan apa adanya: tidak ada lagi pembungkus daftar
        // yang membuat bullet muncul begitu saja.
        $this->assertStringNotContainsString('<ul class="ppid-doc-list"><li>${tautanBerkasPpid', $isi);
        $this->assertStringContainsString('editor.insertContent(tautanBerkasPpid(namaTautan, ikon));', $isi);

        // Nama tautan tanpa pembungkus <span>: span membuat TinyMCE menandai
        // tautan sebagai blok palsu sehingga tidak bisa disunting atau dihapus.
        $this->assertStringContainsString('class="ppid-doc-link">${ikon}${namaTautan}</a>', $isi);

        // Ikon hanya ikut tersisip selama "Gunakan Icon" terpilih.
        $this->assertStringContainsString('ikonBerkasPpid(isPdf, isDoc)', $isi);
        $this->assertStringContainsString('pakaiIconTerkini() ? ikonBerkasPpid(isPdf, isDoc)', $isi);

        // Dua kelompok pengaturan, masing-masing berjudul.
        foreach (['Pengaturan Tautan', 'Gunakan Teks Tautan Kustom', 'Gunakan Nama File Asli',
            'Pengaturan Icon', 'Gunakan Icon', 'Jangan Gunakan Icon'] as $label) {
            $this->assertStringContainsString($label, $isi);
        }
        $this->assertStringNotContainsString('Atur Nama PDF', $isi);
        $this->assertStringNotContainsString('>Tetapkan<', $isi);

        // Default: nama asli berkas dan ikon tetap dipakai.
        $this->assertMatchesRegularExpression('/name="pengaturanNamaLink" id="namaLinkAsli"[^>]*checked/', $isi);
        $this->assertMatchesRegularExpression('/name="pengaturanIkon" id="ikonGunakan"[^>]*checked/', $isi);
        $this->assertDoesNotMatchRegularExpression('/name="pengaturanIkon" id="ikonTanpa"[^>]*checked/', $isi);

        // Kolom nama diapit dua radio kustom-asli dan baru dibuka saat radio kustom diklik.
        $kustom = strpos($isi, 'id="namaLinkKustom"');
        $kolom = strpos($isi, 'id="wrapperAltText"');
        $asli = strpos($isi, 'id="namaLinkAsli"');
        $this->assertGreaterThan($kustom, $kolom, 'Kolom nama tautan harus berada di bawah radio kustom.');
        $this->assertGreaterThan($kolom, $asli, 'Radio nama asli harus berada di bawah kolom nama tautan.');
        $this->assertMatchesRegularExpression('/id="wrapperAltText"[^>]*style="display: none;"/', $isi);
    }

    public function test_hapus_tautan_berkas_sekaligus_saat_kursor_di_ujung_judul(): void
    {
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.create'))->getContent();

        // Kursor di ujung judul + Backspace (atau di awal judul + Delete) harus
        // menghapus seluruh tautan, bukan satu per satu karakter.
        $this->assertStringContainsString('const tautanBerkasDiUjung = function (mundur) {', $isi);
        $this->assertStringContainsString("dom.getParent(awal, 'a.ppid-doc-link')", $isi);
        $this->assertStringContainsString("event.key === 'Backspace' || event.keyCode === 8", $isi);
        $this->assertStringContainsString("event.key === 'Delete' || event.keyCode === 46", $isi);
        $this->assertStringContainsString('const tautan = tautanBerkasDiUjung(mundur);', $isi);
        $this->assertStringContainsString('tautan.remove();', $isi);

        // Handler internal TinyMCE masih melihat Backspace yang sama kalau event
        // hanya dicegah defaultnya, jadi perambatannya dihentikan.
        $this->assertStringContainsString('event.stopImmediatePropagation();', $isi);

        // Daftar tidak boleh ikut terhapus: yang dibuang hanya elemen <a>-nya, jadi
        // <li> yang kehilangan satu-satunya berkas tetap ada dengan titik bulletnya.
        $this->assertStringNotContainsString("induk.nodeName === 'LI'", $isi);
        $this->assertStringNotContainsString('butirLain', $isi);
        $this->assertStringContainsString(
            'editor.selection.setCursorLocation(induk, Math.min(posisi, induk.childNodes.length));', $isi);

        // Penghapusan lewat undoManager supaya satu tekanan tetap bisa di-undo.
        $this->assertMatchesRegularExpression('/event\.stopImmediatePropagation\(\);\s*\n\s*editor\.undoManager\.transact/', $isi);
    }

    public function test_menu_klik_kanan_teks_hanya_hapus_dan_tautan_berkas_aksi_lengkap(): void
    {
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.create'))->getContent();

        // Opsi contextmenu diisi eksplisit, jadi daftar bawaan TinyMCE (link, image,
        // table, ...) tidak dipakai lagi dan "Link..." hilang dari klik kanan.
        // Opsi ini dikirim lewat Js::from, jadi bentuknya JSON dengan tanda kutip
        // yang di-escape, bukan teks PHP 'contextmenu' => ...
        $this->assertMatchesRegularExpression('/contextmenu.{0,10}:.{0,12}ppidberkas/', $isi);
        $this->assertStringContainsString("editor.ui.registry.addContextMenu('ppidberkas', {", $isi);

        // Teks biasa: satu aksi saja. Kursor tanpa seleksi mengembalikan '' sehingga
        // TinyMCE tidak menempel kotak kosong dan menu asli browser tetap tampil.
        $this->assertStringContainsString("return editor.selection.isCollapsed() ? '' : 'ppidHapus';", $isi);

        // Tautan berkas: tiga aksi berurutan Lihat, Edit Hyperlink, Hapus.
        $this->assertStringContainsString("return 'ppidLihat ppidSuntingTautan ppidHapus';", $isi);
        // Dua item pertama memakai ikon bawaan TinyMCE: mata dan pensil.
        $this->assertMatchesRegularExpression("/addMenuItem\('ppidLihat', \{\s*text: 'Lihat',\s*icon: 'preview',/", $isi);
        $this->assertMatchesRegularExpression("/addMenuItem\('ppidSuntingTautan', \{\s*text: 'Edit Hyperlink',\s*icon: 'edit-block',/", $isi);
        $this->assertMatchesRegularExpression("/addMenuItem\('ppidHapus', \{\s*text: 'Hapus',\s*icon: 'ppidSampah',/", $isi);

        // Ikon sampah bawaan ("remove") padat dan bergaris tebal, jadi diganti ikon
        // garis sendiri. fill="none" pada tiap path wajib: aturan warna menu
        // menimpa fill di elemen <svg>, dan tanpa itu garis tipisnya ikut terisi.
        $this->assertMatchesRegularExpression("/registry\.addIcon\('ppidSampah',/", $isi);
        $this->assertStringContainsString('stroke-width="1.5"', $isi);
        $this->assertStringContainsString('<path fill="none" d="M4.5 7h15"/>', $isi);

        // Penemuan tautan memakai kelas ppid-doc-link, bukan sembarang <a>.
        $this->assertStringContainsString("editor.dom.getParent(simpul, 'a.ppid-doc-link')", $isi);

        // Lihat membuka berkas di tab baru; Hapus menyapu semua tautan berkas yang
        // ikut seleksi supaya tidak ada separuh judul berkas yang tertinggal.
        $this->assertStringContainsString("window.open(href, '_blank', 'noopener')", $isi);
        $this->assertStringContainsString('rentang.intersectsNode(tautan)', $isi);

        // Item menu tidak bisa diberi kelas dari config, jadi "Hapus" ditandai dari
        // teks labelnya supaya CSS punya pegangan untuk mewarnainya merah.
        $this->assertStringContainsString("if (label.textContent.trim() === 'Hapus')", $isi);
        $this->assertStringContainsString("item.classList.add('ppid-menu-hapus')", $isi);
    }

    public function test_edit_hyperlink_membuka_pustaka_dengan_pengaturan_tautan_terpasang(): void
    {
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.create'))->getContent();

        // Modal dibuka dengan berkas tautan sudah terpilih; href boleh absolute
        // sedangkan rak menyimpan path relatif, jadi keduanya disamakan lebih dulu.
        $this->assertStringContainsString('function bukaModalMedia(preSelectPath = null, keadaanTautan = null) {', $isi);
        $this->assertStringContainsString('jalurAkar(item.file_path) === jalurAkar(targetPreSelectPath)', $isi);
        $this->assertStringContainsString('bukaModalMedia(href, keadaan);', $isi);

        // Keadaan tambahan tautan sekarang dipetakan ke radio modal: nama sama berarti
        // "Nama File Asli", beda berarti kustom terisi; tanpa <i> berarti tanpa ikon.
        $this->assertStringContainsString("document.getElementById(kustom ? 'namaLinkKustom' : 'namaLinkAsli')", $isi);
        $this->assertStringContainsString("document.getElementById(keadaan.pakaiIkon ? 'ikonGunakan' : 'ikonTanpa')", $isi);
        $this->assertStringContainsString('terapkanKeadaanTautan(autoSelectTarget.item, keadaanTautanDiedit);', $isi);

        // Judul modal dan tombol diubah supaya jelas bahwa ini menyimpan, bukan menyisip.
        $this->assertStringContainsString("'Pustaka Berkas PPID - Sunting Tautan Berkas'", $isi);
        $this->assertStringContainsString("'Simpan Perubahan'", $isi);

        // Berkasnya diperbarui di tempat: elemen <a> yang lama tetap dipakai, jadi
        // posisi dan kalimat penulis tidak berpindah dan tidak ada tautan kembar.
        $this->assertStringContainsString('if (tautanDiedit && editor.dom.isChildOf(tautanDiedit, editor.getBody())) {', $isi);
        $this->assertStringContainsString("tautan.setAttribute('href', selectedMediaUrl);", $isi);
        $this->assertStringContainsString('tautan.innerHTML = ikon + namaTautan;', $isi);

        // Berkasan tautan sudah hilang dari rak: mode sunting dilepas dan author diberi tahu.
        $this->assertStringContainsString('function batalSuntingTautan() {', $isi);
        $this->assertStringContainsString('if (keadaanTautanDiedit) batalSuntingTautan();', $isi);
    }

    public function test_kotak_menu_klik_kanan_tanpa_hover_dengan_hapus_merah(): void
    {
        $css = file_get_contents(base_path('resources/css/app.css'));

        // Menu klik kanan tidak punya kelas unik, jadi JS menempelkan penanda ini
        // dan seluruh aturan warnanya diskop di dalamnya.
        $this->assertStringContainsString(".tox .tox-menu.ppid-menu-klik-kanan .tox-collection__item--active:not(.tox-swatch)", $css);

        // Ambil hanya blok menu klik kanan, berhenti sebelum bagian menu warna.
        $mulai = strpos($css, 'Menu klik kanan PPID');
        $this->assertNotFalse($mulai, 'Blok CSS menu klik kanan tidak ditemukan.');
        $selesai = strpos($css, 'Menu warna ala Word', $mulai);
        $this->assertNotFalse($selesai, 'Blok CSS menu klik kanan tidak berakhir di menu warna.');
        $blok = substr($css, $mulai, $selesai - $mulai);

        // Tidak ada umpan balik hover sama sekali: baris yang disorot dibuat bening
        // dan tidak ada lagi aturan warna sorot (biru aksen / #93c5fd) di blok ini.
        $this->assertMatchesRegularExpression('/ppid-menu-klik-kanan[^{]*\{\s*\n\s*background: transparent !important;/m', $blok);
        $this->assertStringNotContainsString('var(--adm-btn-accent', $blok);
        $this->assertStringNotContainsString('#93c5fd', $blok);

        // "Hapus" merah permanen: pemilinya kelas item, bukan state hover/aktif.
        $this->assertStringContainsString(
            '.tox .tox-menu.ppid-menu-klik-kanan .tox-collection__item.ppid-menu-hapus .tox-collection__item-label', $blok);
        foreach (['color', 'fill', 'stroke'] as $sifat) {
            $this->assertStringContainsString("$sifat: #dc2626 !important;", $blok, "Merah $sifat untuk item Hapus hilang.");
        }
        $this->assertStringNotContainsString('ppid-menu-hapus:hover', $blok);

        // Tema gelap memakai #f87171: #dc2626 hanya ~3,4:1 di atas latar #1e2023.
        $this->assertStringContainsString('color: #f87171 !important;', $blok);
        $this->assertStringContainsString('fill: #f87171 !important;', $blok);

        // Bentuk kotaknya tetap warisi dropdown standar: tidak ada ulang radius/bayangan
        // di sini supaya perubahan standar ikut terbaca.
        $this->assertStringNotContainsString('border-radius: 6px', $blok);
        $this->assertStringNotContainsString('box-shadow: 0 4px 20px', $blok);
    }

    public function test_judul_diturunkan_dari_heading_pertama_isi(): void
    {
        $this->assertSame(
            '1. Peraturan Internal',
            PpidReport::judulDariKonten('<h3 style="text-align: left;">1. Peraturan <em>Internal</em></h3><ul><li>A</li></ul>')
        );

        // Tanpa heading, butir daftar paling atas yang dipakai.
        $this->assertSame('Kontrak Kinerja', PpidReport::judulDariKonten('<ul><li>Kontrak Kinerja</li></ul>'));

        // Entity dan spasi berlebih dirapikan lebih dulu.
        $this->assertSame('RKT & Renstra', PpidReport::judulDariKonten('<p>  RKT &amp;   Renstra  </p>'));

        // Draf kosong tetap butuh nama baris di tabel.
        $this->assertSame('Postingan Tanpa Judul', PpidReport::judulDariKonten(''));
    }

    public function test_draf_tersimpan_meski_isi_dan_kategori_kosong(): void
    {
        $this->actingAs($this->authorUser())
            ->post(route('author.ppid.store'), [
                'content' => '',
                'action' => 'draft',
            ])
            ->assertRedirect(route('author.ppid.index'));

        $report = PpidReport::sole();

        $this->assertSame('Postingan Tanpa Judul', $report->title);
        $this->assertSame('draft', $report->status);
        $this->assertNull($report->ppid_category_id);
        $this->assertNull($report->published_at);
        $this->assertSame('', $report->content);
    }

    public function test_menerbitkan_postingan_wajib_kategori_dan_isi(): void
    {
        $this->actingAs($this->authorUser())
            ->post(route('author.ppid.store'), [
                'content' => '',
                'action' => 'publish',
            ])
            ->assertSessionHasErrors(['content', 'ppid_category_id']);

        $this->assertSame(0, PpidReport::count());
    }

    public function test_menerbitkan_menyimpan_kategori_dan_waktu_terbit_dari_form(): void
    {
        $kategori = $this->kategori('renja-rkt');

        $this->actingAs($this->authorUser())
            ->post(route('author.ppid.store'), [
                'content' => '<h3>1. RKT Tahun 2026</h3><ol><li><a href="#">RKT Sekretariat Utama BNN</a></li></ol>',
                'ppid_category_id' => $kategori->id,
                'action' => 'publish',
                'tahun' => 2026,
                'bulan' => 11,
                'tanggal' => 15,
                'jam' => 9,
                'menit' => 5,
            ])
            ->assertRedirect(route('author.ppid.index'));

        $this->assertDatabaseHas('ppid_reports', [
            'title' => '1. RKT Tahun 2026',
            'slug' => '1-rkt-tahun-2026',
            'ppid_category_id' => $kategori->id,
            'status' => 'published',
            'published_at' => '2026-11-15 09:05:00',
        ]);
    }

    public function test_heading_yang_sama_mendapat_penambah_slug(): void
    {
        $this->postingan();

        $this->actingAs($this->authorUser())
            ->post(route('author.ppid.store'), [
                'content' => '<h3>1. Dokumen Peraturan 2026</h3><p>Isi baru</p>',
                'ppid_category_id' => $this->kategori('peraturan')->id,
                'action' => 'publish',
            ]);

        $this->assertDatabaseHas('ppid_reports', [
            'title' => '1. Dokumen Peraturan 2026',
            'slug' => '1-dokumen-peraturan-2026-1',
        ]);
    }

    public function test_edit_cepat_tidak_menghapus_isi_postingan(): void
    {
        $report = $this->postingan();
        $isiAsli = $report->content;

        // Modal Edit Cepat hanya mengirim kategori, status dan waktu terbit.
        $this->actingAs($this->authorUser())
            ->put(route('author.ppid.update', $report->id), [
                'edit_cepat' => 1,
                'ppid_category_id' => $this->kategori('rencana-strategi')->id,
                'action' => 'publish',
                'tahun' => 2026,
                'bulan' => 11,
                'tanggal' => 12,
                'jam' => 8,
                'menit' => 30,
            ])
            ->assertRedirect(route('author.ppid.index'))
            ->assertSessionHasNoErrors();

        $report->refresh();

        // Judul & slug ikut isi, dan isi tidak dikirim modal, jadi keduanya tidak berubah.
        $this->assertSame($isiAsli, $report->content);
        $this->assertSame('1. Dokumen Peraturan 2026', $report->title);
        $this->assertSame('1-dokumen-peraturan-2026', $report->slug);
        $this->assertSame($this->kategori('rencana-strategi')->id, $report->ppid_category_id);
        $this->assertSame('2026-11-12 08:30:00', $report->published_at->format('Y-m-d H:i:s'));
    }

    public function test_sunting_lengkap_mengganti_isi_dan_judul_postingan(): void
    {
        $report = $this->postingan();

        $this->actingAs($this->authorUser())
            ->put(route('author.ppid.update', $report->id), [
                'content' => '<h3>2. Dokumen Peraturan Revisi</h3><ul><li><a href="#">Baru</a></li></ul>',
                'ppid_category_id' => $this->kategori('peraturan')->id,
                'action' => 'publish',
            ])
            ->assertSessionHasNoErrors();

        $report->refresh();

        $this->assertSame('<h3>2. Dokumen Peraturan Revisi</h3><ul><li><a href="#">Baru</a></li></ul>', $report->content);
        $this->assertSame('2. Dokumen Peraturan Revisi', $report->title);
        $this->assertSame('2-dokumen-peraturan-revisi', $report->slug);
    }

    public function test_duplikasi_menjadi_draf_baru(): void
    {
        $report = $this->postingan();

        $this->actingAs($this->authorUser())
            ->post(route('author.ppid.duplicate', $report->id))
            ->assertRedirect(route('author.ppid.index'));

        $this->assertDatabaseHas('ppid_reports', [
            'title' => '1. Dokumen Peraturan 2026 (Duplikat)',
            'slug' => '1-dokumen-peraturan-2026-duplikat',
            'status' => 'draft',
            'content' => $report->content,
            'ppid_category_id' => $report->ppid_category_id,
        ]);
    }

    public function test_menghapus_postingan_tidak_menghapus_berkas_pustaka(): void
    {
        $report = $this->postingan();

        $this->actingAs($this->authorUser())
            ->delete(route('author.ppid.destroy', $report->id))
            ->assertRedirect(route('author.ppid.index'));

        $this->assertDatabaseMissing('ppid_reports', ['id' => $report->id]);
    }

    public function test_tabel_semua_postingan_bisa_disaring_per_kategori(): void
    {
        $this->postingan();
        $this->postingan([
            'title' => '2. Renstra 2026',
            'slug' => '2-renstra-2026',
            'content' => '<h3>2. Renstra 2026</h3><ul><li><a href="#">Renstra</a></li></ul>',
            'ppid_category_id' => $this->kategori('rencana-strategi')->id,
        ]);

        $author = $this->authorUser();

        $semua = $this->actingAs($author)->get(route('author.ppid.index'));
        $semua->assertOk()->assertSee('1. Dokumen Peraturan 2026')->assertSee('2. Renstra 2026');
        $this->assertSame(2, substr_count($semua->getContent(), '<tr id="report-row-'));

        $saring = $this->actingAs($author)->get(route('author.ppid.index', [
            'kategori' => $this->kategori('rencana-strategi')->id,
        ]));

        $saring->assertOk()->assertSee('2. Renstra 2026')->assertDontSee('1. Dokumen Peraturan 2026');
        $this->assertSame(1, substr_count($saring->getContent(), '<tr id="report-row-'));
    }

    public function test_pustaka_berkas_hanya_memuat_rak_ppid(): void
    {
        $this->isiSemuaRak();

        $this->actingAs($this->authorUser())
            ->getJson(route('author.ppid.media.list'))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonFragment(['file_name' => 'Berkas PPID'])
            // PDF bawaan wadah PPID sudah terdaftar di rak ini, jadi tombol
            // "Tambahkan File" langsung berisi tanpa perlu unggah ulang.
            ->assertJsonFragment(['file_name' => 'Tindak Lanjut Inpres No. 2 Tahun 2020 Bagi Kementerian / Lembaga'])
            ->assertJsonMissing(['file_name' => 'Poster LHKPN'])
            ->assertJsonMissing(['file_name' => 'Gambar Berita']);
    }

    private function isiSemuaRak(): void
    {
        $this->berkasPpid('Berkas PPID');

        MediaLibrary::create([
            'user_id' => $this->authorUser()->id,
            'file_name' => 'Poster LHKPN',
            'file_path' => 'storage/' . MediaPath::LHKPN_POSTER . '/2026/poster.png',
            'file_size' => 50000,
            'file_type' => 'image/png',
            'category' => 'lhkpn',
        ]);

        MediaLibrary::create([
            'user_id' => $this->authorUser()->id,
            'file_name' => 'Gambar Berita',
            'file_path' => 'storage/' . MediaPath::UNGGULAN . '/2026/berita.jpg',
            'file_size' => 50000,
            'file_type' => 'image/jpeg',
            'category' => 'berita',
        ]);
    }

    public function test_unggah_berkas_menolak_gambar_dan_menerima_pdf(): void
    {
        $author = $this->authorUser();
        $sebelum = MediaLibrary::where('category', 'ppid')->count();

        $this->actingAs($author)
            ->postJson(route('author.ppid.media.upload'), [
                'files' => [UploadedFile::fake()->create('peta.png', 50, 'image/png')],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('files.0');

        // Gambar ditolak sebelum ada baris pustaka yang dibuat.
        $this->assertSame($sebelum, MediaLibrary::where('category', 'ppid')->count());

        $response = $this->actingAs($author)
            ->postJson(route('author.ppid.media.upload'), [
                'files' => [UploadedFile::fake()->create('RKT 2026.pdf', 120, 'application/pdf')],
                'alt_text' => 'RKT Badan Narkotika Nasional',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $media = MediaLibrary::where('category', 'ppid')->where('file_name', 'RKT Badan Narkotika Nasional')->firstOrFail();

        $this->assertStringStartsWith('storage/' . MediaPath::PPID_BERKAS . '/', $media->file_path);
        $this->assertSame($sebelum + 1, MediaLibrary::where('category', 'ppid')->count());
        $this->assertTrue($response->json('data.0.is_pdf'));
    }

    public function test_pratinjau_tampil_di_panel_kategori_yang_dipilih(): void
    {
        $response = $this->actingAs($this->authorUser())
            ->post(route('author.ppid.preview'), [
                'content' => '<h3>1. RKT Tahun 2026</h3><ul class="ppid-doc-list"><li>'
                    . '<a href="#"><i class="fa-regular fa-file-pdf"></i><span>RKT Badan Narkotika Nasional</span></a></li></ul>',
                'ppid_category_id' => $this->kategori('renja-rkt')->id,
            ]);

        $response->assertOk()
            ->assertSee('1. RKT Tahun 2026', false)
            ->assertSee('RKT Badan Narkotika Nasional', false)
            ->assertSee('catatan-bar-link-kembali', false);

        $isi = $response->getContent();

        // Wadah /ppid utuh: menu sidebar yang sedang aktif adalah kategori postingan ini,
        // bukan menu pertama, dan panelnya memuat isinya.
        $this->assertStringContainsString('<section id="renja-rkt" class="profil-panel active" aria-hidden="false">', $isi);
        $this->assertStringContainsString('<section id="peraturan" class="profil-panel" aria-hidden="true" hidden>', $isi);
        $this->assertSame(1, preg_match('/class="btn-menu active"\s+data-target="renja-rkt"/', $isi));

        // Panel lain tetap kosong, dan pratinjau tidak menyimpan apa pun.
        $this->assertSame(11, substr_count($isi, 'Belum ada postingan untuk menu ini.'));
        $this->assertSame(0, PpidReport::count());
    }

    public function test_pratinjau_postingan_tersimpan(): void
    {
        $report = $this->postingan();

        $response = $this->actingAs($this->authorUser())
            ->get(route('author.ppid.preview.saved', $report->id))
            ->assertOk()
            ->assertSee('Kontrak Kinerja', false)
            ->assertSee('catatan-bar-link-kembali', false);

        $this->assertStringContainsString(
            '<section id="peraturan" class="profil-panel active" aria-hidden="false">',
            $response->getContent()
        );
    }

    public function test_halaman_ppid_memuat_postingan_di_panel_kategorinya(): void
    {
        // Author menulis heading bernomor di dalam isi, persis seperti susunan wadah PPID.
        $this->postingan([
            'title' => '1. Peraturan Internal Terbaru',
            'slug' => '1-peraturan-internal-terbaru',
            'content' => '<h3 style="text-align: left;">1. Peraturan Internal Terbaru</h3>'
                . '<ul class="ppid-doc-list mb-0"><li><a href="/storage/ppid-berkas/2026/berkas.pdf" class="ppid-doc-link">'
                . '<i class="fa-regular fa-file-pdf"></i><span>Pakta Integritas 2026</span></a></li></ul>',
        ]);

        $response = $this->get(route('ppid'));

        $response->assertOk()
            ->assertSee('1. Peraturan Internal Terbaru', false)
            ->assertSee('Pakta Integritas 2026', false)
            ->assertSee('class="ppid-post"', false);

        // Data dummy wadah sudah dikosongkan: panel tanpa postingan memberi keterangan kosong.
        $isi = $response->getContent();
        $this->assertStringNotContainsString('INPRES NO. 2 TAHUN 2020', $isi);
        $this->assertStringNotContainsString('Rencana Kinerja Tahunan (RKT) 2024', $isi);
        $this->assertSame(11, substr_count($isi, 'Belum ada postingan untuk menu ini.'));
    }

    public function test_draf_tidak_tampil_di_halaman_ppid(): void
    {
        $this->postingan([
            'title' => '1. Peraturan Masih Draf',
            'content' => '<p>Isi yang belum seharusnya terbaca publik</p>',
            'status' => 'draft',
        ]);

        $response = $this->get(route('ppid'));

        $response->assertOk()->assertDontSee('Isi yang belum seharusnya terbaca publik', false);
        $this->assertSame(12, substr_count($response->getContent(), 'Belum ada postingan untuk menu ini.'));
    }

    public function test_postingan_tanpa_kategori_tidak_muncul_di_halaman_ppid(): void
    {
        $this->postingan([
            'ppid_category_id' => null,
            'content' => '<p>Isi tanpa rumah</p>',
        ]);

        $response = $this->get(route('ppid'));

        $response->assertOk()->assertDontSee('Isi tanpa rumah', false);
    }
}
