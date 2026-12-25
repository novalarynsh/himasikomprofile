<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">

    {{-- Static Pages --}}
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('about.index') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('about.visi-misi') }}</loc>
        <changefreq>yearly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('about.struktur-organisasi') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('about.sejarah') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('events.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('programs.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('prestasi.index') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('projects.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('news.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('gallery.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('contact.index') }}</loc>
        <changefreq>yearly</changefreq>
        <priority>0.6</priority>
    </url>

    {{-- News Articles --}}
    @foreach($newsItems as $item)
    <url>
        <loc>{{ route('news.show', $item->slug) }}</loc>
        @if($item->updated_at)<lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>@endif
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
        @if($item->published_at && $item->published_at >= now()->subDays(2))
        <news:news>
            <news:publication>
                <news:name>HIMASIKOM</news:name>
                <news:language>id</news:language>
            </news:publication>
            <news:publication_date>{{ $item->published_at->toAtomString() }}</news:publication_date>
            <news:title>{{ htmlspecialchars((string) $item->title, ENT_XML1, 'UTF-8') }}</news:title>
        </news:news>
        @endif
    </url>
    @endforeach

    {{-- Projects --}}
    @foreach($projects as $item)
    <url>
        <loc>{{ route('projects.show', $item->slug) }}</loc>
        @if($item->updated_at)<lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>@endif
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach

    {{-- Programs --}}
    @foreach($programs as $item)
    <url>
        <loc>{{ route('programs.show', $item->slug) }}</loc>
        @if($item->updated_at)<lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>@endif
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach

    {{-- Events --}}
    @foreach($events as $item)
    <url>
        <loc>{{ route('events.show', $item->slug) }}</loc>
        @if($item->updated_at)<lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>@endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    {{-- Prestasi --}}
    @foreach($prestasi as $item)
    <url>
        <loc>{{ route('prestasi.show', $item->slug) }}</loc>
        @if($item->updated_at)<lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>@endif
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach

</urlset>
