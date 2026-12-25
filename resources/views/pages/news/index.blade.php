@extends('layouts.app')
@section('title', 'Berita - HIMASIKOM')

@section('content')
<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Berita</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h1 class="page-hero-title">Berita & <span class="text-gradient-navy">Informasi</span></h1>
                <p class="page-hero-desc">Informasi terkini seputar kegiatan dan perkembangan HIMASIKOM.</p>
            </div>
            <form action="{{ route('news.index') }}" method="GET" class="d-flex gap-2" style="min-width:260px;">
                <input type="text" name="q" value="{{ request('q', request('search')) }}" class="search-pill" placeholder="Cari berita...">
            </form>
        </div>
    </div>
</div>

<section class="section-gap">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if(request('q') || request('search'))
                <div class="mb-4 p-3 rounded-3" style="background:var(--gray-50);border:1px solid var(--gray-200);">
                    <small style="color:var(--gray-500);">Hasil pencarian untuk: <strong>"{{ request('q') }}"</strong></small>
                </div>
                @endif
                <div class="row g-4">
                    @forelse($news as $article)
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index%2)*80 }}">
                        <article class="card-news">
                            <div class="card-news-img">
                                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" loading="lazy">
                                @if($article->category)
                                <span style="position:absolute;top:12px;left:12px;" class="card-news-cat">{{ $article->category->name }}</span>
                                @endif
                            </div>
                            <div class="card-news-body">
                                <div class="card-news-meta mb-2">
                                    <span><i class="bi bi-calendar3"></i> {{ $article->published_at?->format('d M Y') }}</span>
                                    <span><i class="bi bi-clock"></i> {{ $article->reading_time }} mnt</span>
                                </div>
                                <h3 class="card-news-title">
                                    <a href="{{ route('news.show', $article->slug) }}" class="stretched-link">{{ $article->title }}</a>
                                </h3>
                                <p class="card-news-excerpt">{{ $article->excerpt_short }}</p>
                                <div class="card-news-meta mt-auto pt-2" style="border-top:1px solid var(--gray-100);">
                                    <span><i class="bi bi-eye"></i> {{ number_format($article->views_count) }}</span>
                                </div>
                            </div>
                        </article>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-newspaper" style="font-size:3rem;color:var(--gray-300);"></i>
                        <h5 class="mt-3" style="color:var(--gray-500);">Belum ada berita tersedia</h5>
                    </div>
                    @endforelse
                </div>
                @if($news->hasPages())
                <div class="mt-5 d-flex justify-content-center">{{ $news->links() }}</div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="sticky-top" style="top:92px;">
                    <div class="sidebar-box">
                        <div class="sidebar-box-title">Kategori</div>
                        @foreach($categories as $cat)
                        <a href="{{ route('news.category', $cat->slug) }}"
                           class="d-flex justify-content-between align-items-center py-2 text-decoration-none"
                           style="font-size:.86rem;color:{{ request()->route('slug')===$cat->slug ? 'var(--navy)' : 'var(--gray-700)' }};border-bottom:1px solid var(--gray-100);font-weight:{{ request()->route('slug')===$cat->slug ? '700' : '500' }};">
                            <span>{{ $cat->name }}</span>
                            <span class="badge" style="background:{{ request()->route('slug')===$cat->slug ? 'var(--navy)' : 'var(--gray-100)' }};color:{{ request()->route('slug')===$cat->slug ? '#fff' : 'var(--gray-500)' }};">{{ $cat->news_count }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
