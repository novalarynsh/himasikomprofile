@extends('layouts.app')
@section('title', 'Tentang HIMASIKOM')
@section('meta_description', 'Pelajari sejarah, profil, dan informasi lengkap tentang HIMASIKOM.')

@section('content')

{{-- Story Section --}}
<section class="section-gap grid-bg" style="padding-top:calc(92px + 48px);">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="section-title" style="font-size:clamp(2rem,4vw,3rem);">
                    Our Story<br><span class="text-gradient-navy">About HIMASIKOM</span>
                </h1>
                <p class="section-sub mb-4">{{ $settings['org_name'] ?? 'Himpunan Mahasiswa Sistem Komputer' }} adalah wadah pengembangan diri mahasiswa, yang tidak hanya berfokus pada organisasi, tetapi juga mendorong prestasi akademik.</p>
                <div style="border-left:3px solid var(--navy);padding-left:20px;margin-bottom:20px;">
                    <p style="font-size:.9rem;color:var(--gray-600,#4b5563);line-height:1.75;margin:0;">Berdiri sejak tahun {{ $settings['founded_year'] ?? '2010' }}, HIMASIKOM hadir untuk mendukung mahasiswa Sistem Komputer agar lebih berkembang baik dalam ranah akademik maupun non-akademik.</p>
                </div>
                <div style="border-left:3px solid var(--gray-200);padding-left:20px;">
                    <p style="font-size:.9rem;color:var(--gray-600,#4b5563);line-height:1.75;margin:0;">{{ $settings['about_description'] ?? 'HIMASIKOM berkomitmen menjadi ruang belajar, berkolaborasi, dan berkontribusi dalam menghadapi tantangan teknologi masa kini.' }}</p>
                </div>
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <a href="{{ route('about.visi-misi') }}" class="btn-primary-solid"><i class="bi bi-flag"></i> Visi & Misi</a>
                    <a href="{{ route('about.struktur-organisasi') }}" class="btn-outline-dark"><i class="bi bi-diagram-3"></i> Struktur Organisasi</a>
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
                            <i class="bi bi-people-fill" style="font-size:5rem;opacity:.5;"></i>
                            <h4 class="mt-3 fw-bold" style="color:#fff;">HIMASIKOM</h4>
                            <p style="opacity:.7;font-size:.9rem;">Himpunan Mahasiswa<br>Sistem Komputer</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="section-gap-sm" style="background:var(--navy);">
    <div class="container">
        <div class="row g-4 text-center text-white">
            @foreach([
                ['icon'=>'people','value'=>$settings['total_members'] ?? '250+','label'=>'Anggota Aktif'],
                ['icon'=>'calendar-check','value'=>'20+','label'=>'Program Kerja/Tahun'],
                ['icon'=>'award','value'=>$settings['founded_year'] ?? '2010','label'=>'Tahun Berdiri'],
                ['icon'=>'trophy','value'=>'50+','label'=>'Prestasi Diraih'],
            ] as $stat)
            <div class="col-6 col-md-3" data-aos="fade-up">
                <i class="bi bi-{{ $stat['icon'] }}" style="font-size:2rem;opacity:.6;margin-bottom:8px;display:block;"></i>
                <div style="font-size:2rem;font-weight:800;line-height:1;">{{ $stat['value'] }}</div>
                <div style="font-size:.82rem;opacity:.65;margin-top:4px;">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Nav cards --}}
<section class="section-gap" style="background:var(--gray-50);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Pelajari Lebih <span class="text-gradient-navy">Lanjut</span></h2>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach([
                ['icon'=>'flag','color'=>'var(--navy)','title'=>'Visi & Misi','desc'=>'Pelajari arah dan tujuan strategis HIMASIKOM.','route'=>'about.visi-misi'],
                ['icon'=>'diagram-3','color'=>'#0891b2','title'=>'Struktur Organisasi','desc'=>'Kenali pengurus dan struktur HIMASIKOM.','route'=>'about.struktur-organisasi'],
                ['icon'=>'clock-history','color'=>'#d97706','title'=>'Sejarah','desc'=>'Telusuri jejak langkah berdirinya HIMASIKOM.','route'=>'about.sejarah'],
                ['icon'=>'images','color'=>'#059669','title'=>'Galeri Kegiatan','desc'=>'Lihat berbagai kegiatan HIMASIKOM.','route'=>'gallery.index'],
            ] as $card)
            <div class="col-md-6 col-lg-3" data-aos="fade-up">
                <a href="{{ route($card['route']) }}" class="text-decoration-none d-block">
                    <div class="card-content text-center p-4" style="height:100%;">
                        <div style="width:60px;height:60px;border-radius:var(--r-lg);background:{{ $card['color'] }}15;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                            <i class="bi bi-{{ $card['icon'] }}" style="font-size:1.5rem;color:{{ $card['color'] }};"></i>
                        </div>
                        <h5 style="font-weight:700;color:var(--gray-900);margin-bottom:8px;">{{ $card['title'] }}</h5>
                        <p style="font-size:.84rem;color:var(--gray-500);line-height:1.65;margin-bottom:16px;">{{ $card['desc'] }}</p>
                        <span style="font-size:.82rem;font-weight:700;color:{{ $card['color'] }};">Selengkapnya <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
