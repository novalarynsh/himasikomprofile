<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Category;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::active()->with('category')->orderBy('order')->orderBy('created_at', 'desc');

        $categorySlug = $request->input('category', $request->input('kategori'));
        if (!empty($categorySlug)) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $projects = $query->paginate(config('himasikom.content.projects_per_page'))->withQueryString();

        $categories = Category::active()->ofType('project')
            ->withCount(['projects' => fn($q) => $q->active()])
            ->get();

        $seo = [
            'title'       => 'Hasil Project - ' . config('himasikom.organization.name'),
            'description' => 'Kumpulan project dan karya mahasiswa ' . config('himasikom.organization.full_name'),
            'canonical'   => route('projects.index'),
        ];

        return view('pages.projects.index', compact('projects', 'categories', 'seo'));
    }

    public function show(string $slug)
    {
        $project = Project::active()->where('slug', $slug)->with('category')->firstOrFail();
        $project->incrementViews();

        $relatedProjects = Project::active()
            ->where('id', '!=', $project->id)
            ->when($project->category_id, fn($q) => $q->where('category_id', $project->category_id))
            ->limit(3)->get();
        $related = $relatedProjects;

        $seo = [
            'title'       => $project->title . ' - ' . config('himasikom.organization.name'),
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 160),
            'og_image'    => $project->thumbnail_url,
            'canonical'   => route('projects.show', $project->slug),
        ];

        return view('pages.projects.show', compact('project', 'related', 'relatedProjects', 'seo'));
    }
}
