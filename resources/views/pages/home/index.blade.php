@extends('layouts.app')
@section('title', 'HIMASIKOM - UR | Beranda')
@section('meta_description', 'Website resmi HIMASIKOM. Kuasai Teknologi, Asah Soft Skill, Perkuat Solidaritas.')

@section('content')

{{-- ── 1. HERO ─────────────────────────────────────────────────────────── --}}
<section class="hero-section grid-bg">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            {{-- <span class="hero-tag">{{ config('himasikom.organization.name', 'HIMASIKOM') }}</span> --}}
            <h1 class="hero-title mx-auto" style="max-width:1080px;">
                Kembangkan Potensi, Perkuat Solidaritas,<br>
                Raih Prestasi Bersama
                <span class="highlight-pill"> HIMASIKOM </span>
            </h1>
            <p class="hero-desc mx-auto text-center">
                Dukung pengembangan potensi akademik dan non akademikmu melalui pelatihan, kolaborasi, serta pengalaman organisasi yang membangun solidaritas, integritas, dan kreativitas untuk membentuk generasi digital yang unggul.
            </p>
            <div class="hero-actions justify-content-center">
                <a href="{{ route('about.index') }}" class="btn-primary-solid">
                    Kenali Kami <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('events.index') }}" class="btn-outline-dark">
                    <i class="bi bi-journal-bookmark"></i> Lihat Event
                </a>
            </div>
        </div>

        {{-- Ticker Bar --}}
        <div class="ticker-wrap" data-aos="fade-up" data-aos-delay="100">
            {{-- <span class="ticker-label">INFO TERBARU</span> --}}
            <div class="ticker-track">
                <div class="ticker-inner">
                    @if(!empty($data['banners']) && $data['banners']->count() > 0)
                        @php
                            $repeatCount = $data['banners']->count() < 2 ? 4 : 2;
                        @endphp
                        @for($r = 0; $r < $repeatCount; $r++)
                            @foreach($data['banners'] as $banner)
                                <span class="ticker-item">
                                    @if($banner->image_path)
                                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" loading="lazy" onerror="this.style.display='none'" style="width:24px;height:24px;border-radius:6px;object-fit:cover;flex-shrink:0;">
                                    @else
                                        <i class="bi bi-megaphone-fill text-warning"></i>
                                    @endif
                                    <strong>{{ $banner->title }}</strong>
                                    @if($banner->subtitle)
                                        <span>&mdash; {{ $banner->subtitle }}</span>
                                    @elseif($banner->description)
                                        <span>&mdash; {{ $banner->description }}</span>
                                    @endif
                                    @if($banner->button_text && $banner->button_url)
                                        <a href="{{ $banner->button_url }}" style="color:#fbbf24;text-decoration:none;font-weight:700;margin-left:6px;display:inline-flex;align-items:center;gap:4px;">
                                            {{ $banner->button_text }} <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @endif
                                </span>
                                <span class="ticker-sep">·</span>
                            @endforeach
                        @endfor
                    @else
                        {{-- Fallback jika belum ada banner di CMS --}}
                        @for($r = 0; $r < 2; $r++)
                            <span class="ticker-item"><i class="bi bi-calendar2-event-fill"></i><strong> WORKSHOP 2026</strong> Segera hadir di Universitas Raharja. Jangan sampai ketinggalan</span>
                            <span class="ticker-sep">·</span>
                            <span class="ticker-item"><i class="bi bi-code-slash"></i> Automation</span>
                            <span class="ticker-sep">·</span>
                            <span class="ticker-item"><i class="bi bi-filetype-ai"></i> N8N Workflow</span>
                            <span class="ticker-sep">·</span>
                            <span class="ticker-item"><i class="bi bi-cpu"></i> IoT Integration</span>
                            <span class="ticker-sep">·</span>
                            <span class="ticker-item"><i class="bi bi-tools"></i> Hands On Session</span>
                            <span class="ticker-sep">·</span>
                        @endfor
                    @endif
                </div>
            </div>
            {{-- <a href="{{ route('programs.index') }}" class="ticker-cta">
                Jelajahi <i class="bi bi-arrow-right"></i>
            </a> --}}
        </div>
    </div>
