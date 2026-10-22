@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Berita Utama',
    'categorySlug'  => $categorySlug ?? 'utama',
    'categoryDesc'  => $categoryDesc ?? 'Kumpulan berita utama seputar informasi dan kegiatan Badan Narkotika Nasional Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
