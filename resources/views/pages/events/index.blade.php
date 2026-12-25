@extends('layouts.app')
@section('title', $seo['title'] ?? 'Daftar Event - HIMASIKOM')
@section('meta_description', $seo['description'] ?? '')

@section('content')

<div class="page-hero grid-bg" style="background:#fff;">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Daftar Event</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Daftar <span class="text-gradient-navy">Event & Agenda</span></h1>
        <p class="page-hero-desc">Temukan event, workshop, seminar, dan lomba terbaru dari HIMASIKOM.</p>
    </div>
</div>

{{-- Featured / Upcoming Event Banner --}}
@if($featured)
<section style="background:var(--navy);padding:48px 0;">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-5" data-aos="fade-right">
                <div style="border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3);">
                    <img src="{{ $featured->thumbnail_url }}" alt="{{ $featured->title }}"
                         style="width:100%;height:280px;object-fit:cover;display:block;">
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <span style="background:{{ $featured->status_color }};color:#fff;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:4px 14px;border-radius:50px;display:inline-block;margin-bottom:16px;">
                    ● {{ $featured->status_label }}
                </span>
                <span style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.8);font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:4px 14px;border-radius:50px;display:inline-block;margin-bottom:16px;margin-left:8px;">
                    {{ $featured->type_label }}
                </span>
                <h2 style="font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:#fff;margin-bottom:12px;line-height:1.2;">{{ $featured->title }}</h2>
                <div class="d-flex flex-wrap gap-3 mb-4" style="font-size:.84rem;color:rgba(255,255,255,.65);">
                    @if($featured->start_date)
                    <span><i class="bi bi-calendar-event me-1"></i>{{ $featured->start_date->translatedFormat('d F Y, H:i') }} WIB</span>
                    @endif
                    @if($featured->location)
                    <span><i class="bi bi-geo-alt me-1"></i>{{ $featured->location }}</span>
                    @endif
                    @if($featured->max_participants)
                    <span><i class="bi bi-people me-1"></i>Kuota {{ $featured->max_participants }} peserta</span>
                    @endif
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('events.show', $featured->slug) }}"
                       style="background:#fff;color:var(--navy);padding:10px 24px;border-radius:50px;font-weight:700;font-size:.88rem;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:all .2s;">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                    @if($featured->is_registration_open)
                    <a href="{{ route('events.show', $featured->slug) }}#daftar"
                       style="background:transparent;color:#fff;border:2px solid rgba(255,255,255,.4);padding:10px 24px;border-radius:50px;font-weight:700;font-size:.88rem;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:all .2s;">
                        <i class="bi bi-pencil-square"></i> Daftar Sekarang
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<section class="section-gap">
    <div class="container">

        {{-- Tabs --}}
        <div class="d-flex gap-2 mb-5 border-bottom pb-3" data-aos="fade-up">
            <a href="{{ route('events.index', ['tab' => 'upcoming']) }}"
               style="padding:8px 24px;border-radius:50px;font-weight:700;font-size:.86rem;text-decoration:none;transition:all .2s;
                      background:{{ $tab !== 'done' ? 'var(--navy)' : 'transparent' }};
                      color:{{ $tab !== 'done' ? '#fff' : 'var(--gray-500)' }};
                      border:2px solid {{ $tab !== 'done' ? 'var(--navy)' : 'var(--gray-200)' }};">
                <i class="bi bi-calendar-event me-1"></i> Event Mendatang
                @if($upcoming->count() > 0)
                <span style="background:{{ $tab !== 'done' ? 'rgba(255,255,255,.25)' : 'var(--gray-100)' }};padding:1px 8px;border-radius:50px;font-size:.75rem;margin-left:4px;">{{ $upcoming->count() }}</span>
                @endif
            </a>
            <a href="{{ route('events.index', ['tab' => 'done']) }}"
               style="padding:8px 24px;border-radius:50px;font-weight:700;font-size:.86rem;text-decoration:none;transition:all .2s;
                      background:{{ $tab === 'done' ? 'var(--navy)' : 'transparent' }};
                      color:{{ $tab === 'done' ? '#fff' : 'var(--gray-500)' }};
                      border:2px solid {{ $tab === 'done' ? 'var(--navy)' : 'var(--gray-200)' }};">
                <i class="bi bi-check-circle me-1"></i> Event Selesai
            </a>
        </div>

        {{-- Upcoming Events --}}
        @if($tab !== 'done')
            @if($upcoming->count() > 0)
            <div class="row g-4">
                @foreach($upcoming as $i => $event)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 70 }}">
                    @include('pages.events._card', ['event' => $event])
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-calendar-x" style="font-size:3rem;color:var(--gray-300);"></i>
                <h5 class="mt-3" style="color:var(--gray-500);">Belum ada event mendatang</h5>
                <p style="color:var(--gray-400);">Event akan segera diumumkan, pantau terus ya!</p>
            </div>
            @endif
        @else
        {{-- Done Events --}}
            @if($done->count() > 0)
            <div class="row g-4">
                @foreach($done as $i => $event)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 70 }}">
                    @include('pages.events._card', ['event' => $event])
                </div>
                @endforeach
            </div>
            <div class="mt-5 d-flex justify-content-center">{{ $done->links() }}</div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-archive" style="font-size:3rem;color:var(--gray-300);"></i>
                <h5 class="mt-3" style="color:var(--gray-500);">Belum ada event yang selesai</h5>
            </div>
            @endif
        @endif

    </div>
</section>
@endsection
