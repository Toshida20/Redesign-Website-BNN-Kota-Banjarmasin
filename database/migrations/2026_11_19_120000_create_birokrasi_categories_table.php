<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tujuh submenu "Reformasi Birokrasi" pindah dari konstanta PHP ke tabel.
 *
 * Selama kategorinya konstanta, author tidak bisa menambah submenu baru dan halaman publiknya
 * ikut dibekukan saat route didaftarkan. Bentuk barisnya ditiru dari ppid_categories: `slug`
 * dipakai sebagai segmen URL sekaligus isi kolom report_birokrasi_kategori.kategori, jadi
 * laporan lama tetap terbaca tanpa perubahan isi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birokrasi_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('tampil_navbar')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        // Isi lama konstanta ReformasiBirokrasiController::KATEGORI, urut seperti aslinya:
        // kunci pertama dipakai sebagai jalur cadangan URL detail laporan.
        $submenu = [
            ['road-map', 'Road Map Reformasi Birokrasi', 'Peta jalan Reformasi Birokrasi Badan Narkotika Nasional Kota Banjarmasin.'],
            ['rencana-aksi', 'Rencana Aksi Reformasi Birokrasi', 'Rencana aksi yang menjadi pedoman pelaksanaan Reformasi Birokrasi.'],
            ['laporan-pelaksanaan', 'Laporan Pelaksanaan Reformasi Birokrasi', 'Laporan pelaksanaan Reformasi Birokrasi periode berjalan.'],
            ['evaluasi', 'Evaluasi Reformasi Birokrasi', 'Hasil evaluasi Reformasi Birokrasi beserta tindak lanjutnya.'],
            ['zona-integritas', 'Zona Integritas (ZI)', 'Pembangunan Zona Integritas menuju wilayah bebas korupsi dan wilayah birokrasi bersih.'],
            ['laporan-lhkpn', 'Laporan LHKPN', 'Laporan harta kekayaan penyelenggara negara pejabat Badan Narkotika Nasional Kota Banjarmasin.'],
            ['dokumen-pendukung', 'Dokumen Pendukung', 'Dokumen pendukung Reformasi Birokrasi Badan Narkotika Nasional Kota Banjarmasin.'],
        ];

        foreach ($submenu as $urutan => [$slug, $name, $description]) {
            DB::table('birokrasi_categories')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $description,
                    'is_active' => true,
                    'tampil_navbar' => true,
                    'urutan' => $urutan + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('birokrasi_categories');
    }
};
