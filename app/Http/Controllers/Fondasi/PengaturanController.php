<?php

namespace App\Http\Controllers\Fondasi;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Publikasi\HomeVideoService;
use App\Support\Media\YoutubeUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $settings = Setting::getAll();

        return view('pages.fondasi.pengaturan', [
            'roleLabel' => 'Super Admin',
            'breadcrumb' => [
                ['label' => 'Fondasi', 'href' => route('dashboard')],
                ['label' => 'Pengaturan Sistem'],
            ],
            'settings' => $settings,
            'logoUrl' => Setting::logoUrl($settings),
            'homeVideo' => app(HomeVideoService::class)->resolve(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Data Utama
            'madrasah_name' => 'required|string|max:200',
            'madrasah_nsm' => 'nullable|string|max:20',
            'madrasah_npsn' => 'nullable|string|max:20',
            'madrasah_jenjang' => 'required|in:RA,MI,MTs,MA',
            'madrasah_status' => 'required|in:negeri,swasta',
            'madrasah_tahun_berdiri' => 'nullable|string|max:4',
            'madrasah_tagline' => 'nullable|string|max:180',

            // Alamat & Lokasi
            'madrasah_jalan' => 'nullable|string|max:255',
            'madrasah_desa' => 'nullable|string|max:100',
            'madrasah_kecamatan' => 'nullable|string|max:100',
            'madrasah_kabupaten' => 'nullable|string|max:100',
            'madrasah_provinsi' => 'nullable|string|max:100',
            'madrasah_kode_pos' => 'nullable|string|max:10',
            'madrasah_latitude' => 'nullable|string|max:20',
            'madrasah_longitude' => 'nullable|string|max:20',

            // Kontak
            'madrasah_phone' => 'nullable|string|max:30',
            'madrasah_email' => 'nullable|email|max:100',
            'madrasah_website' => 'nullable|url|max:200',
            'madrasah_whatsapp' => 'nullable|string|max:20',
            'madrasah_jam_layanan' => 'nullable|string|max:100',
            'madrasah_facebook' => 'nullable|url|max:200',
            'madrasah_instagram' => 'nullable|url|max:200',
            'madrasah_youtube' => 'nullable|url|max:200',
            'madrasah_tiktok' => 'nullable|url|max:200',

            // Legalitas
            'madrasah_sk_pendirian' => 'nullable|string|max:100',
            'madrasah_tgl_sk_pendirian' => 'nullable|date',
            'madrasah_sk_operasional' => 'nullable|string|max:100',
            'madrasah_nama_yayasan' => 'nullable|string|max:200',
            'madrasah_nomor_akta' => 'nullable|string|max:100',
            'madrasah_tanggal_akta' => 'nullable|date',
            'madrasah_nomor_sk_kemenkumham' => 'nullable|string|max:100',
            'madrasah_tanggal_sk_kemenkumham' => 'nullable|date',
            'madrasah_nomor_nsm' => 'nullable|string|max:100',
            'madrasah_tanggal_nsm' => 'nullable|date',
            'madrasah_nomor_ijop' => 'nullable|string|max:100',
            'madrasah_tanggal_ijop' => 'nullable|date',
            'madrasah_masa_berlaku_ijop' => 'nullable|string|max:200',
            'madrasah_nomor_akreditasi' => 'nullable|string|max:100',
            'madrasah_tanggal_akreditasi' => 'nullable|date',
            'madrasah_berlaku_akreditasi' => 'nullable|date',

            // Akreditasi & Naungan
            'madrasah_akreditasi' => 'required|in:terakreditasi,belum',
            'madrasah_nilai_akreditasi' => 'nullable|in:A,B,C',
            'madrasah_naungan' => 'nullable|string|max:200',

            // Logo
            'madrasah_logo' => 'nullable|image|max:2048',

            // Dokumen legalitas (PDF)
            'madrasah_file_akreditasi' => 'nullable|file|mimes:pdf|max:10240',
            'madrasah_file_sk_pendirian' => 'nullable|file|mimes:pdf|max:10240',
            'madrasah_file_nsm' => 'nullable|file|mimes:pdf|max:10240',
            'madrasah_file_ijop' => 'nullable|file|mimes:pdf|max:10240',
            'madrasah_file_akta_kemenkumham' => 'nullable|file|mimes:pdf|max:10240',

            // Foto hero beranda
            'beranda_hero_kamad' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'beranda_hero_group' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            // Video beranda
            'beranda_video_mode' => ['nullable', Rule::in([HomeVideoService::MODE_MANUAL, HomeVideoService::MODE_LATEST])],
            'beranda_video_url' => ['nullable', 'string', 'max:255', function (string $attribute, mixed $value, \Closure $fail): void {
                if ($value !== null && $value !== '' && ! YoutubeUrl::videoId((string) $value)) {
                    $fail('URL video harus tautan YouTube yang valid.');
                }
            }],
            'beranda_video_title' => ['nullable', 'string', 'max:150'],
            'beranda_video_caption' => ['nullable', 'string', 'max:500'],
        ]);

        // Handle logo upload
        if ($request->hasFile('madrasah_logo')) {
            // Delete old logo
            $oldLogo = Setting::get('madrasah_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            if ($oldLogo && str_starts_with($oldLogo, 'settings/') && Storage::disk('public')->exists('settings/'.$oldLogo)) {
                Storage::disk('public')->delete('settings/'.$oldLogo);
            }

            $file = $request->file('madrasah_logo');
            $filename = 'logo.'.$file->getClientOriginalExtension();
            $validated['madrasah_logo'] = $file->storeAs('settings', $filename, 'public');
        }

        // Foto hero beranda — simpan ulang dan hapus berkas lama.
        foreach (['beranda_hero_kamad' => 'kepala-madrasah', 'beranda_hero_group' => 'guru-bersama'] as $key => $filename) {
            if (! $request->hasFile($key)) {
                unset($validated[$key]);

                continue;
            }

            $old = Setting::get($key);

            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }

            $extension = strtolower($request->file($key)->getClientOriginalExtension() ?: 'jpg');
            $validated[$key] = $request->file($key)->storeAs('settings/beranda', $filename.'.'.$extension, 'public');
        }

        // Dokumen legalitas — disk privat, hanya dapat diunduh setelah login.
        $documents = [
            'madrasah_file_akreditasi' => 'sertifikat-akreditasi.pdf',
            'madrasah_file_sk_pendirian' => 'sk-pendirian.pdf',
            'madrasah_file_nsm' => 'piagam-nsm.pdf',
            'madrasah_file_ijop' => 'izin-operasional.pdf',
            'madrasah_file_akta_kemenkumham' => 'akta-notaris-sk-kemenkumham.pdf',
        ];

        foreach ($documents as $key => $filename) {
            if (! $request->hasFile($key)) {
                unset($validated[$key]);

                continue;
            }

            $old = Setting::get($key);

            if ($old && Storage::disk('local')->exists($old)) {
                Storage::disk('local')->delete($old);
            }

            if ($old && Storage::disk('public')->exists('settings/legalitas/'.basename($old))) {
                Storage::disk('public')->delete('settings/legalitas/'.basename($old));
            }

            $validated[$key] = $request->file($key)->storeAs('legalitas', $filename, 'local');
        }

        // Remove the file object from validated data (it's not a string)
        unset($validated['madrasah_logo_file']);

        // Save all settings (exclude logo if not uploaded)
        foreach ($validated as $key => $value) {
            if ($key !== 'madrasah_logo' || $request->hasFile('madrasah_logo')) {
                Setting::set($key, $value);
            }
        }

        // If logo was uploaded, save it separately
        if ($request->hasFile('madrasah_logo')) {
            Setting::set('madrasah_logo', $validated['madrasah_logo']);
        }

        return back()->with('status', 'Pengaturan sistem berhasil disimpan.');
    }
}
