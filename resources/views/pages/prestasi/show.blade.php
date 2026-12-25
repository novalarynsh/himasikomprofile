@extends('layouts.app')
@section('title', $seo['title'] ?? $item->title)
@section('meta_description', $seo['description'] ?? '')

@section('content')

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('prestasi.index') }}">Prestasi</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($item->title, 40) }}</li>
            </ol>
        </nav>
        @if($item->level)
        <span style="background:{{ $item->level_badge_color }};color:#fff;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:4px 14px;border-radius:50px;display:inline-block;margin-bottom:14px;">
            {{ $item->level }}
        </span>
        @endif
        <h1 class="page-hero-title">{{ $item->title }}</h1>
    </div>
</div>

<section class="section-gap">
    <div class="container">
        <div class="row g-5">

            {{-- Main --}}
            <div class="col-lg-8">
                {{-- Thumbnail --}}
                <div style="border-radius:16px;overflow:hidden;border:1px solid var(--gray-200);margin-bottom:32px;max-height:480px;">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}"
                         style="width:100%;height:480px;object-fit:cover;display:block;">
                </div>

                {{-- Achievement highlight --}}
                @if($item->achievement)
                <div style="background:linear-gradient(135deg,var(--navy),var(--navy-2));border-radius:16px;padding:24px 28px;margin-bottom:28px;display:flex;align-items:center;gap:16px;">
                    <div style="font-size:2rem;">🏆</div>
                    <div>
                        <div style="color:rgba(255,255,255,.6);font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;">Pencapaian</div>
                        <div style="color:#fff;font-size:1.3rem;font-weight:800;margin-top:2px;">{{ $item->achievement }}</div>
                    </div>
                </div>
                @endif

                {{-- Description --}}
                @if($item->description)
                <div class="article-body">
                    {!! $item->description !!}
                </div>
                @else
                <p style="color:var(--gray-500);line-height:1.8;">
                    Pencapaian membanggakan yang diraih oleh anggota HIMASIKOM dalam {{ $item->event_name ?? 'kompetisi ini' }}.
                    Prestasi ini merupakan bukti nyata komitmen HIMASIKOM dalam mengembangkan potensi dan kemampuan anggotanya.
                </p>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:92px;">

                    {{-- Info Card --}}
                    <div class="sidebar-box">
                        <div class="sidebar-box-title">Informasi Prestasi</div>
                        @foreach([
                            ['label'=>'Event','value'=>$item->event_name,'icon'=>'calendar-event'],
                            ['label'=>'Tingkat','value'=>$item->level,'icon'=>'globe2'],
                            ['label'=>'Pencapaian','value'=>$item->achievement,'icon'=>'trophy'],
                            ['label'=>'Penyelenggara','value'=>$item->organizer,'icon'=>'building'],
                            ['label'=>'Peserta','value'=>$item->participant_name,'icon'=>'people'],
                            ['label'=>'Tahun','value'=>$item->year,'icon'=>'calendar'],
                        ] as $info)
                        @if($info['value'])
                        <div class="d-flex align-items-start gap-3 py-2" style="border-bottom:1px solid var(--gray-100);">
                            <i class="bi bi-{{ $info['icon'] }}" style="color:var(--navy);margin-top:2px;font-size:14px;flex-shrink:0;"></i>
                            <div>
                                <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">{{ $info['label'] }}</div>
                                <div style="font-size:.88rem;font-weight:600;color:var(--gray-900);">{{ $info['value'] }}</div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>

                    <a href="{{ route('prestasi.index') }}" class="btn-ghost w-100 justify-content-center mt-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Prestasi
                    </a>
                </div>
            </div>
        </div>

        {{-- Related --}}
        @if($related->count() > 0)
        <div class="mt-5 pt-4" style="border-top:1px solid var(--gray-200);">
            <h4 style="font-weight:800;margin-bottom:24px;">Prestasi Lainnya</h4>
            <div class="row g-4">
                @foreach($related as $rel)
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                    <div class="prestasi-card" style="height:200px;border-radius:14px;overflow:hidden;position:relative;cursor:pointer;"
                         onclick="window.location='{{ route('prestasi.show', $rel->slug) }}'">
                        <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}"
                             style="width:100%;height:100%;object-fit:cover;transition:transform .4s;">
                        <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(10,22,40,.88),transparent);padding:14px;">
                            @if($rel->achievement)
                            <div style="color:#f59e0b;font-size:.7rem;font-weight:700;">🏆 {{ $rel->achievement }}</div>
                            @endif
                            <div style="color:#fff;font-size:.82rem;font-weight:700;line-height:1.35;margin-top:2px;">
                                {{ Str::limit($rel->title, 50) }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
