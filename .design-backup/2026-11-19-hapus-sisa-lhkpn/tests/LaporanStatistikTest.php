<?php

namespace Tests\Feature;

use App\Models\StatisticItem;
use App\Models\StatisticReport;
use App\Models\StatisticSection;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanStatistikTest extends TestCase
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

    /**
     * Bangun satu laporan berisi kedua bentuk section, meniru susunan data StatisticSeeder.
     */
    protected function buatLaporan(array $attribut = []): StatisticReport
    {
        $report = StatisticReport::create(array_merge([
            'user_id' => $this->pembuat()->id,
            'title' => 'Jumlah, Jenis, Dan Gambaran Umum Pelanggaran Yang Dilaporkan Oleh Masyarakat',
            'slug' => 'rekapitulasi-penanganan-pengaduan-masyarakat-dan-penindakan',
            'thumbnail' => 'images/bnn-featured-thumbnail.jpg',
            'published_at' => '2026-08-21 09:00:00',
            'status' => 'published',
        ], $attribut));

        $akordeon = StatisticSection::create([
            'statistic_report_id' => $report->id,
            'section_number' => 1,
            'title' => 'REKAPITULASI PENANGANAN PENGADUAN MASYARAKAT',
            'type' => 'accordion_image',
            'sort_order' => 1,
        ]);

        foreach ([['2026', '4.webp'], ['2025', '3.webp'], ['2024', '2.webp'], ['2023', '1-1.webp']] as $idx => [$tahun, $berkas]) {
            StatisticItem::create([
                'statistic_section_id' => $akordeon->id,
                'tahun_label' => $tahun,
                'image_path' => 'storage/lhkpn/bawaan/' . $berkas,
                'sort_order' => $idx + 1,
            ]);
        }

        $tabel = StatisticSection::create([
            'statistic_report_id' => $report->id,
            'section_number' => 2,
            'title' => 'LAPORAN PENINDAKAN',
            'type' => 'table_link',
            'sort_order' => 2,
        ]);

        foreach (['2026', '2025', '2024', '2023'] as $idx => $tahun) {
            StatisticItem::create([
                'statistic_section_id' => $tabel->id,
                'tahun_label' => $tahun,
                'link_pdf' => 'storage/lhkpn/bawaan/laporan-penindakan-' . $tahun . '.pdf',
                'sort_order' => $idx + 1,
            ]);
        }

        return $report;
    }

    public function test_url_tanpa_slug_diarahkan_ke_laporan_terbit_terbaru(): void
    {
        $lama = $this->buatLaporan();
        $baru = $this->buatLaporan([
            'title' => 'Laporan Statistik Lainnya',
            'slug' => 'laporan-statistik-lainnya',
            'published_at' => '2026-09-30 10:00:00',
        ]);

        $this->get('/lhkpn-report')
            ->assertStatus(302)
            ->assertRedirect(route('lhkpn.report.show', $baru->slug));

        $lama->update(['published_at' => '2026-12-01 08:00:00']);

        $this->get('/lhkpn-report')
            ->assertStatus(302)
            ->assertRedirect(route('lhkpn.report.show', $lama->slug));
    }

    public function test_halaman_laporan_memakai_dua_bentuk_section(): void
    {
        $report = $this->buatLaporan();

        $this->get(route('lhkpn.report.show', $report->slug))
            ->assertStatus(200)
            ->assertSee($report->title)
            ->assertSee('1.')
            ->assertSee('REKAPITULASI PENANGANAN PENGADUAN MASYARAKAT')
            ->assertSee('2.')
            ->assertSee('LAPORAN PENINDAKAN')
            ->assertSee('lhkpn-accordion-toggle', false)
            ->assertSee('custom-report-table', false);
    }

    public function test_penulis_dan_tanggal_laporan_tampil(): void
    {
        $report = $this->buatLaporan();

        $this->get(route('lhkpn.report.show', $report->slug))
            ->assertSee('Oleh ' . $this->pembuat()->name)
            ->assertSee('21 Agustus 2026');
    }

    public function test_gambar_header_memakai_thumbnail_laporan(): void
    {
        $report = $this->buatLaporan(['thumbnail' => 'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg']);

        $this->get(route('lhkpn.report.show', $report->slug))
            ->assertStatus(200)
            ->assertSee('/storage/kegiatan/bawaan/deteksi-dini-supir.jpeg', false);
    }

    public function test_satu_tombol_tahun_per_gambar_ilustrasi(): void
    {
        $report = $this->buatLaporan();

        $html = $this->get(route('lhkpn.report.show', $report->slug))
            ->assertStatus(200)
            ->getContent();

        $this->assertSame(4, substr_count($html, 'class="lhkpn-accordion-item"'));
        $this->assertSame(4, substr_count($html, 'class="lhkpn-accordion-toggle"'));

        foreach (['2026', '2025', '2024', '2023'] as $tahun) {
            $this->assertStringContainsString('<span class="lhkpn-accordion-tahun">' . $tahun . '</span>', $html);
        }
    }

    public function test_panel_akordeon_menyimpan_gambar_ilustrasi_dari_storage(): void
    {
        $report = $this->buatLaporan();

        $html = $this->get(route('lhkpn.report.show', $report->slug))->getContent();

        foreach (['4.webp', '3.webp', '2.webp', '1-1.webp'] as $berkas) {
            $this->assertStringContainsString('/storage/lhkpn/bawaan/' . $berkas, $html);
        }

        $this->assertStringContainsString('Ilustrasi statistik 2026', $html);
    }

    public function test_tabel_link_mengarah_ke_pdf_setiap_tahun(): void
    {
        $report = $this->buatLaporan();

        $html = $this->get(route('lhkpn.report.show', $report->slug))->getContent();

        foreach (['2026', '2025', '2024', '2023'] as $tahun) {
            $this->assertStringContainsString(
                '/storage/lhkpn/bawaan/laporan-penindakan-' . $tahun . '.pdf',
                $html
            );
        }

        $this->assertStringContainsString('<th class="text-center" style="width: 60px;">NO</th>', $html);
        $this->assertStringContainsString('TAHUN', $html);
        $this->assertStringContainsString('LINK', $html);
        $this->assertSame(4, substr_count($html, '>Lihat</a>'));
    }

    public function test_urutan_tahun_mengikuti_sort_order(): void
    {
        $report = $this->buatLaporan();

        $html = $this->get(route('lhkpn.report.show', $report->slug))->getContent();

        $posisi = [];
        foreach (['2026', '2025', '2024', '2023'] as $tahun) {
            $posisi[$tahun] = strpos($html, '<span class="lhkpn-accordion-tahun">' . $tahun . '</span>');
            $this->assertNotFalse($posisi[$tahun]);
        }

        $this->assertLessThan($posisi['2025'], $posisi['2026']);
        $this->assertLessThan($posisi['2024'], $posisi['2025']);
        $this->assertLessThan($posisi['2023'], $posisi['2024']);

        // Section 1 selalu mendahului section 2.
        $this->assertLessThan(
            strpos($html, 'LAPORAN PENINDAKAN'),
            strpos($html, 'REKAPITULASI PENANGANAN PENGADUAN MASYARAKAT')
        );
    }

    public function test_laporan_draft_tidak_tampil(): void
    {
        $report = $this->buatLaporan(['status' => 'draft']);

        $this->get(route('lhkpn.report.show', $report->slug))->assertStatus(404);
        $this->get('/lhkpn-report')->assertStatus(404);
    }

    public function test_slug_laporan_tidak_dikenal(): void
    {
        $this->buatLaporan();

        $this->get('/lhkpn-report/laporan-yang-tidak-ada')->assertStatus(404);
    }
}
