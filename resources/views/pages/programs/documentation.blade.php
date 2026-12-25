@extends('layouts.app')

@section('title', $seo['title'] ?? 'Dokumentasi Kegiatan - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('programs.index') }}">Program Kerja</a></li>
                <li class="breadcrumb-item active">Dokumentasi</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Dokumentasi <span class="text-gradient">Kegiatan</span></h1>
        <p class="page-hero-desc">Galeri foto dan dokumentasi dari seluruh program kerja dan kegiatan HIMASIKOM.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        {{-- Filter by Program --}}
        @if($programs->count() > 0)
            <div class="d-flex flex-wrap gap-2 mb-5" data-aos="fade-up">
                <a href="{{ route('programs.documentation') }}"
                   class="btn btn-sm {{ !request('program') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">
                    Semua Program
                </a>
                @foreach($programs as $prog)
                    <a href="{{ route('programs.documentation', ['program' => $prog->slug]) }}"
                       class="btn btn-sm {{ request('program') === $prog->slug ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">
                        {{ $prog->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Gallery Grid --}}
        <div class="row g-3">
            @forelse($galleries as $i => $item)
                <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 60 }}">
                    <div class="gallery-card" style="position:relative; border-radius:12px; overflow:hidden; aspect-ratio:4/3; cursor:pointer;">
                        <img src="{{ $item->thumbnail_url }}"
                             alt="{{ $item->caption ?? $item->program?->name }}"
                             class="gallery-lightbox-trigger img-fluid w-100 h-100"
                             data-full="{{ $item->image_url }}"
                             data-caption="{{ $item->caption }}"
                             style="object-fit:cover; transition:transform 0.4s;" loading="lazy">
                        <div class="gallery-card-overlay">
                            @if($item->program)
                                <span class="badge bg-primary" style="font-size:0.72rem;">{{ $item->program->name }}</span>
                            @endif
                            @if($item->caption)
                                <p class="text-white small mb-0 mt-1 fw-semibold">{{ Str::limit($item->caption, 40) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-images text-muted" style="font-size:3rem; opacity:0.4;"></i>
                    <h5 class="mt-3 text-muted fw-semibold">Belum ada dokumentasi</h5>
                    <p class="text-muted">Foto kegiatan akan ditambahkan setelah program berjalan.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($galleries->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $galleries->links() }}
            </div>
        @endif

    </div>
</section>
@endsection

@push('styles')
<style>
.gallery-card:hover img { transform: scale(1.08); }
.gallery-card-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, transparent 50%);
    opacity: 0; transition: opacity 0.3s;
    display: flex; flex-direction: column;
    justify-content: flex-end; padding: 1rem;
}
.gallery-card:hover .gallery-card-overlay { opacity: 1; }
</style>
@endpush
