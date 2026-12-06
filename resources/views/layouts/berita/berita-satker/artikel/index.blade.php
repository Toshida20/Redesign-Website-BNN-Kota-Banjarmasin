@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Artikel',
    'categorySlug'  => $categorySlug ?? 'artikel',
    'categoryDesc'  => $categoryDesc ?? 'Tulisan artikel seputar program P4GN dan isu narkotika dari Badan Narkotika Nasional Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
