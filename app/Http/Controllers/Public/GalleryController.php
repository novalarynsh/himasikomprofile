<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Program;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with('program')->active();

        if ($request->filled('program')) {
            $query->whereHas('program', function ($q) use ($request) {
                $q->where('slug', $request->program);
            });
        }

        $galleries = $query->latest()->paginate(16)->withQueryString();

        $programs = Program::active()->orderBy('name')->get();

        $seo = [
            'title' => 'Galeri Kegiatan - HIMASIKOM',
            'description' => 'Galeri foto dokumentasi seluruh kegiatan dan program kerja HIMASIKOM.',
            'keywords' => 'galeri himasikom, foto kegiatan himasikom',
        ];

        return view('pages.gallery.index', compact('galleries', 'programs', 'seo'));
    }

    public function byProgram(string $slug)
    {
        $program = Program::where('slug', $slug)->active()->firstOrFail();

        $galleries = Gallery::where('program_id', $program->id)->latest()->paginate(16);
        $programs = Program::active()->orderBy('name')->get();

        $seo = [
            'title' => 'Galeri ' . $program->name . ' - HIMASIKOM',
            'description' => 'Dokumentasi foto kegiatan ' . $program->name . ' HIMASIKOM.',
            'keywords' => 'galeri, ' . $program->name . ', himasikom',
        ];

        return view('pages.gallery.by_program', compact('program', 'galleries', 'programs', 'seo'));
    }
}
