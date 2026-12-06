<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organization_members', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->default('struktur'); // 'struktur', 'satker'
            $table->string('kode')->unique(); // 'kepala', 'kasubbag-umum', 'katim-pemberantasan', 'katim-p2m', 'katim-rehabilitasi', 'satker-kasubbag-umum', dll.
            $table->string('label'); // 'Kepala', 'Kasubbag Umum', dll.
            $table->string('nama')->nullable();
            $table->string('pangkat')->nullable();
            $table->string('nip_nrp')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('foto')->nullable();
            $table->string('gambar_struktur')->nullable(); // Khusus satuan kerja
            $table->text('deskripsi')->nullable();
            $table->text('tugas')->nullable();
            $table->text('fungsi')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_members');
    }
};
