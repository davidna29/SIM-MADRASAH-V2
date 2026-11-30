<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LegalitasDownloadController extends Controller
{
    /**
     * Dokumen legalitas disimpan pada disk privat; hanya pengguna yang sudah
     * login yang dapat mengunduh.
     *
     * @var array<string, array{key: string, filename: string}>
     */
    public const DOCUMENTS = [
        'akreditasi' => ['key' => 'madrasah_file_akreditasi', 'filename' => 'Sertifikat-Akreditasi-MISNU-2024-2029.pdf'],
        'nsm' => ['key' => 'madrasah_file_nsm', 'filename' => 'Piagam-NSM-MISNU.pdf'],
        'ijop' => ['key' => 'madrasah_file_ijop', 'filename' => 'Izin-Operasional-MISNU.pdf'],
        'sk-pendirian' => ['key' => 'madrasah_file_sk_pendirian', 'filename' => 'SK-Pendirian-MISNU.pdf'],
        'akta-kemenkumham' => ['key' => 'madrasah_file_akta_kemenkumham', 'filename' => 'Akta-Notaris-dan-SK-Kemenkumham-Yayasan.pdf'],
    ];

    public function __invoke(string $document): StreamedResponse
    {
        abort_unless(isset(self::DOCUMENTS[$document]), 404);

        $path = Setting::get(self::DOCUMENTS[$document]['key']);

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, self::DOCUMENTS[$document]['filename'], [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
