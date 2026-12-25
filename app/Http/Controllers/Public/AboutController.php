<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AboutController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllPublic();

        $seo = [
            'title'       => 'Tentang ' . config('himasikom.organization.name'),
            'description' => 'Mengenal lebih jauh tentang ' . config('himasikom.organization.full_name') . '. Visi, misi, sejarah, dan struktur organisasi.',
            'canonical'   => route('about.index'),
        ];

        return view('pages.about.index', compact('settings', 'seo'));
    }

    public function visiMisi()
    {
        $settings = Setting::getAllPublic();

        $seo = [
            'title'     => 'Visi & Misi - ' . config('himasikom.organization.name'),
            'canonical' => route('about.visi-misi'),
        ];

        return view('pages.about.visi-misi', compact('settings', 'seo'));
    }

    public function strukturOrganisasi(Request $request)
    {
        $periods = TeamMember::select('period')
            ->distinct()
            ->orderBy('period', 'desc')
            ->pluck('period')
            ->filter()
            ->values();

        $latestPeriod = $periods->first() ?: Setting::getValue('active_period') ?: '2025/2026';
        $activePeriod = $request->get('period') ?: $latestPeriod;

        $teamMembers = TeamMember::active()
            ->byPeriod($activePeriod)
            ->orderBy('level')
            ->orderBy('order')
            ->get();

        $pimpinan = $teamMembers->filter(function ($item) {
            $div = strtolower(trim($item->division ?? ''));
            $pos = strtolower(trim($item->position ?? ''));
            if (str_contains($pos, 'ketua') || str_contains($pos, 'wakil')) {
                return true;
            }
            if ((empty($div) || in_array($div, ['inti', 'bph', 'pengurus inti'])) && !str_contains($pos, 'sekretaris') && !str_contains($pos, 'bendahara')) {
                return true;
            }
            return false;
        });

        $sekretaris = $teamMembers->filter(function ($item) {
            $div = strtolower(trim($item->division ?? ''));
            $pos = strtolower(trim($item->position ?? ''));
            return $div === 'sekretaris' || str_contains($pos, 'sekretaris');
        });

        $bendahara = $teamMembers->filter(function ($item) {
            $div = strtolower(trim($item->division ?? ''));
            $pos = strtolower(trim($item->position ?? ''));
            return $div === 'bendahara' || str_contains($pos, 'bendahara');
        });

        $knownIds = $pimpinan->pluck('id')->merge($sekretaris->pluck('id'))->merge($bendahara->pluck('id'));
        $otherMembers = $teamMembers->whereNotIn('id', $knownIds);
        $otherDivisions = $otherMembers->groupBy(function ($item) {
            $div = trim($item->division ?? '');
            return empty($div) ? 'Divisi' : $div;
        });

        $teamByDivision = $teamMembers->groupBy(function ($item) {
            $div = trim($item->division ?? '');
            if (empty($div) || in_array(strtolower($div), ['inti', 'bph', 'pengurus inti'])) {
                return 'Pengurus Inti';
            }
            return $div;
        });

        // Ensure 'Pengurus Inti' comes first
        if ($teamByDivision->has('Pengurus Inti')) {
            $inti = $teamByDivision->pull('Pengurus Inti');
            $teamByDivision = collect(['Pengurus Inti' => $inti])->merge($teamByDivision);
        }

        $settings = Setting::getAllPublic();

        $seo = [
            'title'     => 'Struktur Organisasi - ' . config('himasikom.organization.name'),
            'canonical' => route('about.struktur-organisasi'),
        ];

        return view('pages.about.struktur-organisasi', compact(
            'teamMembers', 'pimpinan', 'sekretaris', 'bendahara', 'otherDivisions',
            'teamByDivision', 'settings', 'periods', 'activePeriod', 'seo'
        ));
    }

    public function sejarah()
    {
        $settings = Setting::getAllPublic();

        $seo = [
            'title'     => 'Sejarah - ' . config('himasikom.organization.name'),
            'canonical' => route('about.sejarah'),
        ];

        return view('pages.about.sejarah', compact('settings', 'seo'));
    }
}
