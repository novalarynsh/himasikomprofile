@extends('layouts.app')
@section('title', $seo['title'] ?? 'Galeri ' . $program->name . ' - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('gallery.index') }}">Galeri</a></li>
                <li class="breadcrumb-item active">{{ $program->name }}</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Galeri: <span class="text-gradient-navy">{{ $program->name }}</span></h1>
        <p class="page-hero-desc">{{ $program->description }}</p>
    </div>
</div>

<section class="section-gap">
    <div class="container">
        @if($programs->count() > 0)
        <div class="d-flex flex-wrap gap-2 mb-5" data-aos="fade-up">
            <a href="{{ route('gallery.index') }}" class="btn-ghost" style="font-size:.8rem;padding:8px 18px;">Semua</a>
            @foreach($programs as $prog)
            <a href="{{ route('gallery.by_program', $prog->slug) }}" class="btn-{{ $prog->id === $program->id ? 'primary-solid' : 'ghost' }}" style="font-size:.8rem;padding:8px 18px;">{{ $prog->name }}</a>
            @endforeach
        </div>
        @endif

        <div class="row g-3">
            @forelse($galleries as $i => $item)
            <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ ($i%4)*50 }}">
                <div class="gallery-grid-item gallery-lightbox-trigger"
                     data-full="{{ $item->image_url }}"
                     data-caption="{{ $item->caption ?? $program->name }}">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->caption ?? '' }}" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="bi bi-zoom-in text-white" style="font-size:1.2rem;margin-bottom:4px;"></i>
                        @if($item->caption ?? $program->name)
                        <div class="gallery-caption">{{ Str::limit($item->caption ?? $program->name, 35) }}</div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-images" style="font-size:3rem;color:var(--gray-300);"></i>
                <h5 class="mt-3" style="color:var(--gray-500);">Belum ada foto untuk kegiatan ini</h5>
                <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary btn-sm mt-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Semua Galeri
                </a>
            </div>
            @endforelse
        </div>
        @if($galleries->hasPages())
        <div class="mt-5 d-flex justify-content-center">{{ $galleries->links() }}</div>
        @endif
    </div>
</section>
@endsection
