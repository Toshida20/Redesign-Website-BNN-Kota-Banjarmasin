<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom navbar di tabel kategori dilepas setelah navbar_items berdiri. Penempatan tidak ikut
 * dipindah lewat migrasi: NavbarStrukturSeeder yang menyusunnya, supaya database baru hasil
 * migrate --seed langsung punya navbar yang sama dengan database kerja.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['tampil_navbar', 'urutan_navbar']);
        });

        Schema::table('birokrasi_categories', function (Blueprint $table) {
            $table->dropColumn(['tampil_navbar', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('tampil_navbar')->default(false);
            $table->unsignedInteger('urutan_navbar')->default(0);
        });

        Schema::table('birokrasi_categories', function (Blueprint $table) {
            $table->boolean('tampil_navbar')->default(false);
            $table->unsignedInteger('urutan')->default(0);
        });
    }
};
