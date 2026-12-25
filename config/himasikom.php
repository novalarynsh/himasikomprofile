<?php

return [

    /*
    |--------------------------------------------------------------------------
    | HIMASIKOM Application Settings
    |--------------------------------------------------------------------------
    */

    'organization' => [
        'name'         => env('APP_ORG_NAME', 'HIMASIKOM'),
        'full_name'    => env('APP_ORG_FULL_NAME', 'Himpunan Mahasiswa Sistem Komputer'),
        'tagline'      => env('APP_ORG_TAGLINE', 'Bersama Membangun Masa Depan Digital'),
        'founded_year' => env('APP_ORG_FOUNDED', 2002),
        'email'        => env('APP_ORG_EMAIL', 'raharja.himasikom@gmail.com'),
        'address'      => env('APP_ORG_ADDRESS', 'Modern, Jl. Jenderal Sudirman No.40, Cikokol, Kec. Tangerang, Kota Tangerang, Banten 15117'),
        'logo'         => env('APP_ORG_LOGO', '/assets/images/logo/logo.png'),
        'logo_white'   => env('APP_ORG_LOGO_WHITE', '/assets/images/logo/himasikom-logo-white.png'),
        'favicon'      => env('APP_ORG_FAVICON', '/assets/images/logo/favicon.ico'),
    ],

    'social_media' => [
        'instagram'  => env('SOCIAL_INSTAGRAM', 'https://www.instagram.com/himasikom_rhj/'),
        // 'twitter'    => env('SOCIAL_TWITTER', 'https://twitter.com/himasikom'),
        // 'youtube'    => env('SOCIAL_YOUTUBE', 'https://youtube.com/@himasikom'),
        // 'linkedin'   => env('SOCIAL_LINKEDIN', 'https://linkedin.com/company/himasikom'),
        'github'     => env('SOCIAL_GITHUB', 'https://github.com/himasikom'),
        'tiktok'     => env('SOCIAL_TIKTOK', 'https://www.tiktok.com/@himasikom.raharja?is_from_webapp=1&sender_device=pc'),
        'facebook'   => env('SOCIAL_FACEBOOK', ''),
    ],

    'portal' => [
        'url'     => env('PORTAL_URL', 'https://portal.himasikom.com'),
        'api_url' => env('PORTAL_API_URL', 'https://portal.himasikom.com/api'),
        'api_key' => env('PORTAL_API_KEY', ''),
    ],

    'seo' => [
        'site_name'           => env('SEO_SITE_NAME', 'HIMASIKOM'),
        'default_title'       => env('SEO_DEFAULT_TITLE', 'HIMASIKOM - Himpunan Mahasiswa Sistem Komputer'),
        'default_description' => env('SEO_DEFAULT_DESCRIPTION', 'Website resmi HIMASIKOM. Informasi organisasi, program kerja, dan berita terkini.'),
        'default_keywords'    => env('SEO_DEFAULT_KEYWORDS', 'HIMASIKOM, himpunan mahasiswa, sistem informasi, komputer'),
        'twitter_site'        => env('SEO_TWITTER_SITE', '@himasikom'),
        'og_image'            => env('SEO_OG_IMAGE', '/assets/images/og-default.jpg'),
        'google_analytics_id' => env('GOOGLE_ANALYTICS_ID', ''),
        'google_tag_manager'  => env('GOOGLE_TAG_MANAGER', ''),
    ],

    'content' => [
        'news_per_page'        => env('CONTENT_NEWS_PER_PAGE', 9),
        'projects_per_page'    => env('CONTENT_PROJECTS_PER_PAGE', 9),
        'programs_per_page'    => env('CONTENT_PROGRAMS_PER_PAGE', 6),
        'gallery_per_page'     => env('CONTENT_GALLERY_PER_PAGE', 12),
        'max_featured_news'    => 3,
        'max_featured_projects' => 6,
        'max_hero_sliders'     => 5,
    ],

    'upload' => [
        'max_size'       => env('MAX_UPLOAD_SIZE', 5120),
        'allowed_types'  => explode(',', env('ALLOWED_IMAGE_TYPES', 'jpeg,png,jpg,gif,webp')),
        'image_quality'  => env('IMAGE_QUALITY', 85),
        'disk'           => env('UPLOAD_DISK', 'public'),
        'paths' => [
            'news'         => 'uploads/news',
            'projects'     => 'uploads/projects',
            'programs'     => 'uploads/programs',
            'gallery'      => 'uploads/gallery',
            'team'         => 'uploads/team',
            'banners'      => 'uploads/banners',
            'logo'         => 'uploads/logo',
            'documents'    => 'uploads/documents',
        ],
    ],

    'cache' => [
        'ttl_minutes'      => env('CACHE_TTL_MINUTES', 60),
        'sitemap_minutes'  => env('SITEMAP_CACHE_MINUTES', 1440),
        'homepage_minutes' => 30,
        'news_minutes'     => 15,
    ],

    'maintenance' => [
        'enabled'       => env('MAINTENANCE_MODE', false),
        'message'       => env('MAINTENANCE_MESSAGE', 'Website sedang dalam pemeliharaan. Silakan kembali beberapa saat lagi.'),
        'allowed_ips'   => explode(',', env('MAINTENANCE_ALLOWED_IPS', '127.0.0.1')),
    ],

];
