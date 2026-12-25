<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Project;
use App\Models\Program;
use App\Models\Event;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $data = Cache::remember('sitemap.data', config('himasikom.cache.sitemap_minutes') * 60, function () {
            return [
                'news'     => News::published()->select('slug', 'updated_at', 'published_at')->latest()->get(),
                'projects' => Project::active()->select('slug', 'updated_at')->get(),
                'programs' => Program::active()->select('slug', 'updated_at')->get(),
                'events'   => Event::active()->select('slug', 'updated_at')->get(),
                'prestasi' => Prestasi::active()->select('slug', 'updated_at')->get(),
            ];
        });

        $newsItems = $data['news'] ?? collect();
        $projects  = $data['projects'] ?? collect();
        $programs  = $data['programs'] ?? collect();
        $events    = $data['events'] ?? collect();
        $prestasi  = $data['prestasi'] ?? collect();

        $content = view('sitemap', compact('newsItems', 'projects', 'programs', 'events', 'prestasi'))->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /api/\nDisallow: /portal\nDisallow: /admin\n\nSitemap: " . route('sitemap');

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
