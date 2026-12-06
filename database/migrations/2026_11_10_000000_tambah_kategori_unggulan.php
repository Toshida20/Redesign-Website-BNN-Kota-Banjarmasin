<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kategori yang menandai berita tampil di sorotan besar halaman beranda.
        DB::table('categories')->updateOrInsert(
            ['slug' => 'berita-unggulan'],
            [
                'name' => 'Unggulan',
                'description' => 'Berita pilihan yang tampil di sorotan utama halaman beranda.',
                'color' => '#f59e0b',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        $id = DB::table('categories')->where('slug', 'berita-unggulan')->value('id');

        if ($id) {
            DB::table('article_category')->where('category_id', $id)->delete();
            DB::table('categories')->where('id', $id)->delete();
        }
    }
};
