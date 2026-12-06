@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Berita Satker',
    'categorySlug'  => $categorySlug ?? 'berita-satker',
    'categoryDesc'  => $categoryDesc ?? 'Berita satuan kerja dari bidang mana pun; penulis menandai berita bidangnya dengan kategori ini.',
    'articles'      => $articles ?? [],
])
