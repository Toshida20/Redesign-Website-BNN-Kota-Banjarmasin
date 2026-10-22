@include('layouts.berita.template-kategori', [
    'categoryTitle' => $categoryTitle ?? 'Bidang Rehabilitasi',
    'categorySlug'  => $categorySlug ?? 'rehab',
    'categoryDesc'  => $categoryDesc ?? 'Layanan rehabilitasi medis dan sosial, pascarehabilitasi, serta pemulihan klien adiksi.',
    'articles'      => $articles ?? [],
])
