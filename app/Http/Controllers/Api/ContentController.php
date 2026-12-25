<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\News;
use App\Models\Prestasi;
use App\Models\Program;
use App\Models\Project;
use App\Models\Statistic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContentController extends Controller
{
    public function news(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));

        $news = Cache::remember("api_news_{$page}", 300, function () {
            return News::published()
                ->with('category:id,name,slug,color')
                ->select('id', 'title', 'slug', 'excerpt', 'thumbnail', 'author_name', 'published_at', 'category_id', 'views')
                ->latest()
                ->paginate(10);
        });

        return response()->json(['success' => true, 'data' => $news]);
    }

    public function newsShow(string $slug): JsonResponse
    {
        $article = News::published()
            ->with('category:id,name,slug,color')
            ->where('slug', $slug)
            ->first();

        if (!$article) {
            return response()->json(['success' => false, 'message' => 'Berita tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $article]);
    }

    public function projects(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));

        $projects = Cache::remember("api_projects_{$page}", 600, function () {
            return Project::active()
                ->with('category:id,name,slug')
                ->select('id', 'title', 'slug', 'description', 'thumbnail', 'project_url', 'github_url', 'demo_url', 'tech_stack', 'category_id', 'order')
                ->orderBy('order')
                ->orderByDesc('created_at')
                ->paginate(10);
        });

        return response()->json(['success' => true, 'data' => $projects]);
    }

    public function programs(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));

        $programs = Cache::remember("api_programs_{$page}", 600, function () {
            return Program::active()
                ->with('category:id,name,slug')
                ->select('id', 'name', 'slug', 'description', 'thumbnail', 'division', 'status', 'period', 'category_id', 'order')
                ->paginate(10);
        });

        return response()->json(['success' => true, 'data' => $programs]);
    }

    public function events(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));

        $events = Cache::remember("api_events_{$page}", 600, function () {
            return Event::active()
                ->select('id', 'title', 'slug', 'type', 'status', 'location', 'start_date', 'end_date', 'is_free', 'price', 'thumbnail')
                ->orderByDesc('start_date')
                ->paginate(10);
        });

        return response()->json(['success' => true, 'data' => $events]);
    }

    public function prestasi(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));

        $prestasi = Cache::remember("api_prestasi_{$page}", 600, function () {
            return Prestasi::active()
                ->select('id', 'title', 'slug', 'event_name', 'level', 'achievement', 'organizer', 'participant_name', 'year', 'thumbnail')
                ->orderBy('sort_order')
                ->orderByDesc('year')
                ->paginate(10);
        });

        return response()->json(['success' => true, 'data' => $prestasi]);
    }

    public function statistics(): JsonResponse
    {
        $statistics = Cache::remember('api_statistics', 1800, function () {
            return Statistic::active()->get([
                'id', 'key', 'label', 'value', 'unit', 'icon', 'color', 'description',
            ]);
        });

        return response()->json(['success' => true, 'data' => $statistics]);
    }

    public function health(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'status' => 'ok',
            'service' => 'HIMASIKOM Profile API',
            'version' => config('app.version', '1.0.0'),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
