<?php

namespace App\Http\Controllers\Publikasi;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeadmasterRequest;
use App\Models\Headmaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeadmasterController extends Controller
{
    public function index(): View
    {
        return view('pages.publikasi.headmaster.index', [
            'roleLabel' => 'Publikasi',
            'breadcrumb' => [
                ['label' => 'Publikasi', 'href' => route('dashboard')],
                ['label' => 'Kepala Madrasah'],
            ],
            'headmasters' => Headmaster::orderBy('period_start')->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Headmaster([
            'period_start' => (int) (Headmaster::max('period_end') ?: now()->year),
            'appointed_by' => 'yayasan_almaarif',
            'is_published' => true,
        ]));
    }

    public function store(HeadmasterRequest $request): RedirectResponse
    {
        $headmaster = new Headmaster([
            'sort_order' => (int) Headmaster::max('sort_order') + 1,
        ]);

        $this->save($headmaster, $request);

        return redirect()->route('cms.headmaster.index')->with('status', 'Kepala madrasah berhasil ditambahkan.');
    }

    public function edit(Headmaster $headmaster): View
    {
        return $this->form($headmaster);
    }

    public function update(HeadmasterRequest $request, Headmaster $headmaster): RedirectResponse
    {
        $this->save($headmaster, $request);

        return redirect()->route('cms.headmaster.index')->with('status', 'Data kepala madrasah diperbarui.');
    }

    public function destroy(Headmaster $headmaster): RedirectResponse
    {
        $this->deletePhoto($headmaster);
        $headmaster->delete();

        return back()->with('status', 'Data kepala madrasah dihapus.');
    }

    private function save(Headmaster $headmaster, HeadmasterRequest $request): void
    {
        $data = $request->validated();
        $data['period_end'] = $data['period_end'] ?? null;
        $data['period_label'] = $data['period_start'].'–'.($data['period_end'] ?? 'sekarang');
        $data['is_current'] = $request->boolean('is_current') || $data['period_end'] === null;
        $data['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : true;

        $headmaster->fill($data);

        if (! $headmaster->exists) {
            $headmaster->save();
        }

        if ($request->file('photo')) {
            $this->savePhoto($headmaster, $request->file('photo'));
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($headmaster);
        }

        $headmaster->save();

        if ($headmaster->is_current) {
            Headmaster::whereKeyNot($headmaster->id)->update(['is_current' => false]);
        }
    }

    private function savePhoto(Headmaster $headmaster, UploadedFile $photo): void
    {
        $this->deletePhoto($headmaster);

        $extension = strtolower($photo->getClientOriginalExtension() ?: 'jpg');
        $headmaster->photo_path = $photo->storeAs('kepala-madrasah', $headmaster->period_start.'-'.$headmaster->id.'.'.$extension, 'public');
    }

    private function deletePhoto(Headmaster $headmaster): void
    {
        if ($headmaster->photo_path && Storage::disk('public')->exists($headmaster->photo_path)) {
            Storage::disk('public')->delete($headmaster->photo_path);
        }
    }

    private function form(Headmaster $headmaster): View
    {
        return view('pages.publikasi.headmaster.form', [
            'roleLabel' => 'Publikasi',
            'breadcrumb' => [
                ['label' => 'Publikasi', 'href' => route('dashboard')],
                ['label' => 'Kepala Madrasah', 'href' => route('cms.headmaster.index')],
                ['label' => $headmaster->exists ? 'Ubah' : 'Tambah'],
            ],
            'headmaster' => $headmaster,
            'appointedByOptions' => Headmaster::APPOINTED_BY,
        ]);
    }
}
