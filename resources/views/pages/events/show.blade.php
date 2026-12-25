@extends('layouts.app')
@section('title', $seo['title'] ?? $event->title)
@section('meta_description', $seo['description'] ?? '')

@section('content')

<div class="page-hero grid-bg" style="background:#fff;">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Daftar Event</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($event->title, 35) }}</li>
            </ol>
        </nav>
        <div class="d-flex gap-2 mb-3 flex-wrap">
            <span style="background:{{ $event->status_color }};color:#fff;font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px;letter-spacing:.06em;text-transform:uppercase;">
                ● {{ $event->status_label }}
            </span>
            <span style="background:var(--gray-100);color:var(--gray-600,#4b5563);font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px;letter-spacing:.06em;text-transform:uppercase;">
                {{ $event->type_label }}
            </span>
        </div>
        <h1 class="page-hero-title">{{ $event->title }}</h1>
    </div>
</div>

<section class="section-gap">
    <div class="container">
        <div class="row g-5">

            {{-- Main --}}
            <div class="col-lg-8">
                {{-- Thumbnail --}}
                <div style="border-radius:16px;overflow:hidden;margin-bottom:32px;max-height:420px;">
                    <img src="{{ $event->thumbnail_url }}" alt="{{ $event->title }}"
                         style="width:100%;height:420px;object-fit:cover;display:block;">
                </div>

                {{-- Description --}}
                <h3 style="font-weight:800;margin-bottom:16px;">Tentang Event</h3>
                <div class="article-body mb-5">
                    {!! $event->description ?? '<p>Informasi detail event akan segera diupdate.</p>' !!}
                </div>

                {{-- Requirements --}}
                @if($event->requirements)
                <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:16px;padding:24px;margin-bottom:32px;">
                    <h5 style="font-weight:700;margin-bottom:14px;"><i class="bi bi-clipboard-check me-2 text-navy"></i>Persyaratan Peserta</h5>
                    <div style="font-size:.9rem;color:var(--gray-600,#4b5563);line-height:1.85;white-space:pre-line;">{{ $event->requirements }}</div>
                </div>
                @endif

                {{-- Registration Form --}}
                <div id="daftar"></div>
                @if($event->is_registration_open && !$isFull)
                <div style="background:#fff;border:2px solid var(--navy);border-radius:20px;padding:36px;">
                    <h3 style="font-weight:800;margin-bottom:6px;color:var(--navy);">
                        <i class="bi bi-pencil-square me-2"></i>Form Pendaftaran
                    </h3>
                    <p style="color:var(--gray-500);font-size:.88rem;margin-bottom:28px;">
                        Isi formulir di bawah ini untuk mendaftar. Pastikan data yang diisi sudah benar.
                        @if($slotsLeft)
                        <span style="color:#ef4444;font-weight:600;"> Sisa kuota: {{ $slotsLeft }} orang.</span>
                        @endif
                    </p>

                    @if($errors->any())
                    <div class="alert alert-danger d-flex gap-2 mb-4">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                    @endif
                    @if(session('error'))
                    <div class="alert alert-danger mb-4">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('events.register', $event->slug) }}" method="POST" id="regForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                       placeholder="Nama sesuai KTP" value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Aktif <span style="color:red;">*</span></label>
                                <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                                       placeholder="email@contoh.com" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor WhatsApp <span style="color:red;">*</span></label>
                                <input type="text" name="phone" class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                       placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIM / Nomor Induk</label>
                                <input type="text" name="student_id" class="form-control form-control-lg"
                                       placeholder="Nomor Induk Mahasiswa" value="{{ old('student_id') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Program Studi</label>
                                <input type="text" name="major" class="form-control form-control-lg"
                                       placeholder="Sistem Informasi / Ilmu Komputer" value="{{ old('major') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Semester</label>
                                <select name="semester" class="form-select form-select-lg">
                                    <option value="">Pilih semester...</option>
                                    @foreach(range(1, 14) as $s)
                                    <option value="{{ $s }}" {{ old('semester') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Motivasi Mengikuti Event</label>
                                <textarea name="motivation" rows="3" class="form-control"
                                          placeholder="Tuliskan motivasi Anda mengikuti event ini...">{{ old('motivation') }}</textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" id="submitReg"
                                        style="background:var(--navy);color:#fff;border:none;padding:13px 36px;border-radius:50px;font-weight:700;font-size:.95rem;cursor:pointer;width:100%;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px;">
                                    <i class="bi bi-send"></i> Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                @elseif($isFull)
                <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:16px;padding:28px;text-align:center;">
                    <i class="bi bi-people-fill" style="font-size:2.5rem;color:#ef4444;margin-bottom:12px;display:block;"></i>
                    <h5 style="font-weight:700;color:#dc2626;">Kuota Penuh</h5>
                    <p style="color:#ef4444;margin:0;font-size:.9rem;">Maaf, kuota pendaftaran untuk event ini sudah penuh.</p>
                </div>

                @elseif($event->status === 'done')
                <div style="background:var(--gray-50);border:1.5px solid var(--gray-200);border-radius:16px;padding:28px;text-align:center;">
                    <i class="bi bi-check-circle" style="font-size:2.5rem;color:var(--gray-400);margin-bottom:12px;display:block;"></i>
                    <h5 style="font-weight:700;color:var(--gray-600,#4b5563);">Event Telah Selesai</h5>
                    <p style="color:var(--gray-400);margin:0;font-size:.9rem;">Event ini sudah selesai diselenggarakan.</p>
                </div>

                @elseif($event->status === 'upcoming')
                <div style="background:#fffbeb;border:1.5px solid #fde68a;border-radius:16px;padding:28px;text-align:center;">
                    <i class="bi bi-clock" style="font-size:2.5rem;color:#f59e0b;margin-bottom:12px;display:block;"></i>
                    <h5 style="font-weight:700;color:#d97706;">Pendaftaran Belum Dibuka</h5>
                    <p style="color:#f59e0b;margin:0;font-size:.9rem;">
                        Pendaftaran dibuka pada {{ $event->registration_open?->translatedFormat('d F Y, H:i') ?? '-' }} WIB.
                    </p>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:92px;">

                    {{-- Info Card --}}
                    <div class="sidebar-box mb-4">
                        <div class="sidebar-box-title">Informasi Event</div>
                        @foreach([
                            ['icon'=>'calendar-event','label'=>'Tanggal','value'=>$event->start_date?->translatedFormat('d F Y')],
                            ['icon'=>'clock','label'=>'Waktu','value'=>$event->start_date ? $event->start_date->format('H:i').' – '.($event->end_date?->format('H:i') ?? '?').' WIB' : null],
                            ['icon'=>'geo-alt','label'=>'Lokasi','value'=>$event->location],
                            ['icon'=>'people','label'=>'Kuota','value'=>$event->max_participants ? $event->max_participants.' peserta' : 'Tidak terbatas'],
                            ['icon'=>'cash','label'=>'Biaya','value'=>$event->is_free ? 'Gratis' : 'Rp '.number_format((float) ($event->price ?? 0), 0, ',', '.')],
                            ['icon'=>'calendar-check','label'=>'Daftar s/d','value'=>$event->registration_close?->translatedFormat('d F Y, H:i')],
                        ] as $info)
                        @if($info['value'])
                        <div class="d-flex align-items-start gap-3 py-2" style="border-bottom:1px solid var(--gray-100);">
                            <i class="bi bi-{{ $info['icon'] }}" style="color:var(--navy);margin-top:2px;font-size:14px;flex-shrink:0;"></i>
                            <div>
                                <div style="font-size:.7rem;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">{{ $info['label'] }}</div>
                                <div style="font-size:.88rem;font-weight:600;color:var(--gray-900);">{{ $info['value'] }}</div>
                            </div>
                        </div>
                        @endif
                        @endforeach

                        @if($event->contact_wa)
                        <div class="mt-3">
                            <a href="https://wa.me/{{ $event->contact_wa }}" target="_blank" rel="noopener"
                               style="background:#25d366;color:#fff;border-radius:50px;padding:9px 18px;font-size:.84rem;font-weight:700;display:flex;align-items:center;gap:8px;text-decoration:none;justify-content:center;">
                                <i class="bi bi-whatsapp"></i> Hubungi Panitia
                            </a>
                        </div>
                        @endif
                    </div>

                    {{-- CTA daftar --}}
                    @if($event->is_registration_open && !$isFull)
                    <a href="#daftar"
                       style="background:var(--navy);color:#fff;border-radius:50px;padding:13px 18px;font-size:.9rem;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;margin-bottom:12px;transition:all .2s;">
                        <i class="bi bi-pencil-square"></i> Daftar Sekarang
                    </a>
                    @endif
                    <a href="{{ route('events.index') }}"
                       style="border:1.5px solid var(--gray-200);color:var(--gray-700);border-radius:50px;padding:10px 18px;font-size:.84rem;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;transition:all .2s;">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Event
                    </a>
                </div>
            </div>
        </div>

        {{-- Related Events --}}
        @if($related->count() > 0)
        <div class="mt-5 pt-4" style="border-top:1px solid var(--gray-200);">
            <h4 style="font-weight:800;margin-bottom:24px;">Event Lainnya</h4>
            <div class="row g-4">
                @foreach($related as $rel)
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                    @include('pages.events._card', ['event' => $rel])
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('regForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('submitReg');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
});
</script>
@endpush
