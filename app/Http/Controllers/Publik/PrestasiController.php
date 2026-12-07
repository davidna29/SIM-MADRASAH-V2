<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\SchoolAchievement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrestasiController extends Controller
{
    public function index(Request $request): View
    {
        $base = SchoolAchievement::query()->published();

        $achievements = (clone $base)
            ->when($request->integer('tahun'), fn ($query, $year) => $query->where('year', $year))
            ->when($request->filled('kategori'), fn ($query) => $query->where('category', $request->string('kategori')))
            ->when($request->filled('tingkat'), fn ($query) => $query->where('level', $request->string('tingkat')))
            ->when($request->filled('peserta'), fn ($query) => $query->where('participant_type', $request->string('peserta')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($inner) => $inner
                    ->where('activity', 'like', $term)
                    ->orWhere('participant_name', 'like', $term)
                    ->orWhere('organizer', 'like', $term));
            })
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featured = (clone $base)
            ->where('is_featured', true)
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $years = (clone $base)->distinct()->orderByDesc('year')->pluck('year');
        $categoryCounts = (clone $base)
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $stats = [
            'total' => (clone $base)->count(),
            'years' => [(clone $base)->min('year'), (clone $base)->max('year')],
            'nasional' => (clone $base)->whereIn('level', ['nasional', 'internasional'])->count(),
            'medali' => (clone $base)->where('rank_group', 'medali')->count(),
        ];

        return view('pages.publik.prestasi', [
            'achievements' => $achievements,
            'grouped' => $achievements->groupBy('year'),
            'featured' => $featured,
            'years' => $years,
            'categoryCounts' => $categoryCounts,
            'categories' => SchoolAchievement::CATEGORIES,
            'levels' => SchoolAchievement::LEVELS,
            'participantTypes' => SchoolAchievement::PARTICIPANT_TYPES,
            'stats' => $stats,
            'hasFilter' => $request->filled('tahun') || $request->filled('kategori') || $request->filled('tingkat') || $request->filled('peserta') || $request->filled('q'),
        ]);
    }
}
