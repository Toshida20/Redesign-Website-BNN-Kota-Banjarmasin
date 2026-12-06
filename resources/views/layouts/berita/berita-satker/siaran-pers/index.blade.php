@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Siaran Pers',
    'categorySlug'  => $categorySlug ?? 'siaran-pers',
    'categoryDesc'  => $categoryDesc ?? 'Pengumuman dan pernyataan resmi Badan Narkotika Nasional Kota Banjarmasin untuk media massa.',
    'articles'      => $articles ?? [],
])
