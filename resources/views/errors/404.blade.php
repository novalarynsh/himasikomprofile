@extends('layouts.app')
@section('title', '404 — Halaman Tidak Ditemukan')
@section('content')
<section class="grid-bg d-flex align-items-center justify-content-center" style="min-height:calc(100vh - 92px);">
    <div class="container text-center py-5" data-aos="fade-up">
        <div style="font-size:clamp(5rem,18vw,10rem);font-weight:800;color:var(--gray-200);line-height:1;user-select:none;">404</div>
        <h2 style="font-weight:800;color:var(--gray-900);margin-top:-20px;margin-bottom:12px;">Halaman Tidak Ditemukan</h2>
        <p style="color:var(--gray-500);max-width:460px;margin:0 auto 32px;line-height:1.75;">Halaman yang Anda cari tidak ada atau telah dipindahkan. Silakan kembali ke beranda.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('home') }}" class="btn-primary-solid"><i class="bi bi-house"></i> Kembali ke Beranda</a>
            <a href="{{ route('contact.index') }}" class="btn-outline-dark"><i class="bi bi-envelope"></i> Laporkan Masalah</a>
        </div>
        <div class="mt-5 d-flex flex-wrap justify-content-center gap-2">
            @foreach(['Berita'=>'news.index','Program Kerja'=>'programs.index','Project'=>'projects.index','Galeri'=>'gallery.index'] as $label=>$route)
            <a href="{{ route($route) }}" class="btn-ghost" style="font-size:.8rem;padding:7px 16px;">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</section>
@endsection
