<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolAchievementRequest;
use App\Models\SchoolAchievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolAchievementController extends Controller
{
    public function index(Request $request): View
    {
        $achievements = SchoolAchievement::query()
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
            ->paginate(30)
            ->withQueryString();

        return view('pages.kesiswaan.arsip-prestasi.index', [
            'roleLabel' => 'Kesiswaan',
            'breadcrumb' => [
                ['label' => 'Kesiswaan', 'href' => route('dashboard')],
                ['label' => 'Arsip Prestasi'],
            ],
            'achievements' => $achievements,
            'years' => SchoolAchievement::query()->distinct()->orderByDesc('year')->pluck('year'),
            'categories' => SchoolAchievement::CATEGORIES,
            'levels' => SchoolAchievement::LEVELS,
            'participantTypes' => SchoolAchievement::PARTICIPANT_TYPES,
        ]);
    }

    public function create(): View
    {
        return $this->form(new SchoolAchievement([
            'year' => now()->year,
            'participant_type' => 'siswa',
            'category' => 'keagamaan',
            'level' => 'kota',
            'is_published' => true,
        ]));
    }

    public function store(SchoolAchievementRequest $request): RedirectResponse
    {
        $achievement = SchoolAchievement::create([
            ...$request->validated(),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) SchoolAchievement::max('sort_order') + 1,
        ]);

        activity('kesiswaan')->performedOn($achievement)->log('arsip_prestasi_baru');

        return redirect()->route('arsip-prestasi.index')->with('status', 'Prestasi arsip berhasil ditambahkan.');
    }

    public function edit(SchoolAchievement $achievement): View
    {
        return $this->form($achievement);
    }

    public function update(SchoolAchievementRequest $request, SchoolAchievement $achievement): RedirectResponse
    {
        $achievement->update([
            ...$request->validated(),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        activity('kesiswaan')->performedOn($achievement)->log('arsip_prestasi_diubah');

        return redirect()->route('arsip-prestasi.index')->with('status', 'Prestasi arsip berhasil diperbarui.');
    }

    public function destroy(SchoolAchievement $achievement): RedirectResponse
    {
        $achievement->delete();

        activity('kesiswaan')->log('arsip_prestasi_dihapus');

        return back()->with('status', 'Prestasi arsip dihapus.');
    }

    private function form(SchoolAchievement $achievement): View
    {
        return view('pages.kesiswaan.arsip-prestasi.form', [
            'roleLabel' => 'Kesiswaan',
            'breadcrumb' => [
                ['label' => 'Kesiswaan', 'href' => route('dashboard')],
                ['label' => 'Arsip Prestasi', 'href' => route('arsip-prestasi.index')],
                ['label' => $achievement->exists ? 'Ubah' : 'Tambah'],
            ],
            'achievement' => $achievement,
            'categories' => SchoolAchievement::CATEGORIES,
            'levels' => SchoolAchievement::LEVELS,
            'participantTypes' => SchoolAchievement::PARTICIPANT_TYPES,
            'rankGroups' => SchoolAchievement::RANK_GROUPS,
        ]);
    }
}
