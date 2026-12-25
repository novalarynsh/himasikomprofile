@extends('layouts.app')

@section('title', $seo['title'] ?? 'Berita Kategori - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Berita</a></li>
                <li class="breadcrumb-item active">{{ $category->name }}</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Kategori: <span class="text-gradient">{{ $category->name }}</span></h1>
        @if($category->description)
            <p class="page-hero-desc">{{ $category->description }}</p>
        @endif
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if($news->count() > 0)
                    <div class="row g-4">
                        @foreach($news as $i => $item)
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i % 2) * 100 }}">
                                <div class="news-card h-100">
                                    <div class="news-card-img">
                                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy">
                                    </div>
                                    <div class="news-card-body">
                                        @if($item->category)
                                            <span class="news-card-category" style="background:{{ $item->category->color ?? '#1a56db' }}">{{ $item->category->name }}</span>
                                        @endif
                                        <h5 class="news-card-title">
                                            <a href="{{ route('news.show', $item->slug) }}" class="stretched-link">{{ $item->title }}</a>
                                        </h5>
                                        <p class="news-card-excerpt">{{ $item->excerpt_short }}</p>
                                        <div class="news-card-meta">
                                            <span><i class="bi bi-calendar me-1"></i>{{ $item->published_at?->format('d M Y') }}</span>
                                            <span><i class="bi bi-eye me-1"></i>{{ number_format($item->views_count) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 d-flex justify-content-center">{{ $news->links() }}</div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-newspaper text-muted" style="font-size:3rem;"></i>
                        <h5 class="mt-3 text-muted">Belum ada berita di kategori ini</h5>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="sticky-top" style="top:90px;">
                    <div class="sidebar-widget mb-4">
                        <h5 class="sidebar-widget-title">Kategori Lainnya</h5>
                        @foreach($categories as $cat)
                            <a href="{{ route('news.category', $cat->slug) }}"
                               class="d-flex align-items-center justify-content-between py-2 px-3 mb-2 rounded-2 text-decoration-none {{ $cat->id === $category->id ? 'bg-primary text-white' : 'bg-light text-dark' }}"
                               style="font-size:0.88rem; transition: all 0.2s;">
                                <span><i class="bi bi-folder2 me-2"></i>{{ $cat->name }}</span>
                                <span class="badge {{ $cat->id === $category->id ? 'bg-white text-primary' : 'bg-primary text-white' }}">{{ $cat->news_count }}</span>
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('news.index') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-left me-2"></i>Semua Berita
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
