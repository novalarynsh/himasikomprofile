<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\News;
use App\Models\Prestasi;
use App\Models\Program;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        $results = collect();
        $totalCount = 0;

        if (mb_strlen($query) >= 3) {
            $news = News::published()
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('excerpt', 'LIKE', "%{$query}%")
                        ->orWhere('content', 'LIKE', "%{$query}%");
                })
                ->select('id', 'title', 'slug', 'excerpt', 'content', 'thumbnail', 'published_at', 'category_id')
                ->with('category')
                ->limit(5)
                ->get()
                ->map(fn (News $item) => [
                    'id'            => $item->id,
                    'title'         => $item->title,
                    'excerpt'       => $item->excerpt_short,
                    'type'          => 'news',
                    'type_label'    => 'Berita',
                    'url'           => route('news.show', $item->slug),
                    'thumbnail_url' => $item->thumbnail_url,
                    'date_label'    => $item->published_at?->format('d M Y'),
                ]);

            $projects = Project::active()
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->orWhere('tech_stack', 'LIKE', "%{$query}%");
                })
                ->select('id', 'title', 'slug', 'description', 'thumbnail', 'category_id')
                ->with('category')
                ->limit(5)
                ->get()
                ->map(fn (Project $item) => [
                    'id'            => $item->id,
                    'title'         => $item->title,
                    'excerpt'       => Str::limit(strip_tags((string) $item->description), 120),
                    'type'          => 'project',
                    'type_label'    => 'Project',
                    'url'           => route('projects.show', $item->slug),
                    'thumbnail_url' => $item->thumbnail_url,
                    'date_label'    => null,
                ]);

            $programs = Program::active()
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
                })
                ->select('id', 'name', 'slug', 'description', 'thumbnail', 'category_id')
                ->limit(5)
                ->get()
                ->map(fn (Program $item) => [
                    'id'            => $item->id,
                    'title'         => $item->name,
                    'excerpt'       => Str::limit(strip_tags((string) $item->description), 120),
                    'type'          => 'program',
                    'type_label'    => 'Program Kerja',
                    'url'           => route('programs.show', $item->slug),
                    'thumbnail_url' => $item->thumbnail_url,
                    'date_label'    => null,
                ]);

            $events = Event::active()
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->orWhere('location', 'LIKE', "%{$query}%");
                })
                ->select('id', 'title', 'slug', 'description', 'thumbnail', 'start_date')
                ->limit(5)
                ->get()
                ->map(fn (Event $item) => [
                    'id'            => $item->id,
                    'title'         => $item->title,
                    'excerpt'       => Str::limit(strip_tags((string) $item->description), 120),
                    'type'          => 'event',
                    'type_label'    => 'Event',
                    'url'           => route('events.show', $item->slug),
                    'thumbnail_url' => $item->thumbnail_url,
                    'date_label'    => $item->start_date?->format('d M Y'),
                ]);

            $prestasi = Prestasi::active()
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('event_name', 'LIKE', "%{$query}%")
                        ->orWhere('achievement', 'LIKE', "%{$query}%");
                })
                ->select('id', 'title', 'slug', 'description', 'event_name', 'achievement', 'level', 'year', 'thumbnail')
                ->limit(5)
                ->get()
                ->map(fn (Prestasi $item) => [
                    'id'            => $item->id,
                    'title'         => $item->title,
                    'excerpt'       => Str::limit(strip_tags($item->description ?: "{$item->achievement} - {$item->event_name}"), 120),
                    'type'          => 'prestasi',
                    'type_label'    => 'Prestasi',
                    'url'           => route('prestasi.show', $item->slug),
                    'thumbnail_url' => $item->thumbnail_url,
                    'date_label'    => $item->year ? (string) $item->year : null,
                ]);

            $results = collect()
                ->concat($news)
                ->concat($events)
                ->concat($programs)
                ->concat($projects)
                ->concat($prestasi)
                ->sortBy('title')
                ->values();

            $totalCount = $results->count();
        }

        $seo = [
            'title'       => $query ? "Hasil Pencarian: {$query} - HIMASIKOM" : 'Pencarian - HIMASIKOM',
            'description' => $query
                ? "Hasil pencarian untuk kata kunci {$query} di website HIMASIKOM."
                : 'Cari berita, event, program kerja, project, dan prestasi di website HIMASIKOM.',
            'canonical'   => route('search'),
        ];

        return view('pages.search.index', compact('query', 'results', 'totalCount', 'seo'));
    }
}
