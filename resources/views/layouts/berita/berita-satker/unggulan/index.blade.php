@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Unggulan',
    'categorySlug'  => $categorySlug ?? 'unggulan',
    'categoryDesc'  => $categoryDesc ?? 'Berita pilihan yang sedang tampil di sorotan utama halaman beranda Badan Narkotika Nasional Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
