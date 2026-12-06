<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Laporan Reformasi Birokrasi yang ditulis petugas.
 *
 * Mesinnya meniru berita (satu halaman daftar per kategori, halaman detail berisi Terkini,
 * Populer dan Tanggapan) tetapi datanya dipisah total: berita tetap di `articles`, laporan
 * birokrasi di sini. Kategori tidak dititip ke tabel `categories` milik berita, melainkan
 * disimpan sebagai kunci registry submenu di tabel pivot.
 *
 * Tanggapan punya tabel sendiri supaya `comments.article_id` tetap selalu terisi; kolomnya
 * ditiru persis agar mesin persetujuan (is_approved + permission_status) ikut terpakai.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_birokrasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('jenis')->default('laporan');
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
        });

        Schema::create('report_birokrasi_kategori', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_birokrasi_id')->constrained('report_birokrasi')->cascadeOnDelete();
            $table->string('kategori');
            $table->unique(['report_birokrasi_id', 'kategori']);
        });

        Schema::create('report_birokrasi_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('report_birokrasi_id')->constrained('report_birokrasi')->cascadeOnDelete();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->text('body');
            $table->boolean('is_approved')->default(false);
            $table->string('permission_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_birokrasi_comments');
        Schema::dropIfExists('report_birokrasi_kategori');
        Schema::dropIfExists('report_birokrasi');
    }
};
