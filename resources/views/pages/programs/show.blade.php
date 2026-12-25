@extends('layouts.app')

@section('title', $seo['title'] ?? $program->name . ' - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('programs.index') }}">Program Kerja</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($program->name, 35) }}</li>
            </ol>
        </nav>
        <div class="d-flex gap-2 mb-3 flex-wrap">
            <span class="badge" style="background:{{ $program->status_hex }}20;color:{{ $program->status_hex }};font-weight:600;font-size:0.8rem;padding:6px 14px;border-radius:50px;">
                <span class="d-inline-block rounded-circle me-1" style="width:7px;height:7px;background:{{ $program->status_hex }};"></span>
                {{ $program->status_label }}
            </span>
            @if($program->category)
                <span class="badge bg-light text-secondary border px-3 py-2" style="border-radius:50px;">{{ $program->category->name }}</span>
            @endif
            @if($program->division)
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="border-radius:50px;">{{ $program->division }}</span>
            @endif
        </div>
        <h1 class="page-hero-title">{{ $program->name }}</h1>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            {{-- Main Content --}}
            <div class="col-lg-8">
                {{-- Thumbnail --}}
                @if($program->thumbnail)
                    <div class="mb-4 rounded-4 overflow-hidden shadow-sm">
                        <img src="{{ $program->thumbnail_url }}" alt="{{ $program->name }}" class="img-fluid w-100" style="max-height:480px;object-fit:cover;">
                    </div>
                @endif

                {{-- Deskripsi --}}
                <div class="article-content mb-5">
                    <h4 class="fw-bold mb-3">Tentang Program</h4>
                    <p style="font-size:1.05rem;line-height:1.8;color:var(--gray-700);">
                        {{ $program->description }}
                    </p>

                    @if($program->detail)
                        <div class="mt-4">
                            {!! $program->detail !!}
                        </div>
                    @endif
                </div>

                {{-- Galeri Dokumentasi Program --}}
                @if($program->galleries && $program->galleries->count() > 0)
                    <div class="mt-5 pt-4 border-top">
                        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                            <h4 class="fw-bold mb-0">Dokumentasi Kegiatan</h4>
                            <a href="{{ route('programs.documentation', ['program' => $program->slug]) }}" class="btn btn-sm btn-outline-primary">
                                Lihat Semua Foto ({{ $program->galleries->count() }})
                            </a>
                        </div>
                        <div class="row g-3">
                            @foreach($program->galleries->take(6) as $gallery)
                                <div class="col-6 col-md-4">
                                    <div class="gallery-grid-item gallery-lightbox-trigger rounded-3 overflow-hidden"
                                         data-full="{{ $gallery->image_url }}"
                                         data-caption="{{ $gallery->caption ?? $program->name }}"
                                         style="height:150px;cursor:pointer;">
                                        <img src="{{ $gallery->thumbnail_url }}" alt="{{ $gallery->caption ?? '' }}" class="img-fluid w-100 h-100" style="object-fit:cover;" loading="lazy">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:90px;">

                    {{-- Informasi Detail Card --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;overflow:hidden;">
                        <div class="card-header bg-primary text-white fw-semibold py-3">
                            <i class="bi bi-info-circle me-2"></i>Informasi Program
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @if($program->status_label)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <span class="text-muted"><i class="bi bi-flag me-2"></i>Status</span>
                                        <span class="fw-semibold">{{ $program->status_label }}</span>
                                    </li>
                                @endif
                                @if($program->division)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <span class="text-muted"><i class="bi bi-diagram-3 me-2"></i>Divisi</span>
                                        <span class="fw-semibold">{{ $program->division }}</span>
                                    </li>
                                @endif
                                @if($program->period)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <span class="text-muted"><i class="bi bi-calendar3 me-2"></i>Periode</span>
                                        <span class="fw-semibold">{{ $program->period }}</span>
                                    </li>
                                @endif
                                @if($program->start_date)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <span class="text-muted"><i class="bi bi-calendar-event me-2"></i>Waktu</span>
                                        <span class="fw-semibold">{{ $program->start_date->format('d M Y') }}{{ $program->end_date ? ' - ' . $program->end_date->format('d M Y') : '' }}</span>
                                    </li>
                                @endif
                                @if($program->pic_name)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <span class="text-muted"><i class="bi bi-person me-2"></i>Penanggung Jawab</span>
                                        <span class="fw-semibold">{{ $program->pic_name }}</span>
                                    </li>
                                @endif
                                @if($program->participant_count)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <span class="text-muted"><i class="bi bi-people me-2"></i>Peserta</span>
                                        <span class="fw-semibold">{{ number_format((int) $program->participant_count) }} Orang</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    {{-- Program Terkait --}}
                    @if($relatedPrograms && $relatedPrograms->count() > 0)
                        <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;overflow:hidden;">
                            <div class="card-header bg-white fw-bold py-3 border-bottom">
                                Program Terkait
                            </div>
                            <div class="card-body">
                                @foreach($relatedPrograms as $rel)
                                    <a href="{{ route('programs.show', $rel->slug) }}" class="d-flex gap-3 mb-3 pb-3 border-bottom text-decoration-none text-dark">
                                        @if($rel->thumbnail)
                                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->name }}" class="rounded-2" style="width:60px;height:60px;object-fit:cover;flex-shrink:0;">
                                        @else
                                            <div class="rounded-2 d-flex align-items-center justify-content-center bg-light text-primary" style="width:60px;height:60px;flex-shrink:0;">
                                                <i class="bi bi-calendar-event"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="fw-bold mb-1" style="font-size:0.9rem;">{{ Str::limit($rel->name, 45) }}</h6>
                                            <small class="text-muted">{{ $rel->division ?? $rel->category?->name ?? 'HIMASIKOM' }}</small>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('programs.index') }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-arrow-left me-2"></i>Semua Program Kerja
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
