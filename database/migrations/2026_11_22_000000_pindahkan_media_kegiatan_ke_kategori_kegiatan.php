<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update berkas kegiatan yang sudah ada di media_libraries ke kategori 'kegiatan'
        DB::table('media_libraries')
            ->where('file_path', 'like', '%kegiatan%')
            ->update(['category' => 'kegiatan']);

        // 2. Pastikan 4 gambar kegiatan bawaan hadir di media_libraries khusus kategori kegiatan
        $kegiatansBawaan = [
            [
                'file_path' => 'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg',
                'file_name' => 'deteksi-dini-supir.jpeg',
                'file_size' => '95 KB',
                'file_type' => 'image/jpeg',
                'category' => 'kegiatan',
            ],
            [
                'file_path' => 'storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg',
                'file_name' => 'jumat-bersinar-smpn3.jpg',
                'file_size' => '110 KB',
                'file_type' => 'image/jpeg',
                'category' => 'kegiatan',
            ],
            [
                'file_path' => 'storage/kegiatan/bawaan/rapat.jpeg',
                'file_name' => 'rapat.jpeg',
                'file_size' => '88 KB',
                'file_type' => 'image/jpeg',
                'category' => 'kegiatan',
            ],
            [
                'file_path' => 'storage/kegiatan/bawaan/jumat-bersinar-smpn3-foto2.jpeg',
                'file_name' => 'jumat-bersinar-smpn3-foto2.jpeg',
                'file_size' => '120 KB',
                'file_type' => 'image/jpeg',
                'category' => 'kegiatan',
            ],
        ];

        $now = now();
        foreach ($kegiatansBawaan as $item) {
            $existing = DB::table('media_libraries')->where('file_path', $item['file_path'])->first();
            if ($existing) {
                DB::table('media_libraries')
                    ->where('id', $existing->id)
                    ->update(['category' => 'kegiatan']);
            } else {
                DB::table('media_libraries')->insert(array_merge($item, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('media_libraries')
            ->where('category', 'kegiatan')
            ->update(['category' => 'berita']);
    }
};
