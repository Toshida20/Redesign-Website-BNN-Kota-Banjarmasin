<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('jenis')->default('berita')->after('status');
        });

        // Berita lama belum punya jenis; turunkan dari kategori media yang sudah menempel,
        // sisanya tetap jenis default Berita. Artikel & Siaran Pers bukan jenis, melainkan
        // kategori konten, sehingga tidak ikut diturunkan ke kolom jenis.
        $jenisPerSlug = [
            'berita-foto' => 'foto',
            'berita-video' => 'video',
        ];

        foreach ($jenisPerSlug as $slug => $jenis) {
            $ids = DB::table('article_category')
                ->join('categories', 'categories.id', '=', 'article_category.category_id')
                ->where('categories.slug', $slug)
                ->pluck('article_category.article_id');

            if ($ids->isNotEmpty()) {
                DB::table('articles')->whereIn('id', $ids)->update(['jenis' => $jenis]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};