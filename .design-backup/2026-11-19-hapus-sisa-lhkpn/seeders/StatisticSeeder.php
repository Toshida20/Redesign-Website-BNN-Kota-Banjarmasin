<?php

namespace Database\Seeders;

use App\Models\StatisticItem;
use App\Models\StatisticReport;
use App\Models\StatisticSection;
use App\Models\User;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{

    public function run(): void
    {
        $this->call(MediaContohSeeder::class);

        $admin = User::where('email', 'admin@bnnk.go.id')->first() ?? User::first();

        $report = StatisticReport::updateOrCreate(
            ['slug' => 'rekapitulasi-penanganan-pengaduan-masyarakat-dan-penindakan'],
            [
                'user_id' => $admin ? $admin->id : 1,
                'title' => 'Rekapitulasi Penanganan Pengaduan Masyarakat dan Laporan Penindakan',
                'thumbnail' => 'images/bnn-featured-thumbnail.jpg',
                'published_at' => '2026-08-20 14:00:00',
                'views_count' => 310,
                'status' => 'published',
            ]
        );

        // Section 1: tombol per tahun yang menyimpan gambar ilustrasi statistik. Berkas contoh
        // sengaja memakai nama aslinya di storage/app/public/lhkpn/contoh supaya langsung bisa dilihat.
        $section1 = StatisticSection::updateOrCreate(
            [
                'statistic_report_id' => $report->id,
                'section_number' => 1,
            ],
            [
                'title' => 'REKAPITULASI PENANGANAN PENGADUAN MASYARAKAT',
                'type' => 'accordion_image',
                'sort_order' => 1,
            ]
        );

        $ilustrasi = [
            ['tahun' => '2026', 'berkas' => '4.webp'],
            ['tahun' => '2025', 'berkas' => '3.webp'],
            ['tahun' => '2024', 'berkas' => '2.webp'],
            ['tahun' => '2023', 'berkas' => '1-1.webp'],
        ];

        foreach ($ilustrasi as $idx => $item) {
            StatisticItem::updateOrCreate(
                [
                    'statistic_section_id' => $section1->id,
                    'tahun_label' => $item['tahun'],
                ],
                [
                    'image_path' => 'storage/lhkpn/bawaan/' . $item['berkas'],
                    'link_pdf' => null,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Section 2: tabel NO / TAHUN / LINK, tiap link mengarah ke berkas PDF.
        $section2 = StatisticSection::updateOrCreate(
            [
                'statistic_report_id' => $report->id,
                'section_number' => 2,
            ],
            [
                'title' => 'LAPORAN PENINDAKAN',
                'type' => 'table_link',
                'sort_order' => 2,
            ]
        );

        foreach (['2026', '2025', '2024', '2023'] as $idx => $th) {
            StatisticItem::updateOrCreate(
                [
                    'statistic_section_id' => $section2->id,
                    'tahun_label' => $th,
                ],
                [
                    'image_path' => null,
                    'link_pdf' => 'storage/lhkpn/bawaan/laporan-penindakan-' . $th . '.pdf',
                    'sort_order' => $idx + 1,
                ]
            );
        }
    }
}
