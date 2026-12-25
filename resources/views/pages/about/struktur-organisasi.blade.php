@extends('layouts.app')
@section('title', 'Struktur Organisasi - HIMASIKOM')

@section('content')
<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('about.index') }}">Tentang</a></li>
                <li class="breadcrumb-item active">Struktur Organisasi</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Struktur <span class="text-gradient-navy">Organisasi</span></h1>
        <p class="page-hero-desc">Pengurus HIMASIKOM periode {{ $activePeriod ?? date('Y').'/'.( date('Y')+1) }}.</p>
    </div>
</div>

<section class="section-gap">
    <div class="container">
        {{-- Period Switcher --}}
        @if($periods->count() > 1)
        <div class="d-flex justify-content-center flex-wrap gap-2 mb-5" data-aos="fade-up">
            @foreach($periods as $period)
            <a href="{{ route('about.struktur-organisasi', ['period' => $period]) }}"
               class="{{ $period === $activePeriod ? 'btn-primary-solid' : 'btn-ghost' }}"
               style="font-size:.82rem;padding:7px 20px;">
                Periode {{ $period }}
            </a>
            @endforeach
        </div>
        @endif

        @if($teamMembers->isNotEmpty())
            {{-- ── 1. KETUA & WAKIL KETUA (PIMPINAN INTI) ── --}}
            @if($pimpinan->isNotEmpty())
            <div class="mb-5" data-aos="fade-up">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                    <span style="background:var(--navy);color:#fff;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:6px 20px;border-radius:50px;white-space:nowrap;box-shadow:0 2px 8px rgba(26,46,90,.15);">
                        🏛 Ketua & Wakil Ketua
                    </span>
                    <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach($pimpinan as $i => $member)
                    <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $i * 90 }}">
                        <div class="card-team">
                            <div class="card-team-photo">
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" loading="lazy" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' fill=\'%23e5e7eb\'%3E%3Crect width=\'100\' height=\'100\'/%3E%3Ccircle cx=\'50\' cy=\'40\' r=\'20\' fill=\'%239ca3af\'/%3E%3Cpath d=\'M20 90 A30 30 0 0 1 80 90 Z\' fill=\'%239ca3af\'/%3E%3C/svg%3E';">
                            </div>
                            <div class="card-team-body">
                                <div class="card-team-name">{{ $member->name }}</div>
                                <div class="card-team-role">{{ $member->position }}</div>
                                @if($member->nim)
                                <small class="text-muted mt-1" style="font-size:.74rem;">NIM: {{ $member->nim }}</small>
                                @endif
                                @php
                                    $ig = $member->instagram_url ?? $member->instagram;
                                    $li = $member->linkedin_url ?? $member->linkedin;
                                    $gh = $member->github_url ?? $member->github;
                                    $email = $member->email;
                                @endphp
                                @if($email || $ig || $li || $gh)
                                <div class="card-team-social mt-2">
                                    @if($email)<a href="mailto:{{ $email }}" class="social-btn" title="Email"><i class="bi bi-envelope"></i></a>@endif
                                    @if($ig)<a href="{{ $ig }}" target="_blank" rel="noopener" class="social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>@endif
                                    @if($li)<a href="{{ $li }}" target="_blank" rel="noopener" class="social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
                                    @if($gh)<a href="{{ $gh }}" target="_blank" rel="noopener" class="social-btn" title="GitHub"><i class="bi bi-github"></i></a>@endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ── 2. SEKRETARIS & BENDAHARA (SEJAJAR PADA BARIS YANG SAMA) ── --}}
            @if($sekretaris->isNotEmpty() || $bendahara->isNotEmpty())
            <div class="mb-5" data-aos="fade-up">
                <div class="row g-4 justify-content-center">
                    {{-- Kolom Sekretaris --}}
                    @if($sekretaris->isNotEmpty())
                    <div class="{{ $bendahara->isNotEmpty() ? 'col-md-6' : 'col-12' }}">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                            <span style="background:var(--navy);color:#fff;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:6px 20px;border-radius:50px;white-space:nowrap;box-shadow:0 2px 8px rgba(26,46,90,.15);">
                                📌 Sekretaris
                            </span>
                            <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                        </div>
                        <div class="row g-3 justify-content-center">
                            @foreach($sekretaris as $i => $member)
                            <div class="col-6 col-sm-6 {{ $sekretaris->count() === 1 ? 'col-md-7 col-lg-6' : '' }}" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                                <div class="card-team">
                                    <div class="card-team-photo">
                                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" loading="lazy" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' fill=\'%23e5e7eb\'%3E%3Crect width=\'100\' height=\'100\'/%3E%3Ccircle cx=\'50\' cy=\'40\' r=\'20\' fill=\'%239ca3af\'/%3E%3Cpath d=\'M20 90 A30 30 0 0 1 80 90 Z\' fill=\'%239ca3af\'/%3E%3C/svg%3E';">
                                    </div>
                                    <div class="card-team-body">
                                        <div class="card-team-name">{{ $member->name }}</div>
                                        <div class="card-team-role">
                                            {{ $member->position }}
                                            @if($member->division && !str_contains(strtolower((string) $member->position), strtolower((string) $member->division)))
                                                <span class="text-muted" style="font-size:.74rem;">· {{ $member->division }}</span>
                                            @endif
                                        </div>
                                        @if($member->nim)
                                        <small class="text-muted mt-1" style="font-size:.74rem;">NIM: {{ $member->nim }}</small>
                                        @endif
                                        @php
                                            $ig = $member->instagram_url ?? $member->instagram;
                                            $li = $member->linkedin_url ?? $member->linkedin;
                                            $gh = $member->github_url ?? $member->github;
                                            $email = $member->email;
                                        @endphp
                                        @if($email || $ig || $li || $gh)
                                        <div class="card-team-social mt-2">
                                            @if($email)<a href="mailto:{{ $email }}" class="social-btn" title="Email"><i class="bi bi-envelope"></i></a>@endif
                                            @if($ig)<a href="{{ $ig }}" target="_blank" rel="noopener" class="social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>@endif
                                            @if($li)<a href="{{ $li }}" target="_blank" rel="noopener" class="social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
                                            @if($gh)<a href="{{ $gh }}" target="_blank" rel="noopener" class="social-btn" title="GitHub"><i class="bi bi-github"></i></a>@endif
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Kolom Bendahara --}}
                    @if($bendahara->isNotEmpty())
                    <div class="{{ $sekretaris->isNotEmpty() ? 'col-md-6' : 'col-12' }}">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                            <span style="background:var(--navy);color:#fff;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:6px 20px;border-radius:50px;white-space:nowrap;box-shadow:0 2px 8px rgba(26,46,90,.15);">
                                📌 Bendahara
                            </span>
                            <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                        </div>
                        <div class="row g-3 justify-content-center">
                            @foreach($bendahara as $i => $member)
                            <div class="col-6 col-sm-6 {{ $bendahara->count() === 1 ? 'col-md-7 col-lg-6' : '' }}" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                                <div class="card-team">
                                    <div class="card-team-photo">
                                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" loading="lazy" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' fill=\'%23e5e7eb\'%3E%3Crect width=\'100\' height=\'100\'/%3E%3Ccircle cx=\'50\' cy=\'40\' r=\'20\' fill=\'%239ca3af\'/%3E%3Cpath d=\'M20 90 A30 30 0 0 1 80 90 Z\' fill=\'%239ca3af\'/%3E%3C/svg%3E';">
                                    </div>
                                    <div class="card-team-body">
                                        <div class="card-team-name">{{ $member->name }}</div>
                                        <div class="card-team-role">
                                            {{ $member->position }}
                                            @if($member->division && !str_contains(strtolower((string) $member->position), strtolower((string) $member->division)))
                                                <span class="text-muted" style="font-size:.74rem;">· {{ $member->division }}</span>
                                            @endif
                                        </div>
                                        @if($member->nim)
                                        <small class="text-muted mt-1" style="font-size:.74rem;">NIM: {{ $member->nim }}</small>
                                        @endif
                                        @php
                                            $ig = $member->instagram_url ?? $member->instagram;
                                            $li = $member->linkedin_url ?? $member->linkedin;
                                            $gh = $member->github_url ?? $member->github;
                                            $email = $member->email;
                                        @endphp
                                        @if($email || $ig || $li || $gh)
                                        <div class="card-team-social mt-2">
                                            @if($email)<a href="mailto:{{ $email }}" class="social-btn" title="Email"><i class="bi bi-envelope"></i></a>@endif
                                            @if($ig)<a href="{{ $ig }}" target="_blank" rel="noopener" class="social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>@endif
                                            @if($li)<a href="{{ $li }}" target="_blank" rel="noopener" class="social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
                                            @if($gh)<a href="{{ $gh }}" target="_blank" rel="noopener" class="social-btn" title="GitHub"><i class="bi bi-github"></i></a>@endif
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- ── 3. DIVISI / DEPARTEMEN LAINNYA ── --}}
            @foreach($otherDivisions as $division => $members)
            <div class="mb-5" data-aos="fade-up">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                    <span style="background:var(--navy);color:#fff;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:6px 20px;border-radius:50px;white-space:nowrap;box-shadow:0 2px 8px rgba(26,46,90,.15);">
                        📌 {{ ucwords(str_replace('_',' ',$division)) }}
                    </span>
                    <div style="height:2px;flex:1;background:var(--gray-200);"></div>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach($members as $i => $member)
                    <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($i%4)*70 }}">
                        <div class="card-team">
                            <div class="card-team-photo">
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" loading="lazy" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' fill=\'%23e5e7eb\'%3E%3Crect width=\'100\' height=\'100\'/%3E%3Ccircle cx=\'50\' cy=\'40\' r=\'20\' fill=\'%239ca3af\'/%3E%3Cpath d=\'M20 90 A30 30 0 0 1 80 90 Z\' fill=\'%239ca3af\'/%3E%3C/svg%3E';">
                            </div>
                            <div class="card-team-body">
                                <div class="card-team-name">{{ $member->name }}</div>
                                <div class="card-team-role">
                                    {{ $member->position }}
                                    @if($member->division && !str_contains(strtolower((string) $member->position), strtolower((string) $member->division)))
                                        <span class="text-muted" style="font-size:.74rem;">· {{ $member->division }}</span>
                                    @endif
                                </div>
                                @if($member->nim)
                                <small class="text-muted mt-1" style="font-size:.74rem;">NIM: {{ $member->nim }}</small>
                                @endif
                                @php
                                    $ig = $member->instagram_url ?? $member->instagram;
                                    $li = $member->linkedin_url ?? $member->linkedin;
                                    $gh = $member->github_url ?? $member->github;
                                    $email = $member->email;
                                @endphp
                                @if($email || $ig || $li || $gh)
                                <div class="card-team-social mt-2">
                                    @if($email)<a href="mailto:{{ $email }}" class="social-btn" title="Email"><i class="bi bi-envelope"></i></a>@endif
                                    @if($ig)<a href="{{ $ig }}" target="_blank" rel="noopener" class="social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>@endif
                                    @if($li)<a href="{{ $li }}" target="_blank" rel="noopener" class="social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
                                    @if($gh)<a href="{{ $gh }}" target="_blank" rel="noopener" class="social-btn" title="GitHub"><i class="bi bi-github"></i></a>@endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        @else
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size:3.5rem;color:var(--gray-300);"></i>
            <h5 class="mt-3 fw-bold" style="color:var(--gray-700);">Data pengurus belum tersedia</h5>
            <p style="color:var(--gray-400);font-size:.9rem;">Struktur organisasi untuk periode ini sedang dalam proses pembaruan.</p>
            <a href="{{ route('about.index') }}" class="btn-ghost mt-3" style="font-size:.84rem;">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Tentang Kami
            </a>
        </div>
        @endif
    </div>
</section>
@endsection
