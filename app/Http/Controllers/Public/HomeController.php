<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Prestasi;
use App\Models\Program;
use App\Models\Project;
use App\Models\Statistic;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $ttlSeconds = (int) config('himasikom.cache.homepage_minutes', 30) * 60;

        $data = Cache::remember('homepage.data', $ttlSeconds, function () {
            return [
                'banners'           => Banner::active()->orderByDesc('created_at')->limit(config('himasikom.content.max_hero_sliders', 5))->get(),
                'featured_news'     => News::published()->featured()->latest()->limit(3)->with('category')->get(),
                'latest_news'       => News::published()->latest()->limit(6)->with('category')->get(),
                'featured_prestasi' => Prestasi::active()->orderBy('sort_order')->limit(6)->get(),
                'featured_projects' => Project::active()->featured()->latest()->limit(6)->with('category')->get(),
                'featured_programs' => Program::active()->where('is_featured', true)->limit(6)->get(),
                'latest_gallery'    => Gallery::active()->where('is_featured', true)->limit(8)->with('program')->get(),
                'statistics'        => Statistic::active()->get(),
            ];
        });

        $seo = [
            'title'       => config('himasikom.seo.default_title'),
            'description' => config('himasikom.seo.default_description'),
            'keywords'    => config('himasikom.seo.default_keywords'),
            'og_image'    => asset(config('himasikom.seo.og_image')),
            'canonical'   => route('home'),
        ];

        return view('pages.home.index', compact('data', 'seo'));
    }
}
