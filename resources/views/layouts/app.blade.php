@php
    $metaTitle = trim($__env->yieldContent('title')) ?: ($seo['title'] ?? config('himasikom.seo.default_title', 'HIMASIKOM'));
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: ($seo['description'] ?? config('himasikom.seo.default_description', 'Website resmi HIMASIKOM'));
    $metaKeywords = $seo['keywords'] ?? config('himasikom.seo.default_keywords', '');
    $canonicalUrl = trim($__env->yieldContent('canonical')) ?: ($seo['canonical'] ?? url()->current());
    $ogTitle = trim($__env->yieldContent('og_title')) ?: $metaTitle;
    $ogDescription = trim($__env->yieldContent('og_description')) ?: $metaDescription;
    $ogImage = trim($__env->yieldContent('og_image')) ?: ($seo['og_image'] ?? asset(config('himasikom.seo.og_image', '/assets/images/og-default.jpg')));
    $ogType = $seo['og_type'] ?? 'website';
@endphp
<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
@if($metaKeywords)
<meta name="keywords" content="{{ $metaKeywords }}">
@endif
<meta name="robots" content="index, follow">
<link rel="canonical" href="{{ $canonicalUrl }}">

<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:site_name" content="{{ config('himasikom.seo.site_name', 'HIMASIKOM') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<meta name="theme-color" content="#1a2e5a">
<link rel="icon" type="image/x-icon" href="{{ asset('assets/images/logo/favicon.ico') }}">
<link rel="manifest" href="{{ asset('assets/site.webmanifest') }}">
<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
@stack('styles')
</head>
<body>

<div id="preloader"><div class="loader-ring"></div></div>
<button id="scrollToTop" aria-label="Scroll ke atas"><i class="bi bi-chevron-up"></i></button>

@include('components.layout.navbar')

<main id="main-content">@yield('content')</main>

@include('components.layout.footer')

{{-- Lightbox --}}
<div class="lightbox-overlay" id="lightbox">
    <button class="lightbox-close" id="lightboxClose" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
    <button class="lightbox-nav prev" id="lightboxPrev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
    <button class="lightbox-nav next" id="lightboxNext" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
    <img src="" alt="" class="lightbox-img" id="lightboxImg">
    <div class="lightbox-caption" id="lightboxCaption"></div>
</div>

@if(session('success'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div class="toast show align-items-center text-bg-success border-0">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
