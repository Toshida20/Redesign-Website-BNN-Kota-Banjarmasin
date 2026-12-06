<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Editor TinyMCE dipakai bersama oleh semua menu postingan. Partial
 * author/partials/editor-tinymce Blade-nya satu, jadi tes ini menjaga supaya tidak
 * ada lagi halaman yang menyisipkan konfigurasi editor sendiri-sendiri.
 */
class AuthorEditorBersamaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, AdminSeeder::class]);
    }

    protected function authorUser(): User
    {
        return User::where('email', 'author@bnnk.go.id')->firstOrFail();
    }

    /**
     * @return array<string, string> nama halaman => HTML respons
     */
    protected function halamanEditor(): array
    {
        $author = $this->authorUser();

        return [
            'berita' => $this->actingAs($author)->get(route('author.articles.create'))->assertOk()->getContent(),
            'lhkpn' => $this->actingAs($author)->get(route('author.lhkpn.create'))->assertOk()->getContent(),
            'ppid' => $this->actingAs($author)->get(route('author.ppid.create'))->assertOk()->getContent(),
        ];
    }

    protected function potong(string $html, string $awal, string $akhir, string $siapa): string
    {
        $mulai = strpos($html, $awal);
        $this->assertNotFalse($mulai, "$akhir: blok editor tidak ditemukan di halaman $siapa");

        $selesai = strpos($html, $akhir, $mulai);
        $this->assertNotFalse($selesai, "$siapa: blok editor tidak berakhir di \"$akhir\"");

        return substr($html, $mulai, $selesai - $mulai);
    }

    public function test_pita_dan_opsi_init_sama_di_tiga_form_postingan(): void
    {
        $halaman = $this->halamanEditor();

        // Semua opsi sebelum content_style: tinggi, menu, plugin, dua deret toolbar,
        // daftar font, ukuran, spasi baris, dan palet warna.
        $patokan = $this->potong($halaman['berita'], 'tinymce.init(Object.assign({', 'content_style:', 'berita');

        foreach (['lhkpn', 'ppid'] as $siapa) {
            $ini = $this->potong($halaman[$siapa], 'tinymce.init(Object.assign({', 'content_style:', $siapa);
            $this->assertSame($patokan, $ini, "Konfigurasi pita editor $siapa berbeda dari berita.");
        }

        $this->assertStringContainsString("toolbar1: 'undo redo selectall | blocks fontfamily fontsize", $patokan);
        $this->assertStringContainsString("toolbar2: 'lineheight bullist numlist outdent indent", $patokan);
        $this->assertStringContainsString('color_map: PALET_WORD', $patokan);

        // Spasi bawaan ala Word. Nilai 1.15 dipakai sebagai default, bukan 1.6, dan
        // blok baru menuliskan spasi itu inline supaya hasil terbit sama seperti di
        // editor sementara berita lama (tanpa style inline) tetap seperti aslinya.
        $this->assertStringContainsString("forced_root_block_attrs: { style: 'line-height: 1.15; margin: 0' }", $patokan);
        foreach ($halaman as $siapa => $isi) {
            $this->assertStringContainsString('; line-height: 1.15; }', $isi, "Spasi bawaan editor $siapa bukan 1.15.");
            $this->assertStringContainsString("'p { margin: 0; }'", $isi, "Jarak antar paragraf editor $siapa bukan 0.");
        }
    }

    public function test_setup_editor_sama_di_tiga_form_postingan(): void
    {
        $halaman = $this->halamanEditor();
        $akhir = "if (typeof penyetelanEditorEkstra === 'function')";
        $patokan = $this->potong($halaman['berita'], 'setup: function (editor) {', $akhir, 'berita');

        foreach (['lhkpn', 'ppid'] as $siapa) {
            $ini = $this->potong($halaman[$siapa], 'setup: function (editor) {', $akhir, $siapa);
            $this->assertSame($patokan, $ini, "Perilaku editor $siapa berbeda dari berita.");
        }

        // Perkakas yang dulu hanya hidup di editor berita.
        foreach (["addSplitButton('cellwarna'", "addMenuButton('garistabel'", 'author-pipet-tombol',
            'Stop Highlighting', 'More Colors...', 'Add Space', 'tinymce-custom-colors-forecolor'] as $perkakas) {
            $this->assertStringContainsString($perkakas, $patokan, "Perkakas editor \"$perkakas\" hilang.");
        }
    }

    public function test_tiap_form_hanya_punya_satu_konfigurasi_editor(): void
    {
        foreach ($this->halamanEditor() as $siapa => $isi) {
            $this->assertSame(1, substr_count($isi, 'tinymce.init('), "$siapa memuat lebih dari satu konfigurasi editor.");
            $this->assertSame(1, substr_count($isi, 'const BARIS_TEMA'), "$siapa memuat palet editor lebih dari sekali.");
            $this->assertStringContainsString('function normalisasiSrcGambar', $isi);
        }
    }

    public function test_daftar_baru_mewarisi_penspasian_word_paragraf_asal(): void
    {
        foreach ($this->halamanEditor() as $siapa => $isi) {
            $blok = $this->potong($isi, 'setup: function (editor) {',
                "if (typeof penyetelanEditorEkstra === 'function')", $siapa);

            // Daftar (bullet/number) yang lahir dari paragraf Word-spaced harus
            // membawa margin 0 inline. Tanpa itu ul/ol memakai margin bawaan browser
            // 16px sehingga list tampak melompat satu baris dari kursor.
            $this->assertStringContainsString('const perintahDaftar = function (cmd) {', $blok, "$siapa: pendeteksi perintah daftar hilang.");
            $this->assertStringContainsString("return cmd === 'insertunorderedlist' || cmd === 'insertorderedlist';", $blok);
            $this->assertStringContainsString("daftarDariParagrafRapat = mt === '0' || mt === '0px' || mt === '0pt';", $blok);
            $this->assertStringContainsString("editor.dom.setStyle(list, 'margin', '0');", $blok);

            // Daftar dari konten lama (paragraf tanpa style inline) tidak disentuh.
            $this->assertStringContainsString('if (!daftarDariParagrafRapat) return;', $blok);
        }
    }

    public function test_ukuran_font_daftar_diselaraskan_di_semua_editor(): void
    {
        foreach ($this->halamanEditor() as $siapa => $isi) {
            $this->assertStringContainsString("font_size_formats: '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt 20pt 22pt 24pt 26pt 28pt 36pt 48pt 72pt'", $isi);
            $this->assertStringNotContainsString('fontsize_formats:', $isi);
            $this->assertStringNotContainsString('custom_elements', $isi);
            $this->assertStringContainsString("editor.on('ListMutation', sesuaikanUkuranButirDaftar);", $isi);
            $this->assertStringContainsString("if (event.format === 'fontsize') sesuaikanUkuranButirDaftar();", $isi);
            $this->assertStringContainsString("dom.setStyle(item.butir, 'font-size', item.ukuran);", $isi);
            $this->assertStringContainsString("dom.setStyle(list, 'padding-inline-start', Math.max(40, Math.max.apply(null, ukuran) * 2.5) + 'px');", $isi);
            $this->assertStringContainsString("dom.getParent(teks, 'li') === butir", $isi);
            $this->assertStringContainsString("ukuranTeks.size === 1 ? Array.from(ukuranTeks)[0] : dom.getStyle(butir, 'font-size', true)", $isi);
        }
    }

    public function test_pratinjau_dikirim_tanpa_method_spoof_dari_form_sunting(): void
    {
        // Route preview hanya menerima POST. Kalau FormData dari halaman sunting ikut
        // membawa _method=PUT, permintaan dibaca sebagai PUT dan berbalas 404 sehingga
        // author hanya melihat "Pratinjau tidak dapat dimuat".
        foreach ($this->halamanEditor() as $siapa => $isi) {
            $this->assertStringContainsString("data.delete('_method');", $isi);
        }
    }

    public function test_tambahan_khusus_wadah_tetap_hidup_di_formnya(): void
    {
        // Akordeon poster LHKPN dan daftar dokumen PPID bukan bagian dari editor bersama:
        // keduanya tinggal di halaman masing-masing sebagai CSS iframe + setup tambahan.
        $halaman = $this->halamanEditor();

        $this->assertStringContainsString('.lhkpn-accordion-tahun', $halaman['lhkpn']);
        $this->assertStringContainsString('deteksiCellAktif', $halaman['lhkpn']);
        $this->assertStringContainsString('font-awesome', $halaman['lhkpn']);
        $this->assertStringContainsString('extended_valid_elements', $halaman['lhkpn']);

        $this->assertStringContainsString('.ppid-doc-link', $halaman['ppid']);
        $this->assertStringContainsString('deteksiCellAktif', $halaman['ppid']);
        $this->assertStringContainsString('font-awesome', $halaman['ppid']);

        // Penghapusan tautan berkas sekali tekan hanya berlaku di PPID: tautan di
        // berita dan LHKPN adalah teks biasa yang dihapus per karakter.
        $this->assertStringContainsString('tautanBerkasDiUjung', $halaman['ppid']);
        $this->assertStringNotContainsString('tautanBerkasDiUjung', $halaman['berita']);
        $this->assertStringNotContainsString('tautanBerkasDiUjung', $halaman['lhkpn']);

        // Menu klik kanan juga hanya diambil alih di PPID. Di berita dan LHKPN
        // opsi `contextmenu` tidak ditulis, jadi TinyMCE memakai daftar bawaannya.
        $this->assertStringContainsString("addContextMenu('ppidberkas'", $halaman['ppid']);
        foreach (['berita', 'lhkpn'] as $siapa) {
            $this->assertStringNotContainsString('ppidberkas', $halaman[$siapa]);
            $this->assertStringNotContainsString('addContextMenu', $halaman[$siapa]);
        }

        // Berita tidak melacak sel tabel: berkas tidak pernah disisip ke dalam sel di sana.
        $this->assertStringNotContainsString('deteksiCellAktif', $halaman['berita']);
    }
}
