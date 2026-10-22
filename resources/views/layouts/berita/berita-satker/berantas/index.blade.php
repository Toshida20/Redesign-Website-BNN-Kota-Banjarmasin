@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Bidang Pemberantasan',
    'categorySlug'  => $categorySlug ?? 'berantas',
    'categoryDesc'  => $categoryDesc ?? 'Operasi penindakan hukum dan pencegahan peredaran gelap narkotika di wilayah Kota Banjarmasin.',
    'articles'      => $articles ?? [],
])
