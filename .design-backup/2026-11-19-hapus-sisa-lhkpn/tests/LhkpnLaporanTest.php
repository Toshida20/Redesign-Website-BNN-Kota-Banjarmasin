<?php

namespace Tests\Feature;

use App\Models\LhkpnCategory;
use App\Models\LhkpnDocument;
use App\Models\LhkpnReport;
use App\Models\LhkpnTable;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LhkpnLaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
    }

    protected function pembuat(): User
    {
        return User::where('email', 'admin@bnnk.go.id')->firstOrFail();
    }

    protected function urlLaporan(string $slug = 'pengadaan-barang-dan-jasa-tahap-pemilihan'): string
    {
        return route('lhkpn.laporan', $slug);
    }

    /**
     * Bangun satu laporan bertabel dokumen, meniru susunan data LhkpnSeeder.
     */
    protected function buatLaporanDokumen(array $attribut = []): LhkpnReport
    {
        $report = LhkpnReport::create(array_merge([
            'user_id' => $this->pembuat()->id,
            'title' => 'Jumlah, Jenis, Dan Gambaran Umum Pelanggaran Yang Dilaporkan',
            'slug' => 'pengadaan-barang-dan-jasa-tahap-pemilihan',
            'thumbnail' => 'images/bnn-featured-thumbnail.jpg',
            'published_at' => '2026-08-21 09:00:00',
            'status' => 'published',
        ], $attribut));

        $report->categories()->sync([
            LhkpnCategory::firstOrCreate(['name' => 'Pengadaan Barang dan Jasa', 'slug' => 'pengadaan-barang-dan-jasa'])->id,
            LhkpnCategory::firstOrCreate(['name' => 'Tahap Pemilihan', 'slug' => 'tahap-pemilihan'])->id,
        ]);

        $table = LhkpnTable::create([
            'lhkpn_report_id' => $report->id,
            'table_number' => 1,
            'title' => 'PENGADAAN REAGEN DAN BAHAN/ BARANG CONSUMABLE PEMERIKSAAN UJI NARKOTIKA.',
            'sort_order' => 1,
        ]);

        LhkpnDocument::create([
            'lhkpn_table_id' => $table->id,
            'nama_dokumen' => 'Dokumen Kontrak yang telah ditandatangani',
            'file_pdf' => 'pdf/lhkpn/dummy-dokumen-kontrak.pdf',
            'sort_order' => 1,
        ]);

        LhkpnDocument::create([
            'lhkpn_table_id' => $table->id,
            'nama_dokumen' => 'Surat Perintah Mulai Kerja',
            'keterangan' => 'Masih Dalam Proses',
            'sort_order' => 2,
        ]);

        return $report;
    }

    public function test_halamanMenampilkanHeaderTabelDokumen(): void
    {
        $this->buatLaporanDokumen();

        $this->get($this->urlLaporan())
            ->assertStatus(200)
            ->assertSee('NO')
            ->assertSee('NAMA DOKUMEN')
            ->assertSee('FILE')
            ->assertSee('KETERANGAN')
            ->assertSee('PENGADAAN REAGEN DAN BAHAN/ BARANG CONSUMABLE PEMERIKSAAN UJI NARKOTIKA.')
            ->assertSee('Dokumen Kontrak yang telah ditandatangani')
            ->assertSee('Surat Perintah Mulai Kerja');
    }

    public function test_nomor_tabel_dan_baris_tidak_tercetak_ganda(): void
    {
        $this->buatLaporanDokumen();

        $html = $this->get($this->urlLaporan())->getContent();

        $this->assertStringContainsString('<div class="me-2">1.</div>', $html);
        $this->assertStringNotContainsString('1. 1. PENGADAAN', $html);
        $this->assertEquals(1, substr_count($html, '1.</td>'), 'baris pertama bernomor 1. tepat sekali');
        $this->assertEquals(1, substr_count($html, '2.</td>'), 'baris kedua bernomor 2. tepat sekali');
    }

    public function test_tautan_unduh_menuju_pdf_dan_baris_tanpa_file_tanpa_tautan(): void
    {
        $this->buatLaporanDokumen();

        $response = $this->get($this->urlLaporan());

        $response->assertStatus(200)
            ->assertSee('Unduh di sini')
            ->assertSee('/pdf/lhkpn/dummy-dokumen-kontrak.pdf', false);

        $html = $response->getContent();
        $this->assertEquals(1, substr_count($html, 'Unduh di sini'));
        $this->assertStringContainsString('Masih Dalam Proses', $html);
    }

    public function test_tag_penulis_dan_tanggal_dibaca_dari_basis_data(): void
    {
        $this->buatLaporanDokumen();

        $this->get($this->urlLaporan())
            ->assertStatus(200)
            ->assertSee('Pengadaan Barang dan Jasa')
            ->assertSee('Tahap Pemilihan')
            ->assertSee('Jumlah, Jenis, Dan Gambaran Umum Pelanggaran Yang Dilaporkan')
            ->assertSee($this->pembuat()->name)
            ->assertSee('21 Agustus 2026');
    }

    public function test_thumbnail_laporan_dipakai_sebagai_gambar_utama(): void
    {
        $this->buatLaporanDokumen(['thumbnail' => 'images/thumbnail-khusus.jpg']);

        $this->get($this->urlLaporan())
            ->assertStatus(200)
            ->assertSee('/images/thumbnail-khusus.jpg', false);
    }

    public function test_urutan_tabel_dan_dokumen_mengikuti_nomor_simpanan(): void
    {
        $report = $this->buatLaporanDokumen();

        $table2 = LhkpnTable::create([
            'lhkpn_report_id' => $report->id,
            'table_number' => 2,
            'title' => 'PENGADAAN PAKAN DAN OBAT-OBATAN K-9',
            'sort_order' => 2,
        ]);

        LhkpnDocument::create([
            'lhkpn_table_id' => $table2->id,
            'nama_dokumen' => 'Dokumen Kontrak Pengadaan Pakan dan Obat-obatan K-9',
            'file_pdf' => 'pdf/lhkpn/dummy-kontrak-k9.pdf',
            'sort_order' => 1,
        ]);

        $html = $this->get($this->urlLaporan())->getContent();

        $this->assertLessThan(
            strpos($html, 'PENGADAAN PAKAN'),
            strpos($html, 'PENGADAAN REAGEN'),
            'tabel 1 tampil sebelum tabel 2'
        );

        $response = $this->get($this->urlLaporan());
        $response->assertSee('/pdf/lhkpn/dummy-kontrak-k9.pdf', false);
        $this->assertEquals(2, substr_count($html, 'Unduh di sini'));
    }

    public function test_laporan_draft_dan_slug_tidak_dikenal_tidak_ditampilkan(): void
    {
        $this->buatLaporanDokumen(['status' => 'draft']);

        $this->get($this->urlLaporan())->assertStatus(404);
        $this->get($this->urlLaporan('slug-yang-tidak-ada'))->assertStatus(404);
    }

    public function test_seeder_lhkpn_mengisi_halaman_laporan_dokumen(): void
    {
        $this->seed(\Database\Seeders\LhkpnSeeder::class);

        $slug = 'jumlah-jenis-dan-gambaran-umum-pelanggaran-yang-dilaporkan';

        $this->get(route('lhkpn.laporan', $slug))
            ->assertStatus(200)
            ->assertSee('PENGADAAN PAKAN DAN OBAT-OBATAN K-9')
            ->assertSee('/pdf/lhkpn/dummy-spmk.pdf', false)
            ->assertSee('Tidak dipersyaratkan');
    }

    public function test_tautan_lhkpn_pejabat_menuju_halaman_laporan_dokumen(): void
    {
        $this->seed(\Database\Seeders\LhkpnSeeder::class);

        $this->get('/lhkpn')
            ->assertStatus(200)
            ->assertSee(
                route('lhkpn.laporan', 'jumlah-jenis-dan-gambaran-umum-pelanggaran-yang-dilaporkan'),
                false
            );
    }
}
