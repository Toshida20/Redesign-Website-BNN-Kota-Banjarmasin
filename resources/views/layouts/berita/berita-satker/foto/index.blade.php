@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Foto',
    'categorySlug'  => $categorySlug ?? 'foto',
    'categoryDesc'  => $categoryDesc ?? 'Dokumentasi foto kegiatan Badan Narkotika Nasional Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
