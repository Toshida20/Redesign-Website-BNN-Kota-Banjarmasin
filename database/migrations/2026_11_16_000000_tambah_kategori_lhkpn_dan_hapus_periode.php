<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Kategori topik publikasi LHKPN. Periodik & Khusus ikut menjadi kategori karena
     * keduanya menandai pelaporan yang dibahas, bukan bentuk penyajian kontennya.
     */
    private array $kategori = [
        'LHKPN Periodik',
        'LHKPN Khusus',
        'Kepatuhan Pelaporan',
        'Regulasi LHKPN',
        'Panduan LHKPN',
        'Rekapitulasi LHKPN',
    ];

    public function up(): void
    {
        foreach ($this->kategori as $nama) {
            DB::table('lhkpn_categories')->updateOrInsert(
                ['slug' => Str::slug($nama)],
                ['name' => $nama, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Periode tahun tidak dipakai lagi; publikasi cukup diurutkan dari tanggal unggah.
        foreach (['statistic_reports', 'lhkpn_reports'] as $tabel) {
            if (Schema::hasColumn($tabel, 'periode')) {
                Schema::table($tabel, fn ($table) => $table->dropColumn('periode'));
            }
        }
    }

    public function down(): void
    {
        DB::table('lhkpn_categories')->whereIn('name', $this->kategori)->delete();

        foreach (['statistic_reports', 'lhkpn_reports'] as $tabel) {
            if (!Schema::hasColumn($tabel, 'periode')) {
                Schema::table($tabel, fn ($table) => $table->string('periode')->nullable());
            }
        }
    }
};
