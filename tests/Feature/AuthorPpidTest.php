<?php

namespace Tests\Feature;

use App\Models\MediaLibrary;
use App\Models\PpidCategory;
use App\Models\PpidReport;
use App\Models\Role;
use App\Models\User;
use App\Support\MediaPath;
use Database\Seeders\AdminSeeder;
use Database\Seeders\PpidSeeder;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthorPpidTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed([RoleSeeder::class, AdminSeeder::class, PpidSeeder::class]);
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
        $report = (new PpidReport())->forceFill(array_merge([
            'user_id' => $this->authorUser()->id,
            'ppid_category_id' => $this->kategori('peraturan')->id,
            'title' => '1. Dokumen Peraturan 2026',
            'slug' => '1-dokumen-peraturan-2026' . (PpidReport::count() ? '-' . PpidReport::count() : ''),
            'content' => '<h3 style="text-align: left;">1. Dokumen Peraturan 2026</h3>'
                . '<ul class="ppid-doc-list mb-0"><li><a href="/pdf/ppid/peraturan/contoh.pdf" class="ppid-doc-link">'
                . '<i class="fa-regular fa-file-pdf"></i><span>Kontrak Kinerja</span></a></li></ul>',
            'status' => 'published',
            'published_at' => '2026-11-10 09:00:00',
            'views_count' => 0,
        ], $attribut));
        $report->save();

        return $report->fresh();
    }

    private function dom(TestResponse $response): DOMXPath
    {
        $response->assertOk();
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            $this->assertTrue($document->loadHTML(
                '<?xml encoding="UTF-8">' . $response->getContent(), LIBXML_NONET
            ));
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($document);
    }

    private function snapshot(): array
    {
        $snapshot = [];
        foreach (['ppid_categories', 'ppid_reports', 'ppid_notes', 'ppid_documents', 'media_libraries'] as $table) {
            $snapshot[$table] = DB::table($table)->orderBy('id')->get()
                ->map(fn ($row) => (array) $row)->all();
        }

        return $snapshot;
    }

    private function assertRows(array $expected, TestResponse $response): void
    {
        $response->assertOk();
        $rows = $response->viewData('rows');
        $this->assertInstanceOf(Collection::class, $rows);
        $this->assertSame($expected, $rows->pluck('id')->all());
        foreach ($rows as $category) {
            $this->assertInstanceOf(PpidCategory::class, $category);
            $this->assertTrue($category->relationLoaded('report'));
        }
        $this->assertSame(
            PpidCategory::orderBy('sort_order')->pluck('id')->all(),
            $response->viewData('categories')->pluck('id')->all()
        );
        $dom = $this->dom($response);
        $nodes = $dom->query('//tbody/tr[starts-with(@id, "category-row-")]');
        $this->assertCount(count($expected), $nodes);
        foreach ($expected as $index => $id) {
            $this->assertSame('category-row-' . $id, $nodes->item($index)->getAttribute('id'));
        }
    }

    private function assertContentStatus(PpidCategory $category, string $status): void
    {
        $other = $status === 'Kosong' ? 'Diterbitkan' : 'Kosong';
        $dom = $this->dom($this->get(route('author.ppid.index')));
        $row = $dom->query('//tr[@id="category-row-' . $category->id . '"]')->item(0);
        $this->assertNotNull($row);
        $this->assertStringContainsString($status, $row->textContent);
        $this->assertStringNotContainsString($other, $row->textContent);

        // Badge "Baru saja diedit" (notification-badge--diperbarui) hanya muncul
        // pada baris yang isinya terisi, di atas nama menu.
        $badge = $dom->query(
            '//tr[@id="category-row-' . $category->id . '"]'
            . '//button[contains(@class, "notification-badge--diperbarui")]//span[@class="notification-badge-label"]'
        );
        $this->assertSame($status === 'Diterbitkan' ? 1 : 0, $badge->length);
        if ($badge->length === 1) {
            $this->assertSame('Baru saja diedit', trim($badge->item(0)->textContent));
        }

        $this->get(route('author.ppid.edit', $category))->assertOk()->assertSee($status)->assertDontSee($other);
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

    public function test_form_edit_kategori_kosong_memakai_editor_dan_kategori_terkunci_tanpa_menulis(): void
    {
        $category = $this->kategori('renja-rkt');
        $base = url('/author/ppid/kategori/' . $category->id);
        $this->assertSame($base . '/edit', route('author.ppid.edit', $category));
        $this->assertSame($base, route('author.ppid.update', $category));
        $this->assertSame($base . '/preview', route('author.ppid.category.preview', $category));
        $before = $this->snapshot();
        $response = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $category));

        $response->assertOk()->assertViewIs('author.ppid.create')
            ->assertViewHas('category', fn ($value) => $value->is($category))
            ->assertViewHas('report', fn ($value) => $value === null)
            ->assertSee('Edit Isi ' . $category->name)->assertSee('Tambahkan File')
            ->assertSee($category->name)->assertSee('Pratinjau')
            ->assertSee('Kosong')->assertDontSee('Diterbitkan');
        $dom = $this->dom($response);
        $form = '//form[@id="formPostinganPpid"]';
        $this->assertSame(1, $dom->query($form . '[@action="' . route('author.ppid.update', $category) . '"]')->length);

        // Tombol primer widget cukup berbunyi "Simpan", sedangkan nama seksinya
        // tetap "Simpan Perubahan".
        $tombol = $dom->query('//button[@id="btnPublishMain"]');
        $this->assertSame(1, $tombol->length);
        $this->assertSame('Simpan', trim($tombol->item(0)->textContent));
        $this->assertSame(
            1,
            $dom->query('//span[@class="author-widget-title" and normalize-space(.)="Simpan Perubahan"]')->length
        );

        // Heading editor menyebut menu yang sedang disunting, dan widget Kategori
        // sudah dihapus: kategori cukup lewat input tersembunyi, tidak ditampilkan.
        $this->assertSame(
            1,
            $dom->query('//h1[@class="author-create-page-title" and normalize-space(.)="Edit Isi ' . $category->name . '"]')->length
        );
        $this->assertSame(0, $dom->query('//*[@id="widgetKategori"] | //span[@class="author-widget-title" and normalize-space(.)="Kategori"]')->length);
        $this->assertSame(1, $dom->query('//div[contains(@class, "author-create-sidebar")]//div[contains(@class, "author-widget-card")]')->length);
        $this->assertStringNotContainsString('Anda sedang mengedit isi menu PPID berikut.', $response->getContent());
        $this->assertSame(1, $dom->query($form . '//input[@name="_method" and @value="PUT"]')->length);
        $this->assertSame(1, $dom->query($form . '//input[@name="ppid_category_id" and @type="hidden" and @value="' . $category->id . '"]')->length);
        $this->assertSame(0, $dom->query($form . '//input[@name="ppid_category_id" and @type!="hidden"] | ' . $form . '//select[@name="ppid_category_id"]')->length);
        $this->assertSame(0, $dom->query($form . '//button[@name="action"] | ' . $form . '//input[@name="action"]')->length);
        $this->assertSame(0, $dom->query($form . '//button[contains(., "Publish") or contains(., "Draf") or contains(., "Draft")]')->length);

        $isi = $response->getContent();
        $this->assertStringNotContainsString('Ganti Gambar', $isi);
        $this->assertStringNotContainsString(' Poster', $isi);
        $this->assertStringContainsString('author/ppid-media', $isi);
        $this->assertStringNotContainsString('author/lhkpn-media', $isi);
        $this->assertStringNotContainsString('Tambahkan Judul', $isi);
        $this->assertStringNotContainsString('name="title"', $isi);
        $this->assertStringNotContainsString('name="slug"', $isi);
        $this->assertSame($before, $this->snapshot());
    }

    public function test_sisip_berkas_tanpa_bullet_dan_pengaturannya_rapi(): void
    {
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $this->kategori('peraturan')))->getContent();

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
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $this->kategori('peraturan')))->getContent();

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
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $this->kategori('peraturan')))->getContent();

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
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $this->kategori('peraturan')))->getContent();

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

    public static function isiKonten(): array
    {
        return [
            'null' => [null, false],
            'empty' => ['', false],
            'whitespace' => [" \t\n", false],
            'blank html' => ['<p><br></p><div> </div>', false],
            'nbsp' => ['<p>&nbsp;&#160;</p>', false],
            'unicode nbsp' => ["<p>\u{00a0}</p>", false],
            'text' => ['Isi kategori', true],
            'formatted text' => ['<h3>Isi <em>kategori</em></h3>', true],
            'link' => ['<p><a href="/dokumen.pdf">Dokumen</a></p>', true],
            'image' => ['<p><img src="/storage/ppid.png" alt=""></p>', true],
        ];
    }

    #[DataProvider('isiKonten')]
    public function test_isi_terisi_menilai_konten_bukan_status(?string $content, bool $filled): void
    {
        foreach (['draft', 'published'] as $status) {
            $report = new PpidReport(['content' => $content, 'status' => $status]);
            $this->assertSame($filled, $report->isiTerisi());
        }
    }

    #[DataProvider('isiKonten')]
    public function test_simpan_menentukan_status_otomatis_dari_isi(?string $content, bool $filled): void
    {
        $category = $this->kategori('renja-rkt');
        $this->actingAs($this->authorUser())->put(route('author.ppid.update', $category), [
            'content' => $content,
            'action' => $filled ? 'draft' : 'publish',
            'status' => $filled ? 'draft' : 'published',
        ])->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();

        $report = PpidReport::sole();
        $this->assertSame($category->id, $report->ppid_category_id);
        $this->assertSame($filled ? 'published' : 'draft', $report->status);
        $this->assertSame($filled, $report->isiTerisi());
        if ($filled) {
            $this->assertSame($content, $report->content);
            $this->assertNotNull($report->published_at);
        }
        $this->assertContentStatus($category, $filled ? 'Diterbitkan' : 'Kosong');
    }

    public function test_simpan_kosong_terisi_kosong_mempertahankan_id_catatan_pengunggah_dan_pembaca(): void
    {
        $category = $this->kategori('renja-rkt');
        $author = $this->authorUser();
        $this->actingAs($author);
        $this->travelTo(now()->setDate(2026, 11, 18)->setTime(10, 0));
        try {
            $this->put(route('author.ppid.update', $category), ['content' => null])
                ->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
            $report = PpidReport::sole();
            $id = $report->id;
            $created = $report->created_at->toDateTimeString();
            $this->assertSame('draft', $report->status);
            $this->assertSame($author->id, $report->user_id);
            $this->assertSame(now()->toDateTimeString(), $report->updated_at->toDateTimeString());
            $this->assertContentStatus($category, 'Kosong');
            $report->update(['views_count' => 17]);
            $note = $report->notes()->create([
                'user_id' => User::where('email', 'admin@bnnk.go.id')->firstOrFail()->id,
                'body' => 'Pertahankan catatan ini.',
                'mark_target' => 'body',
            ]);
            $noteBefore = $note->fresh()->getAttributes();
            $media = $this->berkasPpid();
            $mediaBefore = $media->fresh()->getAttributes();
            Storage::disk('public')->put(MediaPath::PPID_BERKAS . '/2026/dokumen-ppid.pdf', 'PDF fixture');
            $otherAuthor = User::where('email', 'authorbnnk1@gmail.com')->firstOrFail();
            $this->actingAs($otherAuthor);
            $content = '<h3>2. Dokumen Peraturan Revisi</h3><ul><li><a href="/dokumen.pdf">Baru</a></li></ul>';

            foreach ([$content, $content, '<p>&nbsp;<br></p>', ''] as $index => $value) {
                $this->travel(1)->minutes();
                $this->put(route('author.ppid.update', $category), ['content' => $value])
                    ->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
                $report = PpidReport::sole();
                $this->assertSame($id, $report->id);
                $this->assertSame($category->id, $report->ppid_category_id);
                $this->assertSame($author->id, $report->user_id);
                $this->assertSame(17, $report->views_count);
                $this->assertSame($created, $report->created_at->toDateTimeString());
                $this->assertSame(now()->toDateTimeString(), $report->updated_at->toDateTimeString());
                $this->assertSame($noteBefore, $note->fresh()->getAttributes());
                $this->assertSame([$note->id], $report->notes()->pluck('id')->all());
                $this->assertSame($index < 2 ? 'published' : 'draft', $report->status);
                $this->assertContentStatus($category, $index < 2 ? 'Diterbitkan' : 'Kosong');
                if ($index < 2) {
                    $this->assertSame($content, $report->content);
                    $this->assertSame('2. Dokumen Peraturan Revisi', $report->title);
                    $this->assertSame('2-dokumen-peraturan-revisi', $report->slug);
                    $this->get(route('ppid'))->assertOk()->assertSee('2. Dokumen Peraturan Revisi');
                } else {
                    $this->get(route('ppid'))->assertOk()->assertDontSee('2. Dokumen Peraturan Revisi');
                }
            }
            $this->assertSame($mediaBefore, $media->fresh()->getAttributes());
            Storage::disk('public')->assertExists(MediaPath::PPID_BERKAS . '/2026/dokumen-ppid.pdf');
        } finally {
            $this->travelBack();
        }
    }

    public function test_heading_sama_di_kategori_berbeda_memiliki_slug_unik_dan_stabil(): void
    {
        $original = $this->postingan();
        $category = $this->kategori('renja-rkt');
        $this->actingAs($this->authorUser());
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->put(route('author.ppid.update', $category), [
                'content' => '<h3>1. Dokumen Peraturan 2026</h3><p>Isi baru</p>',
            ])->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
            $report = PpidReport::where('ppid_category_id', $category->id)->sole();
            $this->assertSame('1. Dokumen Peraturan 2026', $report->title);
            $this->assertSame('1-dokumen-peraturan-2026-1', $report->slug);
            $this->assertDatabaseCount('ppid_reports', 2);
        }
        $this->assertSame($original->getAttributes(), $original->fresh()->getAttributes());
    }

    public static function isiTidakValid(): array
    {
        return [
            'missing' => [[]],
            'array' => [['content' => ['Tidak valid']]],
            'number' => [['content' => 123]],
            'old quick edit' => [['edit_cepat' => 1, 'action' => 'publish']],
        ];
    }

    #[DataProvider('isiTidakValid')]
    public function test_content_wajib_hadir_dan_string_atau_null_tanpa_mutasi(array $payload): void
    {
        $report = $this->postingan();
        $before = $this->snapshot();
        $this->actingAs($this->authorUser());
        foreach ([$report->category, $this->kategori('renja-rkt')] as $category) {
            $this->putJson(route('author.ppid.update', $category), $payload)
                ->assertUnprocessable()->assertJsonValidationErrors('content');
            $this->assertSame($before, $this->snapshot());
        }
    }

    public function test_kategori_url_menang_atas_kategori_dan_identitas_dari_form(): void
    {
        $other = $this->postingan();
        $otherBefore = $other->getAttributes();
        $category = $this->kategori('renja-rkt');
        $categoryBefore = $category->getAttributes();
        $this->actingAs($this->authorUser());
        foreach ([$other->ppid_category_id, 999999] as $tampered) {
            $this->put(route('author.ppid.update', $category), [
                'content' => '<h3>Isi kategori tujuan</h3>',
                'ppid_category_id' => $tampered,
                'id' => $other->id,
                'ppid_report_id' => $other->id,
                'user_id' => User::where('email', 'admin@bnnk.go.id')->firstOrFail()->id,
                'title' => 'Judul palsu',
                'slug' => 'slug-palsu',
            ])->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
            $report = PpidReport::where('ppid_category_id', $category->id)->sole();
            $this->assertSame($this->authorUser()->id, $report->user_id);
            $this->assertSame('Isi kategori tujuan', $report->title);
            $this->assertSame('isi-kategori-tujuan', $report->slug);
            $this->assertSame($otherBefore, $other->fresh()->getAttributes());
            $this->assertSame($categoryBefore, $category->fresh()->getAttributes());
            $this->assertDatabaseCount('ppid_reports', 2);
        }
    }

    public function test_rute_tambah_duplikasi_hapus_dan_edit_postingan_lama_tidak_tersedia(): void
    {
        $report = $this->postingan();
        $this->berkasPpid();
        $before = $this->snapshot();
        $this->actingAs($this->authorUser());
        foreach (['create', 'store', 'duplicate', 'destroy'] as $name) {
            $this->assertFalse(Route::has('author.ppid.' . $name));
        }
        $this->get('/author/ppid/create')->assertNotFound();
        $this->post('/author/ppid', ['content' => '<p>Tidak boleh ditambah</p>'])->assertStatus(405);
        $this->post('/author/ppid/' . $report->id . '/duplicate')->assertStatus(405);
        $this->delete('/author/ppid/' . $report->id)->assertStatus(405);
        $this->get('/author/ppid/' . $report->id . '/edit')->assertNotFound();
        $this->put('/author/ppid/' . $report->id, ['content' => 'Tidak boleh berubah'])->assertStatus(405);
        $this->assertSame($before, $this->snapshot());
    }

    public function test_semua_dua_belas_kategori_termasuk_kosong_tampil_tanpa_paginasi(): void
    {
        $report = $this->postingan();
        $before = $this->snapshot();
        $ids = PpidCategory::orderBy('sort_order')->pluck('id')->all();
        $this->assertCount(12, $ids);
        $response = $this->actingAs($this->authorUser())->get(route('author.ppid.index'));
        $this->assertRows($ids, $response);
        $response->assertSee('Status')->assertDontSee('Dibuat sejak')->assertDontSee('Diperbaharui sejak');
        $dom = $this->dom($response);
        $this->assertSame(3, $dom->query('//table/thead/tr/th')->length);
        // Kolom status memakai label polos seperti dua kolom lain: tanpa wrapper
        // sort dan tanpa sepasang panah urutan.
        $this->assertSame(0, $dom->query('//table/thead//*[contains(@class, "th-sort-wrapper") or contains(@class, "sort-arrows-group") or contains(@class, "sort-arrow-btn")]')->length);
        $this->assertSame('Status', trim($dom->query('//table/thead/tr/th[contains(@class, "col-tanggal")]')->item(0)->textContent));
        $this->assertSame(0, $dom->query('//*[contains(concat(" ", normalize-space(@class), " "), " col-author ")]')->length);
        $this->assertSame(0, $dom->query('//a[@rel="next" or @rel="prev"]')->length);
        foreach (PpidCategory::all() as $category) {
            $row = '//tr[@id="category-row-' . $category->id . '"]';
            $this->assertSame(3, $dom->query($row . '/td')->length);
            $this->assertSame(1, $dom->query($row . '//a[normalize-space(.)="' . $category->name . '"]')->length);
            $this->assertStringNotContainsString($report->title, $dom->query($row)->item(0)->textContent);
            $actions = $row . '//*[contains(concat(" ", normalize-space(@class), " "), " author-row-actions ")]';
            $this->assertSame(2, $dom->query($actions . '//a | ' . $actions . '//button')->length);
            $this->assertSame(1, $dom->query($actions . '//a[normalize-space(.)="Edit Isi" and @href="' . route('author.ppid.edit', $category) . '"]')->length);
            $this->assertSame(1, $dom->query($actions . '//a[normalize-space(.)="Lihat" and @href="' . route('author.ppid.category.preview', $category) . '"]')->length);
        }
        foreach (['Edit Cepat', 'Edit Postingan', 'Duplikasi', 'Hapus Postingan', 'modalEditCepat', 'Diunggah Oleh'] as $removed) {
            $response->assertDontSee($removed);
        }
        $this->assertRows($ids, $this->get(route('author.ppid.index', ['page' => 2])));
        $this->assertSame($before, $this->snapshot());
    }

    public function test_menu_sidebar_ppid_langsung_membuka_halaman_tanpa_submenu(): void
    {
        $response = $this->actingAs($this->authorUser())->get(route('author.ppid.index'));
        $dom = $this->dom($response);
        $sidebar = '//aside[contains(concat(" ", normalize-space(@class), " "), " admin-sidebar ")]';
        $menuPPID = $sidebar . '//a[@href="' . route('author.ppid.index') . '"]';

        // "Postingan PPID" menjadi menu mandiri: satu tautan langsung, tanpa wadah
        // submenu dan tanpa kelas dropdown.
        $this->assertSame(1, $dom->query($menuPPID . '[.//span[normalize-space(.)="Postingan PPID"]]')->length);
        $this->assertSame('admin-nav-link active', trim($dom->query($menuPPID)->item(0)->getAttribute('class')));
        $this->assertSame(0, $dom->query('//*[@id="submenuPostinganPpid"] | ' . $menuPPID . '[contains(@class, "admin-submenu-link") or contains(@class, "admin-nav-parent")]')->length);
        $this->assertSame(0, $dom->query('//div[contains(@class, "admin-nav-item-has-submenu")][.//span[normalize-space(.)="Postingan PPID"] ]')->length);

        // Berita tetap memakai dropdown "Tambahkan Postingan". Posisi LHKPN di sidebar
        // sudah digantikan Reformasi Birokrasi dengan "Tambahkan Laporan".
        $this->assertSame(1, $dom->query('//*[@id="submenuPostinganBerita"]//a[@href="' . route('author.articles.create') . '" and contains(., "Tambahkan Postingan")]')->length);
        $this->assertSame(1, $dom->query('//*[@id="submenuPostinganBirokrasi"]//a[@href="' . route('author.birokrasi.create') . '" and contains(., "Tambahkan Laporan")]')->length);
        $this->assertSame(0, $dom->query('//div[contains(@class, "admin-nav-item-has-submenu")][.//span[normalize-space(.)="Postingan LHKPN"]]')->length);
    }

    public function test_saring_kategori_memuat_kategori_kosong_dan_pilihan_kategori_tetap_lengkap(): void
    {
        $report = $this->postingan();
        $this->actingAs($this->authorUser());
        foreach ([$report->category, $this->kategori('renja-rkt')] as $category) {
            $this->assertRows([$category->id], $this->get(route('author.ppid.index', ['kategori' => $category->id])));
        }
        $this->assertRows([], $this->get(route('author.ppid.index', ['kategori' => 999999])));
    }

    public function test_pencarian_hanya_memakai_nama_kategori_dan_judul_terkini(): void
    {
        $uploader = User::factory()->create([
            'name' => 'Pengunggah Unik Zafira',
            'email' => 'zafira-ppid@example.test',
            'role_id' => Role::where('name', 'author')->firstOrFail()->id,
        ]);
        $oldUploader = User::factory()->create([
            'name' => 'Pengunggah Lama Tersisih',
            'email' => 'tersisih-ppid@example.test',
            'role_id' => Role::where('name', 'author')->firstOrFail()->id,
        ]);
        $this->postingan(['title' => 'Judul arsip tersisih', 'user_id' => $oldUploader->id]);
        $current = $this->postingan(['title' => 'Judul terkini rahasia', 'user_id' => $uploader->id]);
        $empty = $this->kategori('renja-rkt');
        $this->actingAs($this->authorUser());
        foreach ([$current->title, $current->category->name] as $search) {
            $response = $this->get(route('author.ppid.index', ['search' => $search]));
            $this->assertRows([$current->ppid_category_id], $response);
            $this->assertSame($current->id, $response->viewData('rows')->first()->report->id);
        }
        $this->assertRows([$empty->id], $this->get(route('author.ppid.index', ['search' => $empty->name])));

        // Kolom "Diunggah Oleh" sudah hilang dari tabel, jadi identitas pengunggah
        // bukan lagi sasaran pencarian.
        foreach (['Judul arsip tersisih', $uploader->name, $uploader->email,
            $oldUploader->name, $oldUploader->email, 'tidak-ada-hasil-unik'] as $search) {
            $this->assertRows([], $this->get(route('author.ppid.index', ['search' => $search])));
        }
        $this->assertRows([], $this->get(route('author.ppid.index', [
            'search' => $current->category->name, 'kategori' => $empty->id,
        ])));
        $this->assertRows([$current->ppid_category_id], $this->get(route('author.ppid.index', [
            'search' => $current->title, 'kategori' => $current->ppid_category_id,
        ])));
    }

    public function test_tanggal_memakai_updated_at_bukan_created_at_atau_published_at(): void
    {
        $report = $this->postingan([
            'created_at' => '2023-03-05 08:00:00',
            'published_at' => '2024-04-06 09:00:00',
            'updated_at' => '2026-11-18 14:35:00',
        ]);
        $this->postingan([
            'ppid_category_id' => $this->kategori('renja-rkt')->id,
            'created_at' => '2026-11-18 08:00:00',
            'published_at' => '2026-11-18 09:00:00',
            'updated_at' => '2025-02-07 10:00:00',
        ]);
        $this->actingAs($this->authorUser());
        foreach ([['tanggal' => 18], ['bulan' => 11], ['tahun' => 2026],
            ['tanggal' => 18, 'bulan' => 11, 'tahun' => 2026]] as $filter) {
            $this->assertRows([$report->ppid_category_id], $this->get(route('author.ppid.index', $filter)));
        }
        foreach ([['tanggal' => 5], ['bulan' => 3], ['tahun' => 2023],
            ['tanggal' => 6], ['bulan' => 4], ['tahun' => 2024]] as $filter) {
            $this->assertRows([], $this->get(route('author.ppid.index', $filter)));
        }
        $dom = $this->dom($this->get(route('author.ppid.index')));
        $row = $dom->query('//tr[@id="category-row-' . $report->ppid_category_id . '"]')->item(0);
        $this->assertStringContainsString($report->updated_at->translatedFormat('j M Y'), $row->textContent);
        $this->assertStringContainsString('14:35', $row->textContent);
        $this->assertStringNotContainsString('2023', $row->textContent);
        $this->assertStringNotContainsString('2024', $row->textContent);
    }

    public function test_urutan_default_kategori_dan_urutan_waktu_eksplisit_dengan_kosong_terakhir(): void
    {
        foreach (PpidCategory::orderBy('id')->get() as $index => $category) {
            $category->update(['sort_order' => 12 - $index]);
        }
        $categories = PpidCategory::orderBy('sort_order')->get();
        $first = $categories[0];
        $middle = $categories[5];
        $last = $categories[11];
        foreach ([[$first, '2026-11-18 10:00:00'], [$middle, '2026-11-10 09:00:00'],
            [$last, '2026-11-18 10:00:00']] as [$category, $updated]) {
            $this->postingan([
                'ppid_category_id' => $category->id,
                'updated_at' => $updated,
                'created_at' => $category->is($middle) ? '2026-11-20 10:00:00' : '2023-01-01 10:00:00',
                'published_at' => $category->is($middle) ? '2026-11-20 10:00:00' : '2023-01-01 10:00:00',
            ]);
        }
        $empty = $categories->whereNotIn('id', [$first->id, $middle->id, $last->id])->pluck('id')->all();
        $this->actingAs($this->authorUser());
        $this->assertRows($categories->modelKeys(), $this->get(route('author.ppid.index')));
        $this->assertRows(array_merge([$middle->id, $first->id, $last->id], $empty),
            $this->get(route('author.ppid.index', ['order' => 'asc'])));
        $this->assertRows(array_merge([$first->id, $last->id, $middle->id], $empty),
            $this->get(route('author.ppid.index', ['order' => 'desc'])));
    }

    public function test_relasi_report_memilih_id_terakhir_bukan_waktu_atau_status(): void
    {
        $old = $this->postingan(['updated_at' => '2026-11-20 10:00:00']);
        $current = $this->postingan([
            'title' => 'Draf terkini', 'status' => 'draft',
            'content' => '<p>Isi draf terkini</p>', 'updated_at' => '2026-11-01 10:00:00',
        ]);
        $category = $current->category;
        $this->assertInstanceOf(HasOne::class, $category->report());
        $this->assertSame($current->id, $category->fresh()->report->id);
        $this->assertNull($this->kategori('renja-rkt')->report);
        $oldBefore = $old->getAttributes();
        $response = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $category))
            ->assertOk()->assertViewHas('category', fn ($value) => $value->is($category));
        $this->assertSame($current->id, $response->viewData('report')->id);
        $this->put(route('author.ppid.update', $category), ['content' => '<p>Revisi laporan terkini</p>'])
            ->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('ppid_reports', 2);
        $this->assertSame($current->id, $category->fresh()->report->id);
        $this->assertSame('<p>Revisi laporan terkini</p>', $current->fresh()->content);
        $this->assertSame($oldBefore, $old->fresh()->getAttributes());
    }

    public function test_status_tampilan_mengikuti_isi_dan_get_tidak_menerbitkan_draf_lama(): void
    {
        $draft = $this->postingan([
            'status' => 'draft', 'content' => '<p>Isi <em>draf lama</em> &amp; utuh.</p>',
            'updated_at' => '2023-02-01 10:00:00',
        ]);
        $blank = $this->postingan([
            'ppid_category_id' => $this->kategori('renja-rkt')->id,
            'status' => 'published', 'content' => '<p>&nbsp;<br></p>',
        ]);
        $before = $this->snapshot();
        $this->actingAs($this->authorUser());
        $this->assertContentStatus($draft->category, 'Diterbitkan');
        $this->assertContentStatus($blank->category, 'Kosong');
        $response = $this->get(route('author.ppid.edit', $draft->category))->assertOk();
        $this->assertSame($draft->content, $response->viewData('report')->content);
        $textarea = $this->dom($response)->query('//textarea[@name="content"]')->item(0);
        $this->assertNotNull($textarea);
        $this->assertSame($draft->content, trim($textarea->textContent));
        $this->get(route('ppid'))->assertOk()->assertDontSee('draf lama');
        $this->assertSame($before, $this->snapshot());
        $this->put(route('author.ppid.update', $draft->category), ['content' => $draft->content])
            ->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
        $this->assertSame('published', $draft->fresh()->status);
        $this->assertSame($draft->content, $draft->fresh()->content);
        $this->get(route('ppid'))->assertOk()->assertSee('draf lama');
    }

    public function test_get_daftar_edit_dan_pratinjau_semua_kategori_kosong_tanpa_menulis(): void
    {
        $this->assertDatabaseCount('ppid_reports', 0);
        $before = $this->snapshot();
        $this->actingAs($this->authorUser());
        $this->assertRows(PpidCategory::orderBy('sort_order')->pluck('id')->all(), $this->get(route('author.ppid.index')));
        foreach (PpidCategory::all() as $category) {
            $this->get(route('author.ppid.edit', $category))->assertOk()
                ->assertViewHas('category', fn ($value) => $value->is($category))->assertViewHas('report', fn ($value) => $value === null);
            $response = $this->get(route('author.ppid.category.preview', $category))->assertOk()
                ->assertSee('Belum ada postingan untuk menu ini.');
            $dom = $this->dom($response);
            $this->assertSame(1, $dom->query('//section[@id="' . $category->slug . '" and @aria-hidden="false" and not(@hidden)]')->length);
            $this->assertSame($before, $this->snapshot());
        }
    }

    public function test_get_pratinjau_kategori_berisi_memakai_laporan_terkini_dan_tidak_menulis(): void
    {
        $this->postingan(['content' => '<p>Arsip lama tersembunyi</p>']);
        $report = $this->postingan(['status' => 'draft', 'content' => '<p>Isi terkini kategori</p>', 'views_count' => 23]);
        $report->notes()->create([
            'user_id' => User::where('email', 'admin@bnnk.go.id')->firstOrFail()->id,
            'body' => 'Catatan tetap utuh saat dibaca.',
            'mark_target' => 'body',
        ]);
        $this->berkasPpid();
        $before = $this->snapshot();
        $this->actingAs($this->authorUser());
        foreach (['author.ppid.index' => [], 'author.ppid.edit' => [$report->category],
            'author.ppid.category.preview' => [$report->category], 'author.ppid.preview.saved' => [$report]] as $route => $parameters) {
            $response = $this->get(route($route, $parameters))->assertOk();
            if (str_contains($route, 'preview')) {
                $response->assertSee('Isi terkini kategori')->assertDontSee('Arsip lama tersembunyi');
                $dom = $this->dom($response);
                $this->assertSame(1, $dom->query('//section[@id="peraturan" and @aria-hidden="false" and not(@hidden)]')->length);
            }
            $this->assertSame($before, $this->snapshot());
        }
    }

    public function test_kategori_tidak_valid_menghasilkan_404_tanpa_membuat_laporan(): void
    {
        $this->postingan();
        $before = $this->snapshot();
        $this->actingAs($this->authorUser());
        foreach ([999999, 'tidak-ada'] as $id) {
            $this->get('/author/ppid/kategori/' . $id . '/edit')->assertNotFound();
            $this->get('/author/ppid/kategori/' . $id . '/preview')->assertNotFound();
            $this->put('/author/ppid/kategori/' . $id, ['content' => '<p>Tidak boleh dibuat</p>'])->assertNotFound();
        }
        $this->assertSame($before, $this->snapshot());
    }

    public static function bukanAuthor(): array
    {
        return [['guest'], ['user'], ['editor'], ['admin']];
    }

    #[DataProvider('bukanAuthor')]
    public function test_rute_kategori_hanya_bisa_diakses_author(string $role): void
    {
        $report = $this->postingan();
        $before = $this->snapshot();
        if ($role !== 'guest') {
            $user = $role === 'user' ? User::factory()->create([
                'role_id' => Role::where('name', 'user')->firstOrFail()->id, 'is_active' => true,
            ]) : User::where('email', $role . '@bnnk.go.id')->firstOrFail();
            $this->actingAs($user);
        }
        foreach ([$report->category, $this->kategori('renja-rkt')] as $category) {
            $responses = [
                $this->get(route('author.ppid.edit', $category)),
                $this->get(route('author.ppid.category.preview', $category)),
                $this->put(route('author.ppid.update', $category), ['content' => '<p>Dilarang</p>']),
            ];
            foreach ($responses as $response) {
                if ($role === 'user') {
                    $response->assertForbidden();
                } else {
                    $response->assertRedirect(route($role === 'guest' ? 'masuk' : $role . '.dashboard'));
                }
            }
        }
        $this->assertSame($before, $this->snapshot());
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

    public function test_spasi_dan_enter_di_ujung_berkas_dan_pewarnaan_teks_aktif_langsung(): void
    {
        $isi = $this->actingAs($this->authorUser())->get(route('author.ppid.edit', $this->kategori('peraturan')))->getContent();

        // 1. Spasi dan Enter di ujung berkas disiapkan keluar dari elemen <a>
        $this->assertStringContainsString("event.key === ' ' || event.keyCode === 32", $isi);
        $this->assertStringContainsString("event.key === 'Enter' || event.keyCode === 13", $isi);
        $this->assertStringContainsString("dom.insertAfter(nodeSpasi, tautanUjung);", $isi);

        // 2. Pewarnaan teks aktif langsung ke kursor
        $this->assertStringContainsString('warnaTeksAktif', $isi);
        $this->assertStringContainsString('terapkanFormatCaret', $isi);

        // 3. CSS wadah postingan PPID memakai Georgia serif agar serasi dengan editor
        $appCss = file_get_contents(resource_path('css/app.css'));
        $this->assertStringContainsString('.ppid-post', $appCss);
        $this->assertMatchesRegularExpression('/\.ppid-post[^\{]*\{[^}]*font-family:\s*Georgia,\s*serif/i', $appCss);
    }
}
