@extends('layouts.app')
@section('title', 'Visi & Misi - HIMASIKOM')

@section('content')

<div class="page-hero-dark">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('about.index') }}">Tentang</a></li>
                <li class="breadcrumb-item active">Visi & Misi</li>
            </ol>
        </nav>
        <h1 class="page-hero-title-white">Visi & Misi <span class="text-highlight">HIMASIKOM</span></h1>
        <p class="page-hero-desc-white">Arah dan tujuan strategis HIMASIKOM dalam membentuk generasi teknologi unggul.</p>
    </div>
</div>

{{-- Visi --}}
<section class="bg-dark-navy section-gap">
    <div class="container position-relative">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title-white">Visi Organisasi</h2>
        </div>
        <div class="visi-box" data-aos="fade-up" data-aos-delay="100">
            <h5 style="color:rgba(255,255,255,.5);font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;font-weight:700;margin-bottom:16px;">VISI</h5>
            <p>"{{ $settings['visi'] ?? 'Menjadikan himpunan Mahasiswa Sistem Komputer sebagai wadah pengembangan diri yang inklusif, progresif, dan berintegritas dalam mendukung potensi akademik maupun non akademik seluruh anggotanya.' }}"</p>
        </div>

        <div class="text-center mt-5 mb-5" data-aos="fade-up">
            <h3 class="section-title-white">Misi Kami</h3>
        </div>

        <div class="position-relative">
            <div class="misi-timeline-line"></div>
            @foreach([
                ['icon'=>'book','title'=>'Komunikasi & Kolaborasi','desc'=>'Meningkatkan komunikasi dan kolaborasi antar anggota melalui program kerja yang terbuka, partisipatif, dan berorientasi pada kebutuhan bersama.'],
                ['icon'=>'lightbulb','title'=>'Pengembangan SDM','desc'=>'Mendorong pengembangan soft skill dan hard skill anggota melalui pelatihan, seminar, dan proyek kolaboratif internal maupun eksternal.'],
                ['icon'=>'people','title'=>'Solidaritas & Kebersamaan','desc'=>'Memperkuat identitas dan solidaritas himpunan melalui kegiatan yang membangun rasa kebersamaan.'],
                ['icon'=>'globe2','title'=>'Jembatan Aspirasi & Relasi','desc'=>'Menjadi jembatan yang aktif dan responsif terhadap aspirasi mahasiswa serta menjalin hubungan harmonis dengan pihak kampus dan eksternal'],
                ['icon'=>'shield-check','title'=>'Wadah bagi mahasiswa Sistem Komputer','desc'=>'Menjadi fasilitator aspirasi dan kebutuhan mahasiswa sistem komputer kepada pihak jurusan dan fakultas secara terbuka dan solutif.'],
            ] as $i => $misi)
            <div class="misi-item {{ $i % 2 === 0 ? 'left' : 'right' }} mb-5" data-aos="fade-{{ $i % 2 === 0 ? 'right' : 'left' }}" data-aos-delay="{{ $i * 80 }}">
                <div class="misi-item-dot d-none d-lg-flex"><i class="bi bi-{{ $misi['icon'] }}"></i></div>
                <div class="misi-card">
                    <div class="d-flex align-items-center gap-3 mb-3 d-lg-none">
                        <div style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-{{ $misi['icon'] }}" style="color:#fff;font-size:16px;"></i>
                        </div>
                        <h4 style="margin:0;font-size:1rem;">{{ $misi['title'] }}</h4>
                    </div>
                    <h4 class="d-none d-lg-block">{{ $misi['title'] }}</h4>
                    <p>{{ $misi['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
