@extends('layouts.master')

@section('title', $categoryTitle . ' - BNN Kota Banjarmasin')

@section('content')
<div class="berita-page-wrapper">
    <!-- Hero Banner Kategori Berita -->
    <section class="berita-hero-banner" style="--hero-bg: url('{{ asset('images/background/public/bg-news-category.png') }}');">
        <div class="berita-hero-overlay"></div>
        <div class="container berita-hero-container">
            <span class="berita-category-label">Category</span>
            <h1 class="berita-category-title">{{ $categoryTitle }}</h1>
        </div>
    </section>

    <!-- Grid Card Daftar Berita -->
    <section class="berita-content-section">
        <div class="container py-5">
            <div class="row g-4 berita-grid">
                @forelse($articles as $article)
                    <div class="col-lg-4 col-md-6 col-12">
                        <article class="berita-card">
                            <div class="berita-card-img-wrap">
                                <img src="{{ $article['image'] ?? asset('images/contents/Berita-1.jpeg') }}" 
                                     alt="{{ $article['title'] }}" 
                                     class="berita-card-img" 
                                     loading="lazy">
                            </div>
                            <div class="berita-card-body">
                                <div class="berita-tags">
                                    @if(isset($article['tags']) && is_array($article['tags']))
                                        @foreach($article['tags'] as $tag)
                                            @php
                                                $tagUrl = \App\Http\Controllers\BeritaController::getTagUrl($tag);
                                            @endphp
                                            @if($tagUrl)
                                                <a href="{{ $tagUrl }}" class="berita-tag-item berita-tag-link">{{ $tag }}</a>
                                            @else
                                                <span class="berita-tag-item">{{ $tag }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="berita-tag-item">{{ $categoryTitle }}</span>
                                    @endif
                                </div>

                                <h2 class="berita-title">
                                    <a href="{{ isset($article['slug']) ? url('/berita/' . $article['slug']) : '#' }}">
                                        {{ $article['title'] }}
                                    </a>
                                </h2>

                                <p class="berita-excerpt">
                                    {{ $article['excerpt'] }}
                                </p>

                                <div class="berita-meta">
                                    <div class="berita-author">{{ $article['author'] ?? 'Humas BNN Kota' }}</div>
                                    <div class="berita-date">{{ $article['date'] ?? date('d M Y') }}</div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-light rounded-4 shadow-sm">
                            <i class="fa-regular fa-newspaper fa-3x text-muted mb-3"></i>
                            <h4 class="fw-bold text-dark">Belum Ada Berita</h4>
                            <p class="text-muted">Belum ada berita yang diterbitkan pada kategori {{ $categoryTitle }}.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
