@extends('layouts.app')

@section('title', $seo['title'] ?? $article->meta_title)
@section('meta_description', $seo['description'] ?? $article->meta_description)
@section('og_title', $article->title)
@section('og_description', $article->excerpt)
@section('og_image', $article->og_image ?? $article->thumbnail_url)

@section('content')
{{-- Page Hero --}}
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Berita</a></li>
                @if($article->category)
                    <li class="breadcrumb-item">
                        <a href="{{ route('news.category', $article->category->slug) }}">{{ $article->category->name }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($article->title, 40) }}</li>
            </ol>
        </nav>
    </div>
</section>

{{-- Article Body --}}
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            {{-- Main Article --}}
            <div class="col-lg-8">
                <article class="article-body" itemscope itemtype="https://schema.org/NewsArticle">

                    {{-- Category Badge --}}
                    @if($article->category)
                        <span class="badge mb-3" style="background: {{ $article->category->color ?? '#1a56db' }}; font-size: 0.8rem; padding: 0.4em 1em;">
                            {{ $article->category->name }}
                        </span>
                    @endif

                    {{-- Title --}}
                    <h1 class="article-title" itemprop="headline">{{ $article->title }}</h1>

                    {{-- Meta --}}
                    <div class="article-meta d-flex flex-wrap gap-3 align-items-center mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width:36px;height:36px;font-size:14px;font-weight:700;">
                                {{ strtoupper(substr($article->author ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark" style="font-size:0.9rem;" itemprop="author">{{ $article->author ?? 'Admin HIMASIKOM' }}</div>
                                <div class="text-muted" style="font-size:0.78rem;" itemprop="datePublished" content="{{ $article->published_at?->toIso8601String() }}">
                                    {{ $article->published_at?->translatedFormat('l, d F Y') }}
                                </div>
                            </div>
                        </div>
                        <div class="ms-auto d-flex gap-3 align-items-center text-muted" style="font-size:0.82rem;">
                            <span><i class="bi bi-eye me-1"></i>{{ number_format($article->views_count) }} views</span>
                            <span><i class="bi bi-clock me-1"></i>{{ $article->reading_time }} menit baca</span>
                        </div>
                    </div>

                    {{-- Pinned Notice --}}
                    @if($article->is_pinned)
                        <div class="alert alert-primary d-flex align-items-center gap-2 py-2 mb-4" role="alert">
                            <i class="bi bi-pin-angle-fill"></i>
                            <small>Berita ini dipinned oleh administrator</small>
                        </div>
                    @endif

                    {{-- Featured Image --}}
                    @if($article->thumbnail)
                        <div class="article-featured-image mb-4">
                            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="img-fluid rounded-3 w-100" style="max-height:500px;object-fit:cover;" itemprop="image">
                        </div>
                    @endif

                    {{-- Excerpt --}}
                    @if($article->excerpt)
                        <div class="article-excerpt p-4 rounded-3 mb-4" style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border-left: 4px solid #1a56db;">
                            <p class="mb-0 fw-medium text-primary-dark" style="font-size:1.05rem; line-height:1.7;">{{ $article->excerpt }}</p>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="article-content" itemprop="articleBody">
                        {!! $article->content !!}
                    </div>

                    {{-- Tags --}}
                    @php $articleTags = $article->tags ?? $article->meta_keywords; @endphp
                    @if($articleTags)
                        <div class="article-tags mt-5 pt-4 border-top">
                            <span class="text-muted me-2 fw-semibold"><i class="bi bi-tags me-1"></i>Tags:</span>
                            @foreach(array_filter(array_map('trim', explode(',', $articleTags))) as $tag)
                                <span class="badge bg-light text-secondary border me-1 mb-1" style="font-weight:500;">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Share --}}
                    <div class="article-share mt-5 pt-4 border-top">
                        <p class="fw-semibold text-dark mb-3"><i class="bi bi-share me-2"></i>Bagikan Artikel</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-facebook me-1"></i>Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(request()->url()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-twitter-x me-1"></i>Twitter
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-whatsapp me-1"></i>WhatsApp
                            </a>
                            <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-telegram me-1"></i>Telegram
                            </a>
                        </div>
                    </div>
                </article>

                {{-- Related News --}}
                @if($related && $related->count() > 0)
                    <div class="related-articles mt-5 pt-4 border-top">
                        <h4 class="fw-bold mb-4">Berita Terkait</h4>
                        <div class="row g-4">
                            @foreach($related as $rel)
                                <div class="col-md-4">
                                    <div class="news-card h-100">
                                        <div class="news-card-img">
                                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" loading="lazy">
                                        </div>
                                        <div class="news-card-body">
                                            @if($rel->category)
                                                <span class="news-card-category" style="background:{{ $rel->category->color ?? '#1a56db' }}">{{ $rel->category->name }}</span>
                                            @endif
                                            <h6 class="news-card-title">
                                                <a href="{{ route('news.show', $rel->slug) }}" class="stretched-link">{{ $rel->title }}</a>
                                            </h6>
                                            <div class="news-card-meta">
                                                <span>{{ $rel->published_at?->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sidebar sticky-top" style="top: 90px;">

                    {{-- Latest News --}}
                    <div class="sidebar-widget mb-4">
                        <h5 class="sidebar-widget-title">Berita Terbaru</h5>
                        @foreach($latestNews ?? [] as $item)
                            <div class="sidebar-news-item d-flex gap-3 mb-3 pb-3 border-bottom">
                                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="rounded-2 flex-shrink-0" style="width:70px;height:60px;object-fit:cover;">
                                <div>
                                    <h6 class="mb-1" style="font-size:0.85rem;font-weight:600;line-height:1.4;">
                                        <a href="{{ route('news.show', $item->slug) }}" class="text-dark text-decoration-none hover-primary">{{ Str::limit($item->title, 55) }}</a>
                                    </h6>
                                    <small class="text-muted">{{ $item->published_at?->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Categories --}}
                    <div class="sidebar-widget mb-4">
                        <h5 class="sidebar-widget-title">Kategori</h5>
                        @foreach($categories ?? [] as $cat)
                            <a href="{{ route('news.category', $cat->slug) }}"
                               class="d-flex align-items-center justify-content-between py-2 px-3 mb-2 rounded-2 text-decoration-none {{ request()->route('slug') === $cat->slug ? 'bg-primary text-white' : 'bg-light text-dark' }}"
                               style="font-size:0.88rem; transition: all 0.2s;">
                                <span><i class="bi bi-folder2 me-2"></i>{{ $cat->name }}</span>
                                <span class="badge {{ request()->route('slug') === $cat->slug ? 'bg-white text-primary' : 'bg-primary text-white' }}">{{ $cat->news_count }}</span>
                            </a>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
