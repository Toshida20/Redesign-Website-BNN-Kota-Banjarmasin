<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom `jenis` pada laporan LHKPN (statistic_reports) supaya form
     * Tambahkan Postingan LHKPN punya pilihan Jenis Postingan seperti Berita.
     * Nullable agar seluruh baris lama tetap aman tanpa reseed.
     */
    public function up(): void
    {
        Schema::table('statistic_reports', function (Blueprint $table) {
            if (!Schema::hasColumn('statistic_reports', 'jenis')) {
                $table->string('jenis')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('statistic_reports', function (Blueprint $table) {
            if (Schema::hasColumn('statistic_reports', 'jenis')) {
                $table->dropColumn('jenis');
            }
        });
    }
};