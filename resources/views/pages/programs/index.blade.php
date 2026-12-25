@extends('layouts.app')

@section('title', $seo['title'] ?? 'Program Kerja - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Program Kerja</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h1 class="page-hero-title">Program <span class="text-gradient">Kerja</span></h1>
                <p class="page-hero-desc mb-0">Seluruh program kerja dan kegiatan resmi yang dijalankan HIMASIKOM.</p>
            </div>
            <a href="{{ route('programs.documentation') }}" class="btn btn-white btn-lg">
                <i class="bi bi-images me-2"></i>Lihat Dokumentasi
            </a>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        {{-- Category Filter --}}
        @if($categories->count() > 0)
            <div class="d-flex flex-wrap gap-2 mb-5" data-aos="fade-up">
                <a href="{{ route('programs.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">Semua</a>
                @foreach($categories as $cat)
                    <a href="{{ route('programs.index', ['category' => $cat->slug]) }}"
                       class="btn btn-sm {{ request('category') === $cat->slug ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">
                        {{ $cat->name }}
                        <span class="badge bg-white text-primary ms-1">{{ $cat->programs_count }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Programs Grid --}}
        <div class="row g-4">
            @forelse($programs as $i => $program)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                    <div class="program-card h-100">
                        {{-- Thumbnail --}}
                        @if($program->thumbnail)
                            <div class="program-card-img" style="height:200px;overflow:hidden;border-radius:12px 12px 0 0;">
                                <img src="{{ $program->thumbnail_url }}" alt="{{ $program->name }}" class="img-fluid w-100 h-100" style="object-fit:cover;" loading="lazy">
                            </div>
                        @else
                            <div class="program-card-img-placeholder d-flex align-items-center justify-content-center" style="height:200px;background:linear-gradient(135deg,#1a56db,#0ea5e9);border-radius:12px 12px 0 0;">
                                <i class="bi bi-calendar-event text-white" style="font-size:3rem;opacity:0.6;"></i>
                            </div>
                        @endif

                        <div class="program-card-body p-4">
                            {{-- Status & Category --}}
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge" style="background:{{ $program->status_hex }}20;color:{{ $program->status_hex }};font-weight:600;font-size:0.75rem;">
                                    <span class="d-inline-block rounded-circle me-1" style="width:6px;height:6px;background:{{ $program->status_hex }};"></span>
                                    {{ $program->status_label }}
                                </span>
                                @if($program->category)
                                    <span class="badge bg-light text-secondary border">{{ $program->category->name }}</span>
                                @endif
                                @if($program->division)
                                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $program->division }}</span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-2">{{ $program->name }}</h5>
                            <p class="text-muted small mb-3" style="line-height:1.7;">{{ Str::limit($program->description, 100) }}</p>

                            {{-- Meta --}}
                            <div class="d-flex flex-wrap gap-3 text-muted mb-4" style="font-size:0.8rem;">
                                @if($program->year)
                                    <span><i class="bi bi-calendar me-1"></i>{{ $program->year }}</span>
                                @endif
                                @if($program->galleries_count ?? $program->galleries->count() > 0)
                                    <span><i class="bi bi-images me-1"></i>{{ $program->galleries->count() }} Foto</span>
                                @endif
                            </div>

                            <a href="{{ route('programs.show', $program->slug) }}" class="btn btn-read-more">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x text-muted" style="font-size:3rem;"></i>
                        <h5 class="mt-3 text-muted">Belum ada program kerja</h5>
                        <p class="text-muted">Program kerja akan segera diupdate.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($programs->hasPages())
            <div class="mt-5 d-flex justify-content-center" data-aos="fade-up">
                {{ $programs->links() }}
            </div>
        @endif

    </div>
</section>
@endsection
