@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Kassubag Umum',
    'categorySlug'  => $categorySlug ?? 'kassubag-umum',
    'categoryDesc'  => $categoryDesc ?? 'Berita dan informasi terkini dari Sub Bagian Umum BNN Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
