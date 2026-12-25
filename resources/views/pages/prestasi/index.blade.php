@extends('layouts.app')
@section('title', $seo['title'] ?? 'Prestasi - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Prestasi</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Jejak Prestasi <span class="text-gradient-navy">HIMASIKOM</span></h1>
        <p class="page-hero-desc">Pencapaian membanggakan dari anggota dan tim HIMASIKOM dalam berbagai kompetisi.</p>
    </div>
</div>

<section class="section-gap">
    <div class="container">

        {{-- Filter --}}
        <div class="d-flex flex-wrap gap-2 mb-5 align-items-center" data-aos="fade-up">
            {{-- Level filter --}}
            <a href="{{ route('prestasi.index') }}"
               class="{{ !request('level') && !request('year') ? 'btn-primary-solid' : 'btn-ghost' }}"
               style="font-size:.8rem;padding:8px 18px;">
                Semua
            </a>
            @foreach($levels as $level)
            <a href="{{ route('prestasi.index', array_merge(request()->query(), ['level' => $level, 'page' => null])) }}"
               class="{{ request('level') === $level ? 'btn-primary-solid' : 'btn-ghost' }}"
               style="font-size:.8rem;padding:8px 18px;">
                {{ $level }}
            </a>
            @endforeach

            {{-- Year filter --}}
            @if($years->count() > 1)
            <div class="ms-auto">
                <select onchange="window.location=this.value"
                        class="form-select"
                        style="border-radius:50px;font-size:.82rem;padding:8px 16px;border-color:var(--gray-200);color:var(--gray-700);min-width:120px;">
                    <option value="{{ route('prestasi.index', array_merge(request()->except('year','page'))) }}">Semua Tahun</option>
                    @foreach($years as $year)
                    <option value="{{ route('prestasi.index', array_merge(request()->except('page'), ['year' => $year])) }}"
                            {{ request('year') == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>

        {{-- Grid --}}
        <div class="row g-4">
            @forelse($prestasi as $i => $item)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 70 }}">
                <div class="prestasi-card" style="height:280px;border-radius:16px;overflow:hidden;position:relative;cursor:pointer;display:block;"
                     onclick="window.location='{{ route('prestasi.show', $item->slug) }}'">
                    <img src="{{ $item->thumbnail_url }}"
                         alt="{{ $item->title }}"
                         style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s;">
                    {{-- Level badge --}}
                    <div style="position:absolute;top:14px;left:14px;">
                        <span style="background:{{ $item->level_badge_color }};color:#fff;font-size:.68rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;padding:4px 12px;border-radius:50px;">
                            {{ $item->level ?? 'Prestasi' }}
                        </span>
                    </div>
                    {{-- Caption --}}
                    <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(10,22,40,.92) 0%,transparent 100%);padding:20px 18px 16px;">
                        @if($item->achievement)
                        <div style="color:#f59e0b;font-size:.75rem;font-weight:700;margin-bottom:4px;">
                            🏆 {{ $item->achievement }}
                        </div>
                        @endif
                        <div style="color:#fff;font-size:.88rem;font-weight:700;line-height:1.4;">
                            {{ $item->title }}
                        </div>
                        @if($item->year)
                        <div style="color:rgba(255,255,255,.55);font-size:.74rem;margin-top:5px;">
                            {{ $item->event_name ?? '' }} {{ $item->year }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-trophy" style="font-size:3rem;color:var(--gray-300);"></i>
                <h5 class="mt-3" style="color:var(--gray-500);">Belum ada data prestasi</h5>
                <p style="color:var(--gray-400);">Data prestasi akan segera ditambahkan.</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($prestasi->hasPages())
        <div class="mt-5 d-flex justify-content-center">
            {{ $prestasi->links() }}
        </div>
        @endif

    </div>
</section>
@endsection
