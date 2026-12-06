@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Bidang Sub Bagian Umum',
    'categorySlug'  => $categorySlug ?? 'kasubbag-umum',
    'categoryDesc'  => $categoryDesc ?? 'Berita dan informasi terkini dari Sub Bagian Umum BNN Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