</section>

{{-- ── 2. HIMASIKOM BERKARYA (TENTANG KAMI) ─────────────────────────────── --}}
<section class="section-gap-sm" style="padding-bottom: 48px;">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="section-label-outline">Tentang Kami</span>
                <h2 class="section-title"> HIMASIKOM 
                    <span class="text-highlight">UNGGUL</span>
                </h2>
                <p class="section-sub mb-4" style="max-width:100%;">
                    {{ $globalSettings['about_description'] ?? 'Himpunan Mahasiswa Sistem Informasi dan Komputer adalah organisasi kemahasiswaan yang tidak hanya berfokus pada organisasi, tetapi juga mendorong prestasi akademik dan pengembangan kompetensi teknologi anggotanya.' }}
                </p>
                <p style="font-size:.9rem;color:var(--gray-500);line-height:1.75;margin-bottom:28px;">
                    Berdiri sejak {{ $globalSettings['founded_year'] ?? '2002' }}, HIMASIKOM berkomitmen menjadi ruang belajar, berkolaborasi, dan berkontribusi dalam menghadapi tantangan teknologi masa kini.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('about.visi-misi') }}" class="btn-primary-solid">
                        <i class="bi bi-flag"></i> Visi & Misi
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="card border-0 shadow-sm p-4" style="border-radius:var(--r-xl);background:#fff;border:1px solid var(--gray-200) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo HIMASIKOM" style="width:34px;height:34px;object-fit:contain;">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">HIMASIKOM</h6>
                                <span style="font-size:.72rem;color:var(--gray-400);">Universitas Raharja</span>
                            </div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2" style="border-radius:var(--r-pill);font-size:.72rem;font-weight:600;">
                            Periode {{ $globalSettings['active_period'] ?? '2024/2025' }}
                        </span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3 text-center" style="background:var(--gray-50);border:1px solid var(--gray-100);">
                                <div style="font-size:1.5rem;font-weight:800;color:var(--navy);line-height:1.1;">
                                    {{ $globalSettings['founded_year'] ?? '2002' }}
                                </div>
                                <div style="font-size:.75rem;color:var(--gray-500);margin-top:4px;font-weight:600;">Tahun Berdiri</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 text-center" style="background:var(--gray-50);border:1px solid var(--gray-100);">
                                <div style="font-size:1.5rem;font-weight:800;color:var(--navy);line-height:1.1;">
                                    {{ $globalSettings['total_members'] ?? '250+' }}
                                </div>
                                <div style="font-size:.75rem;color:var(--gray-500);margin-top:4px;font-weight:600;">Anggota Aktif</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 mb-3" style="background:rgba(26,46,90,.04);border-left:3px solid var(--navy);">
                        <p class="small text-dark mb-0 fst-italic" style="font-size:.82rem;line-height:1.6;">
                            "{{ $globalSettings['about_tagline'] ?? 'Bersama membangun generasi teknologi yang kompeten, inovatif, dan berdaya saing global.' }}"
                        </p>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('about.struktur-organisasi') }}" class="btn-ghost flex-fill justify-content-center text-center" style="font-size:.8rem;padding:7px 12px;">
                            <i class="bi bi-diagram-3 me-1"></i> Struktur Organisasi
                        </a>
                        <a href="{{ route('about.sejarah') }}" class="btn-ghost flex-fill justify-content-center text-center" style="font-size:.8rem;padding:7px 12px;">
                            <i class="bi bi-clock-history me-1"></i> Sejarah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── 3. PROGRAM & PEMBELAJARAN ───────────────────────────────────────── --}}
