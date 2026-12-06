<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Wadah tunggal isi navbar beranda. Sebelumnya daftar dropdown tersebar: sebagian tertulis di
 * Blade (ORGANISASI, LAYANAN, Foto/Video/Artikel/Siaran Pers) dan sebagian lagi memakai kolom
 * tampil_navbar di tabel kategori. Selama begitu editor tidak bisa memindahkan apa pun antar
 * menu, karena yang bisa ia atur hanya centang kategori berita.
 *
 * Satu baris = satu item dropdown. `menu` diisi kunci salah satu dari tujuh menu navbar; baris
 * dengan `menu` kosong belum dipakai dan muncul di sidebar "Menu yang tersedia". `parent_id`
 * dipakai satu tingkat saja: grup seperti "Berita Satker" punya anak, anaknya tidak beranak lagi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbar_items', function (Blueprint $table) {
            $table->id();
            $table->string('menu', 30)->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('navbar_items')->cascadeOnDelete();
            $table->string('source', 20);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('label', 120)->nullable();
            $table->string('url', 255)->nullable();
            $table->boolean('is_group')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['menu', 'parent_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navbar_items');
    }
};
