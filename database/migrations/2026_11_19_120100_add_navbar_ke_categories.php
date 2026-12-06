<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kategori berita yang boleh muncul di dropdown navbar.
 *
 * Enam item flyout "Berita Satker" hari ini ditulis tangan di Blade navbar, sehingga kategori
 * baru buatan author tidak pernah muncul di sana. Kolom ini memindahkan daftar itu ke database:
 * `tampil_navbar` menyalakan itemnya, `urutan_navbar` menyusunnya. Nilainya diisi persis seperti
 * urutan navbar lama supaya tampilan tidak berubah saat Blade-nya diganti loop.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('tampil_navbar')->default(false);
            $table->unsignedInteger('urutan_navbar')->nullable();
        });

        // Enam item flyout lama, urut seperti navbar hari ini. Empat bidang pernah ditambahkan
        // langsung di database dev tanpa migrasi, jadi barisnya dibuat bila belum ada.
        $flyout = [
            ['bidang-sub-bagian-umum', 'Bidang Sub Bagian Umum', 'Berita dan informasi terkini dari Sub Bagian Umum BNN Kota Banjarmasin.', '#6366f1'],
            ['bidang-pencegahan-dan-pemberdayaan-masyarakat', 'Bidang Pencegahan dan Pemberdayaan Masyarakat', 'Informasi program P4GN, advokasi, dan pemberdayaan masyarakat anti-narkoba.', '#0ea5e9'],
            ['bidang-rehabilitasi', 'Bidang Rehabilitasi', 'Layanan rehabilitasi medis dan sosial, pascarehabilitasi, serta pemulihan klien adiksi.', '#10b981'],
            ['bidang-pemberantasan', 'Bidang Pemberantasan', 'Operasi penindakan hukum dan pencegahan peredaran gelap narkotika di wilayah Kota Banjarmasin.', '#ef4444'],
            ['berita-utama', 'Berita Utama', 'Kumpulan berita utama seputar informasi dan kegiatan BNN Kota Banjarmasin.', '#0084ff'],
            ['berita-kegiatan', 'Berita Kegiatan', 'Dokumentasi dan liputan kegiatan operasional, sosialisasi, dan penyuluhan BNN Kota Banjarmasin.', '#10b981'],
        ];

        foreach ($flyout as $urutan => [$slug, $name, $description, $color]) {
            if (! DB::table('categories')->where('slug', $slug)->exists()) {
                DB::table('categories')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'color' => $color,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('categories')->where('slug', $slug)->update([
                'name' => $name,
                'tampil_navbar' => true,
                'urutan_navbar' => $urutan + 1,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['urutan_navbar', 'tampil_navbar']);
        });
    }
};
