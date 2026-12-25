@extends('layouts.app')
@section('title', 'Kontak - HIMASIKOM')

@section('content')
<div class="page-hero grid-bg" style="background:#fff;">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:var(--gray-300);">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:var(--gray-400);font-size:.82rem;">Beranda</a></li>
                <li class="breadcrumb-item active" style="color:var(--gray-600);font-size:.82rem;">Kontak</li>
            </ol>
        </nav>
        <h1 class="page-hero-title">Hubungi <span class="text-gradient-navy">Kami</span></h1>
        <p class="page-hero-desc">Ada pertanyaan? Kami senang mendengar dari Anda.</p>
    </div>
</div>

<section class="section-gap">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <div style="background:#fff;border:1px solid var(--gray-200);border-radius:var(--r-xl);padding:40px;">
                    <h3 style="font-weight:800;margin-bottom:6px;">Kirim Pesan</h3>
                    <p style="color:var(--gray-500);font-size:.9rem;margin-bottom:28px;">Isi formulir dan kami akan merespons dalam 1×24 jam.</p>

                    @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" id="contactForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg @error('name')is-invalid @enderror" placeholder="Nama Anda" value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span style="color:red;">*</span></label>
                                <input type="email" name="email" class="form-control form-control-lg @error('email')is-invalid @enderror" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subjek <span style="color:red;">*</span></label>
                                <select name="subject" class="form-select form-select-lg @error('subject')is-invalid @enderror" required>
                                    <option value="" disabled selected>Pilih subjek...</option>
                                    <option value="Informasi Umum">Informasi Umum</option>
                                    <option value="Keanggotaan">Keanggotaan</option>
                                    <option value="Kolaborasi">Kolaborasi & Kemitraan</option>
                                    <option value="Kegiatan">Kegiatan & Event</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Pesan <span style="color:red;">*</span></label>
                                <textarea name="message" rows="5" class="form-control @error('message')is-invalid @enderror" placeholder="Tulis pesan Anda..." required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" id="submitBtn" class="btn-primary-solid w-100" style="justify-content:center;border:none;">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                @php $s = $settings ?? $globalSettings ?? []; @endphp
                <h4 style="font-weight:800;margin-bottom:24px;">Informasi Kontak</h4>
                <div class="d-flex flex-column gap-4">
                    @if(!empty($s['contact_address']))
                    <div class="d-flex gap-3">
                        <div style="width:48px;height:48px;border-radius:var(--r);background:rgba(26,46,90,.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-geo-alt" style="color:var(--navy);font-size:1.1rem;"></i>
                        </div>
                        <div><div style="font-weight:700;font-size:.9rem;margin-bottom:3px;">Alamat</div><p style="font-size:.85rem;color:var(--gray-500);line-height:1.65;margin:0;">{{ $s['contact_address'] }}</p></div>
                    </div>
                    @endif
                    @if(!empty($s['contact_email']))
                    <div class="d-flex gap-3">
                        <div style="width:48px;height:48px;border-radius:var(--r);background:rgba(26,46,90,.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-envelope" style="color:var(--navy);font-size:1.1rem;"></i>
                        </div>
                        <div><div style="font-weight:700;font-size:.9rem;margin-bottom:3px;">Email</div><a href="mailto:{{ $s['contact_email'] }}" style="font-size:.85rem;color:var(--navy);">{{ $s['contact_email'] }}</a></div>
                    </div>
                    @endif
                    @if(!empty($s['contact_phone']))
                    <div class="d-flex gap-3">
                        <div style="width:48px;height:48px;border-radius:var(--r);background:rgba(26,46,90,.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-whatsapp" style="color:var(--navy);font-size:1.1rem;"></i>
                        </div>
                        <div><div style="font-weight:700;font-size:.9rem;margin-bottom:3px;">WhatsApp</div><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $s['contact_phone']) }}" target="_blank" style="font-size:.85rem;color:var(--navy);">{{ $s['contact_phone'] }}</a></div>
                    </div>
                    @endif
                </div>

                <div style="margin-top:36px;background:var(--navy);border-radius:var(--r-xl);padding:28px;color:#fff;">
                    <h5 style="font-weight:700;color:#fff;margin-bottom:8px;">Jam Operasional</h5>
                    @foreach(['Senin – Jumat'=>'08.00 – 17.00 WIB','Sabtu'=>'09.00 – 15.00 WIB','Minggu & Hari Libur'=>'Tutup'] as $day=>$time)
                    <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid rgba(255,255,255,.1);font-size:.84rem;">
                        <span style="color:rgba(255,255,255,.7);">{{ $day }}</span>
                        <span style="font-weight:600;color:{{ $time==='Tutup' ? '#fca5a5' : '#fff' }};">{{ $time }}</span>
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
document.getElementById('contactForm').addEventListener('submit',function(){
    const b=document.getElementById('submitBtn');
    b.disabled=true;b.innerHTML='<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
});
</script>
@endpush
