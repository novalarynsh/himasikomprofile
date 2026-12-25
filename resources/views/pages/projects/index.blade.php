@extends('layouts.app')

@section('title', $seo['title'] ?? 'Hasil Project - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Hasil Project</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Hasil <span class="text-gradient">Project</span></h1>
        <p class="page-hero-desc">Karya dan hasil project teknologi terbaik dari anggota HIMASIKOM.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        {{-- Filter Bar --}}
        @php $activeCategory = request('category', request('kategori')); @endphp
        @if($categories->count() > 0)
            <div class="d-flex flex-wrap gap-2 mb-5" data-aos="fade-up">
                <a href="{{ route('projects.index') }}" class="btn btn-sm {{ !$activeCategory ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">Semua</a>
                @foreach($categories as $cat)
                    <a href="{{ route('projects.index', ['category' => $cat->slug]) }}"
                       class="btn btn-sm {{ $activeCategory === $cat->slug ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Projects Grid --}}
        <div class="row g-4">
            @forelse($projects as $i => $project)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                    <div class="project-card h-100">
                        <div class="project-card-img">
                            <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" loading="lazy">
                            <div class="project-card-overlay">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-white btn-sm">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    @if($project->project_url)
                                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn btn-outline-white btn-sm">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Demo
                                        </a>
                                    @endif
                                    @if($project->github_url)
                                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="btn btn-outline-white btn-sm">
                                            <i class="bi bi-github me-1"></i>Code
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="project-card-body p-4">
                            @if($project->category)
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2">{{ $project->category->name }}</span>
                            @endif
                            <h5 class="fw-bold text-dark mb-2">{{ $project->title }}</h5>
                            <p class="text-muted small mb-3" style="line-height:1.7;">{{ Str::limit($project->description, 90) }}</p>

                            {{-- Tech Stack --}}
                            @if($project->tech_stack)
                                <div class="d-flex flex-wrap gap-1 mt-auto">
                                    @foreach(array_slice($project->tech_stack_array, 0, 4) as $tech)
                                        <span class="badge bg-light text-dark border" style="font-size:0.72rem;">{{ $tech }}</span>
                                    @endforeach
                                    @if(count($project->tech_stack_array) > 4)
                                        <span class="badge bg-light text-muted border" style="font-size:0.72rem;">+{{ count($project->tech_stack_array) - 4 }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-folder2-open text-muted" style="font-size:3rem;"></i>
                    <h5 class="mt-3 text-muted">Belum ada project tersedia</h5>
                    <p class="text-muted">Project akan segera ditambahkan.</p>
                </div>
            @endforelse
        </div>

        @if($projects->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $projects->links() }}
            </div>
        @endif

    </div>
</section>
@endsection
