@extends('layouts.app')
@section('title', $seo['title'] ?? 'Sejarah - HIMASIKOM')
@section('meta_description', $seo['description'] ?? 'Sejarah perjalanan Himpunan Mahasiswa Sistem Informasi dan Komputer (HIMASIKOM).')

@section('content')

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('about.index') }}">Tentang</a></li>
                <li class="breadcrumb-item active">Sejarah</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Sejarah <span class="text-gradient-navy">HIMASIKOM</span></h1>
        <p class="page-hero-desc">Perjalanan, dedikasi, dan tonggak sejarah pembentukan Himpunan Mahasiswa Sistem Komputer.</p>
    </div>
</div>

{{-- Story Section --}}
<section class="section-gap">
    <div class="container">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-label-outline">Latar Belakang</span>
                <h2 class="section-title">Awal Mula <span class="text-gradient-navy">Berdiri</span></h2>
                <div style="border-left:3px solid var(--navy);padding-left:20px;margin-bottom:24px;">
                    <p style="font-size:1.05rem;color:var(--gray-800);line-height:1.8;font-weight:600;margin:0;">
                        Didirikan sejak tahun {{ $settings['founded_year'] ?? '2010' }}, HIMASIKOM lahir dari semangat kebersamaan dan aspirasi mahasiswa Sistem Komputer.
                    </p>
                </div>
                <p style="font-size:.92rem;color:var(--gray-600);line-height:1.8;margin-bottom:20px;">
                    HIMASIKOM dibentuk sebagai wadah representasi kemahasiswaan yang berfokus pada integrasi kemampuan akademis di bidang teknologi komputer dan sistem informasi, sekaligus mengasah kemampuan kepemimpinan, kerja tim, serta solidaritas antar mahasiswa.
                </p>
                <p style="font-size:.92rem;color:var(--gray-600);line-height:1.8;margin-bottom:28px;">
                    Seiring berjalannya waktu, organisasi ini terus bertransformasi menjadi komunitas pembelajar yang dinamis, adaptif terhadap perkembangan revolusi industri dan teknologi terkini, serta aktif menyelenggarakan berbagai kegiatan kompetisi, lokakarya, dan pengabdian.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('about.visi-misi') }}" class="btn-primary-solid">
                        <i class="bi bi-flag"></i> Visi & Misi
                    </a>
                    <a href="{{ route('about.struktur-organisasi') }}" class="btn-outline-dark">
                        <i class="bi bi-diagram-3"></i> Struktur Organisasi
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div style="border-radius:var(--r-xl);overflow:hidden;border:3px solid var(--gray-200);box-shadow:var(--shadow-lg);">
                    @if($settings['about_image'] ?? false)
                    @php
                        $aboutImg = $settings['about_image'];
                        $aboutImgUrl = \Illuminate\Support\Str::startsWith($aboutImg, ['http://', 'https://'])
                            ? $aboutImg
                            : \Illuminate\Support\Facades\Storage::disk('public')->url($aboutImg);
                    @endphp
                    <img src="{{ $aboutImgUrl }}" alt="HIMASIKOM" class="img-fluid w-100" style="height:420px;object-fit:cover;">
                    @else
                    <div style="height:420px;background:linear-gradient(135deg,var(--navy),var(--navy-3));display:flex;align-items:center;justify-content:center;">
                        <div class="text-center text-white p-4">
                            <i class="bi bi-clock-history" style="font-size:5rem;opacity:.5;"></i>
                            <h4 class="mt-3 fw-bold" style="color:#fff;">HIMASIKOM</h4>
                            <p style="opacity:.7;font-size:.9rem;">Menjaga Nilai, Merajut Masa Depan</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Milestones --}}
        <div class="row g-4 mt-4">
            <div class="col-12 text-center mb-4" data-aos="fade-up">
                <span class="section-label-outline">Tonggak Pencapaian</span>
                <h2 class="section-title">Nilai & <span class="text-gradient-navy">Perkembangan</span></h2>
            </div>
            @foreach([
                ['icon'=>'lightbulb','year'=>'Pondasi','title'=>'Pembentukan Identitas','desc'=>'Peletakan dasar organisasi, perumusan anggaran dasar, dan pembentukan tradisi kebersamaan antar angkatan.'],
                ['icon'=>'gear','year'=>'Eksplorasi','title'=>'Karya & Prestasi','desc'=>'Ekspansi kegiatan ke arah riset terapan, kompetisi teknologi informasi, dan kolaborasi lintas fakultas.'],
                ['icon'=>'rocket-takeoff','year'=>'Era Digital','title'=>'Inovasi Berkelanjutan','desc'=>'Transformasi digital organisasi, digitalisasi proses kerja, dan kontribusi nyata bagi masyarakat serta kampus.']
            ] as $milestone)
            <div class="col-md-4" data-aos="fade-up">
                <div class="card-content p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:48px;height:48px;border-radius:12px;background:rgba(26,86,219,0.1);display:flex;align-items:center;justify-content:center;color:var(--navy);">
                            <i class="bi bi-{{ $milestone['icon'] }}" style="font-size:1.4rem;"></i>
                        </div>
                        <div>
                            <span class="badge bg-primary-subtle text-primary">{{ $milestone['year'] }}</span>
                            <h5 class="fw-bold mb-0 mt-1" style="font-size:1.05rem;">{{ $milestone['title'] }}</h5>
                        </div>
                    </div>
                    <p style="font-size:.88rem;color:var(--gray-600);line-height:1.7;margin:0;">
                        {{ $milestone['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
