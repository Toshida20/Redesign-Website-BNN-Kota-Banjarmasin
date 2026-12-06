<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media_libraries', function (Blueprint $table) {
            $table->id();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_size')->nullable();
            $table->string('file_type')->default('image');
            $table->timestamps();
        });

        // Seed data pustaka media awal dari koleksi konten yang ada
        $now = now();
        $initialMedia = [
            [
                'file_path' => '/storage/slider/contoh/content-1-slideshow.avif',
                'file_name' => 'content-1-slideshow.avif',
                'file_size' => '82 KB',
                'file_type' => 'image/avif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'file_path' => '/storage/slider/contoh/content-2-slideshow.avif',
                'file_name' => 'content-2-slideshow.avif',
                'file_size' => '103 KB',
                'file_type' => 'image/avif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'file_path' => '/storage/slider/contoh/content-3-slideshow.avif',
                'file_name' => 'content-3-slideshow.avif',
                'file_size' => '75 KB',
                'file_type' => 'image/avif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'file_path' => '/storage/kegiatan/contoh/deteksi-dini-supir.jpeg',
                'file_name' => 'deteksi-dini-supir.jpeg',
                'file_size' => '95 KB',
                'file_type' => 'image/jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'file_path' => '/storage/kegiatan/contoh/jumat-bersinar-smpn3.jpg',
                'file_name' => 'jumat-bersinar-smpn3.jpg',
                'file_size' => '110 KB',
                'file_type' => 'image/jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'file_path' => '/storage/kegiatan/contoh/rapat.jpeg',
                'file_name' => 'rapat.jpeg',
                'file_size' => '88 KB',
                'file_type' => 'image/jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'file_path' => '/storage/kegiatan/contoh/jumat-bersinar-smpn3-foto2.jpeg',
                'file_name' => 'jumat-bersinar-smpn3-foto2.jpeg',
                'file_size' => '120 KB',
                'file_type' => 'image/jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('media_libraries')->insert($initialMedia);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_libraries');
    }
};
