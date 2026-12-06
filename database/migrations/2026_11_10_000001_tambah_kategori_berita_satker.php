<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kategori induk satuan kerja. Penulis wajib menandai berita bidang mana pun dengan
        // kategori ini agar berita itu ikut tampil di halaman /satker.
        DB::table('categories')->updateOrInsert(
            ['slug' => 'berita-satker'],
            [
                'name' => 'Berita Satker',
                'description' => 'Berita satuan kerja dari bidang mana pun, ditandai penulis pada tiap berita bidang.',
                'color' => '#0ea5e9',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        $id = DB::table('categories')->where('slug', 'berita-satker')->value('id');

        if ($id) {
            DB::table('article_category')->where('category_id', $id)->delete();
            DB::table('categories')->where('id', $id)->delete();
        }
    }
};
