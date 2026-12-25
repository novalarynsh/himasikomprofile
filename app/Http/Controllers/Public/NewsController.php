<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{
    private int $perPage;

    public function __construct()
    {
        $this->perPage = config('himasikom.content.news_per_page', 9);
    }

    public function index(Request $request)
    {
        $query = News::published()->with('category')->latest();

        // Filter by search
        $keyword = trim((string) $request->input('q', $request->input('search', '')));
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                  ->orWhere('excerpt', 'LIKE', "%{$keyword}%")
                  ->orWhere('content', 'LIKE', "%{$keyword}%");
            });
        }

        $news = $query->paginate($this->perPage)->withQueryString();

        $categories = Cache::remember('news.categories', 3600, function () {
            return Category::active()->ofType('news')->withCount(['news' => fn($q) => $q->published()])->get();
        });

        $pinnedNews = Cache::remember('news.pinned', 1800, function () {
            return News::published()->pinned()->latest()->limit(3)->with('category')->get();
        });

        $seo = [
            'title'       => 'Berita & Informasi - ' . config('himasikom.organization.name'),
            'description' => 'Berita terkini dan informasi terbaru dari ' . config('himasikom.organization.full_name'),
            'canonical'   => route('news.index'),
        ];

        return view('pages.news.index', compact('news', 'categories', 'pinnedNews', 'seo'));
    }

    public function show(string $slug)
    {
        $article = News::published()->where('slug', $slug)->with('category')->firstOrFail();

        // Increment views (async in production, sync for now)
        $article->incrementViews();

        $related = Cache::remember("news.related.{$article->id}", 1800, function () use ($article) {
            return News::published()
                ->where('id', '!=', $article->id)
                ->when($article->category_id, fn($q) => $q->where('category_id', $article->category_id))
                ->latest()
                ->limit(3)
                ->with('category')
                ->get();
        });

        $categories = Cache::remember('news.categories', 3600, function () {
            return Category::active()->ofType('news')->withCount(['news' => fn($q) => $q->published()])->get();
        });

        $latestNews = News::published()
            ->where('id', '!=', $article->id)
            ->latest()
            ->limit(5)
            ->get();

        $seo = [
            'title'       => ($article->meta_title ?: $article->title) . ' - ' . config('himasikom.organization.name'),
            'description' => $article->meta_description,
            'keywords'    => $article->meta_keywords,
            'og_image'    => $article->og_image,
            'og_type'     => 'article',
            'canonical'   => route('news.show', $article->slug),
            'published_at'=> $article->published_at?->toISOString(),
            'author'      => $article->author_name,
        ];

        return view('pages.news.show', compact('article', 'related', 'categories', 'latestNews', 'seo'));
    }

    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->where('type', 'news')->firstOrFail();

        $news = News::published()
            ->where('category_id', $category->id)
            ->with('category')
            ->latest()
            ->paginate($this->perPage)
            ->withQueryString();

        $categories = Cache::remember('news.categories', 3600, function () {
            return Category::active()->ofType('news')->withCount(['news' => fn($q) => $q->published()])->get();
        });

        $seo = [
            'title'       => 'Berita ' . $category->name . ' - ' . config('himasikom.organization.name'),
            'description' => $category->description ?: 'Berita dan informasi kategori ' . $category->name,
            'canonical'   => route('news.category', $category->slug),
        ];

        return view('pages.news.category', compact('news', 'category', 'categories', 'seo'));
    }
}
