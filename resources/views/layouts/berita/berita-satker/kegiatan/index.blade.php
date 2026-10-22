@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Berita Kegiatan',
    'categorySlug'  => $categorySlug ?? 'kegiatan',
    'categoryDesc'  => $categoryDesc ?? 'Dokumentasi dan liputan kegiatan operasional, sosialisasi, dan penyuluhan BNN Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
