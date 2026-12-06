@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Video',
    'categorySlug'  => $categorySlug ?? 'video',
    'categoryDesc'  => $categoryDesc ?? 'Dokumentasi video kegiatan dan sosialisasi Badan Narkotika Nasional Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
