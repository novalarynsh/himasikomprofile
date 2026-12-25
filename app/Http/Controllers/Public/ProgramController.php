<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = Program::with(['category', 'galleries'])
            ->active()
            ->when($request->get('category'), function ($q, $slug) {
                $q->whereHas('category', fn($c) => $c->where('slug', $slug));
            })
            ->paginate(9);

        $categories = Cache::remember('program_categories', 3600, function () {
            return Category::active()->ofType('program')->withCount(['programs' => function ($q) {
                $q->active();
            }])->get();
        });

        $seo = [
            'title' => 'Program Kerja - HIMASIKOM',
            'description' => 'Program kerja dan kegiatan HIMASIKOM yang dirancang untuk pengembangan anggota di bidang sistem informasi dan komputer.',
            'keywords' => 'program kerja himasikom, kegiatan himasikom, divisi himasikom',
        ];

        return view('pages.programs.index', compact('programs', 'categories', 'seo'));
    }

    public function show(string $slug)
    {
        $program = Program::with(['category', 'galleries'])
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        $relatedPrograms = Program::with('category')
            ->active()
            ->where('id', '!=', $program->id)
            ->where(function ($q) use ($program) {
                $q->where('category_id', $program->category_id)
                    ->orWhere('division', $program->division);
            })
            ->limit(3)
            ->get();

        $seo = [
            'title' => $program->name . ' - Program Kerja HIMASIKOM',
            'description' => $program->description ?? 'Program kerja HIMASIKOM: ' . $program->name,
            'keywords' => 'program kerja, ' . $program->name . ', himasikom',
        ];

        return view('pages.programs.show', compact('program', 'relatedPrograms', 'seo'));
    }

    public function documentation(Request $request)
    {
        $galleries = Gallery::with('program')
            ->whereHas('program', function ($q) {
                $q->active();
            })
            ->when($request->get('program'), function ($q, $slug) {
                $q->whereHas('program', fn($p) => $p->where('slug', $slug));
            })
            ->latest()
            ->paginate(12);

        $programs = Program::active()->orderBy('name')->get();

        $seo = [
            'title' => 'Dokumentasi Kegiatan - HIMASIKOM',
            'description' => 'Dokumentasi foto dan video seluruh kegiatan dan program kerja HIMASIKOM.',
            'keywords' => 'dokumentasi kegiatan himasikom, galeri program kerja',
        ];

        return view('pages.programs.documentation', compact('galleries', 'programs', 'seo'));
    }
}