@if($data['featured_programs']->isNotEmpty())
<section class="section-gap">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">PROGRAM & PEMBELAJARAN</span>
            <h2 class="section-title">Kuasai Skill <span class="text-gradient-navy">Teknologi</span> Terkini</h2>
            <p class="section-sub mx-auto text-center">Pilih program yang sesuai dengan minat dan bakatmu.</p>
        </div>
        <div class="row g-4">
            @foreach($data['featured_programs']->take(3) as $program)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                <div class="card-content">
                    @if($program->thumbnail)
                    <div class="card-content-img">
                        <img src="{{ $program->thumbnail_url }}" alt="{{ $program->name }}" loading="lazy">
                    </div>
                    @else
                    <div class="card-content-img d-flex align-items-center justify-content-center" style="background:var(--navy);">
                        <i class="bi bi-calendar-event" style="font-size:2.5rem;color:rgba(255,255,255,.4);"></i>
                    </div>
                    @endif
                    <div class="card-content-body">
                        @php $sc = ['planned'=>'warning','ongoing'=>'primary','completed'=>'success','cancelled'=>'danger'][$program->status] ?? 'secondary' @endphp
                        <span class="badge bg-{{ $sc }}-subtle text-{{ $sc }} border border-{{ $sc }}-subtle mb-2" style="font-size:.7rem;font-weight:700;">{{ $program->status_label }}</span>
                        <h4 style="font-size:.97rem;font-weight:700;color:var(--gray-900);margin-bottom:8px;">{{ $program->name }}</h4>
                        <p style="font-size:.83rem;color:var(--gray-500);line-height:1.65;flex:1;margin-bottom:14px;">{{ Str::limit(strip_tags((string) $program->description), 90) }}</p>
                        <a href="{{ route('programs.show', $program->slug) }}" class="btn-ghost" style="font-size:.82rem;padding:7px 16px;">
                            Lihat Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('programs.index') }}" class="btn-ghost">Lihat Semua Program <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ── 4. BERITA ────────────────────────────────────────────────────────── --}}
@if($data['featured_news']->isNotEmpty())
<section class="section-gap" style="background:var(--gray-50);">
    <div class="container">
        <div class="row align-items-end mb-5" data-aos="fade-up">
            <div class="col-lg-7">
                <span class="section-label-outline">Berita Terkini</span>
                <h2 class="section-title">Informasi <span class="text-gradient-navy">Terbaru</span></h2>
                <p class="section-sub">Tetap update dengan berita dan informasi terkini dari HIMASIKOM.</p>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('news.index') }}" class="btn-ghost">Semua Berita <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="row g-4">
            @foreach($data['featured_news'] as $article)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                <article class="card-news">
                    <div class="card-news-img">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" loading="lazy">
                        @if($article->category)
                        <span style="position:absolute;top:12px;left:12px;" class="card-news-cat">{{ $article->category->name }}</span>
                        @endif
                    </div>
                    <div class="card-news-body">
                        <div class="card-news-meta mb-2">
                            <span><i class="bi bi-calendar3"></i> {{ $article->published_at?->format('d M Y') }}</span>
                            <span><i class="bi bi-clock"></i> {{ $article->reading_time }} mnt</span>
                        </div>
                        <h3 class="card-news-title">
                            <a href="{{ route('news.show', $article->slug) }}" class="stretched-link">{{ $article->title }}</a>
                        </h3>
                        <p class="card-news-excerpt">{{ $article->excerpt_short }}</p>
                        <div class="card-news-meta mt-auto pt-2" style="border-top:1px solid var(--gray-100);">
                            <span><i class="bi bi-person-circle"></i> {{ $article->author ?? 'Admin' }}</span>
                            <span class="ms-auto"><i class="bi bi-eye"></i> {{ number_format($article->views_count) }}</span>
                        </div>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── 5. GALERI ────────────────────────────────────────────────────────── --}}
@if($data['latest_gallery']->isNotEmpty())
<section class="section-gap">
    <div class="container">
        <div class="row align-items-end mb-5" data-aos="fade-up">
            <div class="col-lg-7">
                <span class="section-label-outline">Dokumentasi</span>
                <h2 class="section-title">Galeri <span class="text-gradient-navy">Kegiatan</span></h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('gallery.index') }}" class="btn-ghost">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="row g-3">
            @foreach($data['latest_gallery'] as $item)
            <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 40 }}">
                <div class="gallery-grid-item gallery-lightbox-trigger"
                     data-full="{{ $item->image_url }}"
                     data-caption="{{ $item->caption ?? $item->program?->name }}">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->caption ?? '' }}" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="bi bi-zoom-in text-white" style="font-size:1.2rem;margin-bottom:4px;"></i>
                        @if($item->caption ?? $item->program?->name)
                        <div class="gallery-caption">{{ Str::limit($item->caption ?? $item->program?->name, 35) }}</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── 6. PRESTASI ─────────────────────────────────────────────────────── --}}
