@extends('layouts.app')
@section('title', 'Pendaftaran Berhasil - HIMASIKOM')

@section('content')
<section class="grid-bg d-flex align-items-center justify-content-center" style="min-height:calc(100vh - 92px);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 text-center" data-aos="fade-up">
                <div style="width:80px;height:80px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;">
                    <i class="bi bi-check-lg" style="font-size:2.2rem;color:#10b981;"></i>
                </div>
                <h2 style="font-weight:800;color:var(--gray-900);margin-bottom:10px;">Pendaftaran Berhasil! 🎉</h2>
                <p style="color:var(--gray-500);line-height:1.75;margin-bottom:28px;">
                    Selamat, pendaftaran Anda untuk <strong>{{ $event->title }}</strong> telah diterima. Simpan kode tiket Anda.
                </p>

                @if($registration)
                <div style="background:var(--navy);border-radius:20px;padding:32px;margin-bottom:28px;color:#fff;">
                    <div style="font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.55);margin-bottom:8px;">Kode Tiket Anda</div>
                    <div style="font-size:2.2rem;font-weight:800;letter-spacing:.08em;font-family:monospace;">{{ $registration->ticket_code }}</div>
                    <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(255,255,255,.12);font-size:.84rem;">
                        <div class="d-flex justify-content-between mb-2">
                            <span style="color:rgba(255,255,255,.6);">Nama</span>
                            <span>{{ $registration->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span style="color:rgba(255,255,255,.6);">Email</span>
                            <span>{{ $registration->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:rgba(255,255,255,.6);">Status</span>
                            <span style="background:#fef3c7;color:#d97706;padding:2px 12px;border-radius:50px;font-size:.75rem;font-weight:700;">Menunggu Konfirmasi</span>
                        </div>
                    </div>
                </div>
                @endif

                <div style="background:#fffbeb;border:1.5px solid #fde68a;border-radius:14px;padding:18px;margin-bottom:28px;text-align:left;">
                    <p style="font-size:.84rem;color:#92400e;margin:0;line-height:1.7;">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Konfirmasi pendaftaran akan dikirim ke email Anda. Tunjukkan kode tiket ini saat hari pelaksanaan event.
                    </p>
                </div>

                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('events.index') }}"
                       style="background:var(--navy);color:#fff;padding:11px 28px;border-radius:50px;font-weight:700;font-size:.88rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                        <i class="bi bi-calendar-event"></i> Lihat Event Lainnya
                    </a>
                    <a href="{{ route('home') }}"
                       style="border:1.5px solid var(--gray-200);color:var(--gray-700);padding:11px 28px;border-radius:50px;font-weight:700;font-size:.88rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                        <i class="bi bi-house"></i> Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
