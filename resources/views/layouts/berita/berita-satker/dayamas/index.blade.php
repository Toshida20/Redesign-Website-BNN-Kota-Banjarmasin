@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Bidang Pencegahan dan Pemberdayaan Masyarakat (Dayamas)',
    'categorySlug'  => $categorySlug ?? 'dayamas',
    'categoryDesc'  => $categoryDesc ?? 'Informasi program P4GN, advokasi, dan pemberdayaan masyarakat anti-narkoba.',
    'articles'      => $articles ?? [],
])