@if($data['featured_prestasi']->isNotEmpty())
<section class="section-gap" style="background:var(--gray-50);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label-outline">PENCAPAIAN KAMI</span>
            <h2 class="section-title">Jejak Prestasi <span class="text-gradient-navy">HIMASIKOM</span></h2>
            <p class="section-sub mx-auto text-center">Berbagai pencapaian membanggakan dari tim HIMASIKOM dalam berbagai kompetisi dan kegiatan.</p>
        </div>
        <div class="row g-4">
            @foreach($data['featured_prestasi'] as $i => $item)
            <div class="{{ $loop->index === 0 ? 'col-md-6' : 'col-md-6 col-lg-3' }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                <a href="{{ route('prestasi.show', $item->slug) }}" class="text-decoration-none d-block h-100">
                    <div class="prestasi-card" style="height:{{ $loop->index === 0 ? '320px' : '220px' }};">
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy">
                        <div class="prestasi-card-caption">
                            <span class="d-block text-white fw-bold">{{ $item->title }}</span>
                            @if($item->achievement || $item->level)
                            <span style="opacity:.85;font-size:.75rem;">{{ $item->achievement ? $item->achievement . ' — ' . $item->level : $item->level }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('prestasi.index') }}" class="btn-ghost">Lihat Semua Prestasi <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ── 7. FAQ ───────────────────────────────────────────────────────────── --}}
<section class="section-gap grid-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="section-label-outline">FAQ</span>
                    <h2 class="section-title">Pertanyaan <span class="text-gradient-navy">Umum</span></h2>
                    <p class="section-sub mx-auto text-center">Jawaban atas pertanyaan yang sering ditanyakan tentang HIMASIKOM.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="100">
                    @php
                        $faqs = [
                            [
                                'q' => 'Apa itu HIMASIKOM?',
                                'a' => 'HIMASIKOM adalah Himpunan Mahasiswa Sistem Komputer, organisasi kemahasiswaan yang bergerak di bidang pengembangan teknologi informasi dan komputer.',
                            ],
                            [
                                'q' => 'Bagaimana cara bergabung dengan HIMASIKOM?',
                                'a' => 'Kamu bisa bergabung melalui portal pendaftaran resmi HIMASIKOM. Pendaftaran biasanya dibuka setiap awal semester. Kunjungi halaman portal untuk informasi lebih lanjut.',
                            ],
                            [
                                'q' => 'Program apa saja yang diselenggarakan HIMASIKOM?',
                                'a' => 'HIMASIKOM menyelenggarakan berbagai program seperti workshop, seminar teknologi, lomba coding, serta berbagai kegiatan pengembangan hard skill dan soft skill.',
                            ],
                            [
                                'q' => 'Di mana lokasi sekretariat HIMASIKOM?',
                                'a' => $globalSettings['contact_address'] ?? config('himasikom.organization.address', 'Kampus Universitas Raharja, Kota Tangerang.'),
                            ],
                            [
                                'q' => 'Apakah ada biaya untuk mengikuti kegiatan HIMASIKOM?',
                                'a' => 'Sebagian besar kegiatan HIMASIKOM terbuka gratis untuk anggota aktif. Beberapa event kompetisi atau workshop tertentu mungkin memerlukan pendaftaran khusus.',
                            ],
                        ];
                    @endphp
                    @foreach($faqs as $faq)
                    <div class="faq-item" onclick="toggleFaq(this)">
                        <div class="faq-question">
                            <span>{{ $faq['q'] }}</span>
                            <span class="faq-icon"><i class="bi bi-plus-lg"></i></span>
                        </div>
                        <div class="faq-answer">{{ $faq['a'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function toggleFaq(el) {
    el.classList.toggle('open');
}
</script>
@endpush
