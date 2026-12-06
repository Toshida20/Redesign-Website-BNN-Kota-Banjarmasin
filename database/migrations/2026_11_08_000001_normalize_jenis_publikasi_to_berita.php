<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Artikel & Siaran Pers kembali menjadi kategori konten, bukan jenis postingan.
        // Postingan lama yang sempat tercatat berjenis artikel/siaran-pers dikembalikan
        // ke jenis default Berita; kategori publikasinya tetap menempel sebagai jalurnya.
        DB::table('articles')
            ->whereIn('jenis', ['artikel', 'siaran-pers'])
            ->update(['jenis' => 'berita']);
    }

    public function down(): void
    {
        $jenisPerSlug = [
            'berita-artikel' => 'artikel',
            'berita-siaran-pers' => 'siaran-pers',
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
};