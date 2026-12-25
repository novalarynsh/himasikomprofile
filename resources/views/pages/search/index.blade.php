@extends('layouts.app')

@section('title', $seo['title'] ?? 'Pencarian - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<section class="page-hero page-hero-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Pencarian</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Hasil <span class="text-gradient">Pencarian</span></h1>
        @if($query)
            <p class="page-hero-desc">Menampilkan <strong>{{ $totalCount }}</strong> hasil untuk kata kunci "<strong>{{ $query }}</strong>"</p>
        @endif
    </div>
</section>

<section class="section-padding">
    <div class="container">
        {{-- Search Form --}}
        <div class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-lg-6">
                <form action="{{ route('search') }}" method="GET">
                    <div class="input-group input-group-lg shadow-sm">
                        <input type="text" name="q" value="{{ $query }}" class="form-control border-end-0"
                               placeholder="Cari berita, event, project, program kerja, prestasi..." autofocus>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search me-2"></i>Cari
                        </button>
                    </div>
                </form>
                @if(strlen($query) > 0 && strlen($query) < 3)
                    <div class="text-muted text-center mt-2 small">Masukkan minimal 3 karakter untuk mencari.</div>
                @endif
            </div>
        </div>

        {{-- Results --}}
        @if($query && strlen($query) >= 3)
            @if($totalCount > 0)
                <div class="row g-4">
                    @foreach($results as $i => $item)
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                            <div class="card border-0 shadow-sm h-100 hover-card overflow-hidden">
                                @if($item['thumbnail_url'] ?? false)
                                    <div style="height:180px;overflow:hidden;">
                                        <img src="{{ $item['thumbnail_url'] }}" alt="{{ $item['title'] }}" class="img-fluid w-100 h-100" style="object-fit:cover;">
                                    </div>
                                @endif
                                <div class="card-body p-4">
                                    <div class="d-flex gap-2 mb-2">
                                        @php
                                            $typeColors = [
                                                'news'     => '#1a56db',
                                                'event'    => '#10b981',
                                                'project'  => '#0ea5e9',
                                                'program'  => '#f97316',
                                                'prestasi' => '#7c3aed',
                                            ];
                                            $color = $typeColors[$item['type']] ?? '#6c757d';
                                        @endphp
                                        <span class="badge" style="background:{{ $color }}20;color:{{ $color }};font-size:0.72rem;font-weight:600;">
                                            {{ $item['type_label'] }}
                                        </span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2" style="font-size:1rem;">{{ $item['title'] }}</h5>
                                    @if($item['excerpt'] ?? false)
                                        <p class="text-muted small mb-3" style="line-height:1.7;">{{ Str::limit($item['excerpt'], 90) }}</p>
                                    @endif
                                    @if($item['date_label'] ?? false)
                                        <div class="text-muted small mb-3"><i class="bi bi-calendar me-1"></i>{{ $item['date_label'] }}</div>
                                    @endif
                                    <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary">
                                        Lihat Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5" data-aos="fade-up">
                    <i class="bi bi-search text-muted" style="font-size:4rem;opacity:0.3;"></i>
                    <h4 class="mt-4 text-muted">Tidak ada hasil ditemukan</h4>
                    <p class="text-muted">Coba kata kunci lain atau telusuri halaman kami secara manual.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                        <a href="{{ route('news.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-newspaper me-2"></i>Berita
                        </a>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-folder2 me-2"></i>Project
                        </a>
                        <a href="{{ route('programs.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-calendar-check me-2"></i>Program Kerja
                        </a>
                    </div>
                </div>
            @endif
        @else
            {{-- Default state: no query --}}
            <div class="text-center py-5" data-aos="fade-up">
                <i class="bi bi-search text-primary" style="font-size:4rem;opacity:0.4;"></i>
                <h4 class="mt-4 text-dark">Temukan apa yang Anda cari</h4>
                <p class="text-muted">Cari berita terbaru, hasil project, atau program kerja HIMASIKOM.</p>
            </div>
        @endif

    </div>
</section>
@endsection
