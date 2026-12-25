@extends('layouts.app')

@section('title', $seo['title'] ?? $project->title . ' - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Hasil Project</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($project->title, 35) }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            {{-- Main Content --}}
            <div class="col-lg-8">
                {{-- Main Image --}}
                @if($project->thumbnail)
                    <div class="mb-4 rounded-4 overflow-hidden shadow-sm">
                        <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" class="img-fluid w-100" style="max-height:480px;object-fit:cover;">
                    </div>
                @endif

                {{-- Title & Badges --}}
                @if($project->category)
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-3">{{ $project->category->name }}</span>
                @endif
                <h1 class="fw-bold text-dark mb-3" style="font-size:2rem;">{{ $project->title }}</h1>

                {{-- CTA Links --}}
                @if($project->project_url || $project->github_url)
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                                <i class="bi bi-box-arrow-up-right me-2"></i>Lihat Demo Live
                            </a>
                        @endif
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="btn btn-outline-dark">
                                <i class="bi bi-github me-2"></i>Source Code
                            </a>
                        @endif
                    </div>
                @endif

                {{-- Description --}}
                <div class="article-content">
                    {!! $project->description !!}
                </div>

                {{-- Gallery --}}
                @if(count($project->gallery_images ?? []) > 0)
                    <div class="mt-5 pt-4 border-top">
                        <h4 class="fw-bold mb-4">Galeri Project</h4>
                        <div class="row g-3">
                            @foreach($project->gallery_images as $img)
                                @php
                                    $imgUrl = \Illuminate\Support\Str::startsWith($img, ['http://', 'https://'])
                                        ? $img
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($img);
                                @endphp
                                <div class="col-6 col-md-4">
                                    <div data-full="{{ $imgUrl }}" data-caption="{{ $project->title }}" class="gallery-lightbox-trigger d-block rounded-3 overflow-hidden" style="height:150px;cursor:pointer;">
                                        <img src="{{ $imgUrl }}" alt="{{ $project->title }}" class="img-fluid w-100 h-100" style="object-fit:cover;transition:transform 0.3s;" loading="lazy">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Awards --}}
                @if($project->award || $project->awards)
                    <div class="mt-5 pt-4 border-top">
                        <h4 class="fw-bold mb-4"><i class="bi bi-trophy text-warning me-2"></i>Penghargaan</h4>
                        <div class="p-4 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-25">
                            <p class="mb-0 text-dark">{{ $project->award ?? $project->awards }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:90px;">

                    {{-- Project Info Card --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white fw-semibold">
                            <i class="bi bi-info-circle me-2"></i>Informasi Project
                        </div>
                        <div class="card-body p-0">
                            @php
                                $teamText = is_array($project->team_members) 
                                    ? implode(', ', array_filter($project->team_members)) 
                                    : ($project->team_members ?: '-');
                                $yearText = $project->start_date ? $project->start_date->format('Y') : ($project->year ?? '-');
                            @endphp
                            @foreach([
                                ['label' => 'Kategori', 'value' => $project->category?->name ?? '-', 'icon' => 'tag'],
                                ['label' => 'Tim', 'value' => $teamText ?: '-', 'icon' => 'people'],
                                ['label' => 'Tahun', 'value' => $yearText, 'icon' => 'calendar'],
                                ['label' => 'Status', 'value' => ucfirst($project->status ?? 'Selesai'), 'icon' => 'check-circle'],
                            ] as $info)
                                <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom">
                                    <i class="bi bi-{{ $info['icon'] }} text-primary"></i>
                                    <div>
                                        <div class="text-muted" style="font-size:0.75rem;">{{ $info['label'] }}</div>
                                        <div class="fw-semibold text-dark" style="font-size:0.88rem;">{{ $info['value'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tech Stack --}}
                    @if($project->tech_stack)
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-light fw-semibold">
                                <i class="bi bi-code-slash me-2 text-primary"></i>Teknologi
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($project->tech_stack_array as $tech)
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Related Projects --}}
                    @if(!empty($relatedProjects) && $relatedProjects->count() > 0)
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light fw-semibold">Project Terkait</div>
                            <div class="card-body p-3">
                                @foreach($relatedProjects as $relItem)
                                    <a href="{{ route('projects.show', $relItem->slug) }}" class="d-flex gap-3 mb-3 pb-3 border-bottom text-decoration-none">
                                        <img src="{{ $relItem->thumbnail_url }}" alt="{{ $relItem->title }}" class="rounded-2 flex-shrink-0" style="width:60px;height:55px;object-fit:cover;">
                                        <div>
                                            <h6 class="text-dark mb-1" style="font-size:0.83rem;font-weight:600;line-height:1.4;">{{ Str::limit($relItem->title, 45) }}</h6>
                                            @if($relItem->category)
                                                <small class="text-primary">{{ $relItem->category->name }}</small>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Back Button --}}
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-primary w-100 mt-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Project
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
