<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestasi::active()->orderBy('sort_order')->orderBy('year', 'desc');

        // Filter by level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Filter by year
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        $prestasi = $query->paginate(12)->withQueryString();

        $levels = Prestasi::active()
            ->whereNotNull('level')
            ->distinct()
            ->pluck('level')
            ->sort()
            ->values();

        $years = Prestasi::active()
            ->whereNotNull('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $seo = [
            'title'       => 'Prestasi - HIMASIKOM',
            'description' => 'Jejak prestasi dan pencapaian membanggakan dari anggota dan tim HIMASIKOM dalam berbagai kompetisi.',
        ];

        return view('pages.prestasi.index', compact('prestasi', 'levels', 'years', 'seo'));
    }

    public function show(string $slug)
    {
        $item = Prestasi::active()->where('slug', $slug)->firstOrFail();

        $related = Prestasi::active()
            ->where('id', '!=', $item->id)
            ->where(function ($q) use ($item) {
                $q->where('level', $item->level)
                  ->orWhere('year', $item->year);
            })
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $seo = [
            'title'       => $item->title . ' - HIMASIKOM',
            'description' => $item->description ?? 'Prestasi HIMASIKOM: ' . $item->title,
        ];

        return view('pages.prestasi.show', compact('item', 'related', 'seo'));
    }
}
