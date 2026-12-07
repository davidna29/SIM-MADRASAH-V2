<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Headmaster;
use App\Models\PublicPage;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HalamanController extends Controller
{
    private const PAGE_TITLES = [
        'profil' => 'Profil Madrasah',
        'sambutan' => 'Sambutan Kepala Madrasah',
        'sejarah' => 'Sejarah Madrasah',
        'visi-misi' => 'Visi dan Misi',
        'kebijakan-privasi' => 'Kebijakan Privasi',
    ];

    public function profil(): View
    {
        return $this->render('profil');
    }

    public function sambutan(): View
    {
        return $this->render('sambutan');
    }

    public function sejarah(): View
    {
        return $this->render('sejarah');
    }

    public function visiMisi(): View
    {
        return $this->render('visi-misi');
    }

    public function privasi(): View
    {
        return $this->render('kebijakan-privasi');
    }

    public function kontak(): View
    {
        return view('pages.publik.kontak', [
            'page' => PublicPage::published()->where('slug', 'kontak')->first(),
        ]);
    }

    public function show(PublicPage $publicPage): View
    {
        abort_unless($publicPage->status === PublicPage::PUBLISHED, 404);

        return view('pages.publik.halaman', [
            'page' => $publicPage,
            'pageTitle' => $publicPage->title,
            'pageDescription' => $publicPage->meta_description ?: $publicPage->summary,
            'slug' => $publicPage->slug,
        ]);
    }

    private function render(string $slug): View
    {
        $page = PublicPage::published()->where('slug', $slug)->first();

        return view('pages.publik.halaman', [
            'page' => $page,
            'pageTitle' => $page?->title ?? self::PAGE_TITLES[$slug],
            'pageDescription' => $page?->meta_description ?: $page?->summary,
            'slug' => $slug,
            'legalDocuments' => $slug === 'profil' ? $this->legalDocuments() : [],
            'legalMetadata' => $slug === 'profil' ? $this->legalMetadata() : [],
            'legalEmail' => Setting::get('madrasah_email'),
            'headmasters' => $slug === 'sejarah'
                ? Headmaster::published()->orderBy('period_start')->orderBy('sort_order')->get()
                : collect(),
        ]);
    }

    /**
     * @return list<array{slug: string, label: string, description: string, meta: string, available: bool, url: string}>
     */
    private function legalDocuments(): array
    {
        $documents = [
            [
                'slug' => 'akreditasi',
                'key' => 'madrasah_file_akreditasi',
                'label' => 'Sertifikat Akreditasi',
                'description' => 'Sertifikat akreditasi BAN-PDM yang berlaku.',
                'meta' => collect([
                    Setting::get('madrasah_nomor_akreditasi') ? 'No. '.Setting::get('madrasah_nomor_akreditasi') : null,
                    Setting::get('madrasah_tanggal_akreditasi') ? 'ditetapkan '.$this->date(Setting::get('madrasah_tanggal_akreditasi')) : null,
                    Setting::get('madrasah_berlaku_akreditasi') ? 'berlaku s.d. '.$this->date(Setting::get('madrasah_berlaku_akreditasi')) : null,
                ])->filter()->implode(' · '),
            ],
            [
                'slug' => 'nsm',
                'key' => 'madrasah_file_nsm',
                'label' => 'Piagam NSM',
                'description' => 'Piagam pendirian madrasah swasta dan Nomor Statistik Madrasah.',
                'meta' => collect([
                    Setting::get('madrasah_nomor_nsm') ? 'No. '.Setting::get('madrasah_nomor_nsm') : null,
                    Setting::get('madrasah_tanggal_nsm') ? $this->date(Setting::get('madrasah_tanggal_nsm')) : null,
                    Setting::get('madrasah_nsm') ? 'NSM '.Setting::get('madrasah_nsm') : null,
                ])->filter()->implode(' · '),
            ],
            [
                'slug' => 'ijop',
                'key' => 'madrasah_file_ijop',
                'label' => 'Surat Izin Operasional (IJOP)',
                'description' => 'Izin pendirian/operasional madrasah dari Kementerian Agama.',
                'meta' => collect([
                    Setting::get('madrasah_nomor_ijop') ? 'No. '.Setting::get('madrasah_nomor_ijop') : null,
                    Setting::get('madrasah_tanggal_ijop') ? $this->date(Setting::get('madrasah_tanggal_ijop')) : null,
                    Setting::get('madrasah_masa_berlaku_ijop'),
                ])->filter()->implode(' · '),
            ],
            [
                'slug' => 'sk-pendirian',
                'key' => 'madrasah_file_sk_pendirian',
                'label' => 'SK Pendirian',
                'description' => 'Piagam/surat keputusan pendirian madrasah.',
                'meta' => collect([
                    Setting::get('madrasah_sk_pendirian') ? 'No. '.Setting::get('madrasah_sk_pendirian') : null,
                    Setting::get('madrasah_tgl_sk_pendirian') ? $this->date(Setting::get('madrasah_tgl_sk_pendirian')) : null,
                ])->filter()->implode(' · '),
            ],
            [
                'slug' => 'akta-kemenkumham',
                'key' => 'madrasah_file_akta_kemenkumham',
                'label' => 'Akta Notaris & SK Kemenkumham Yayasan',
                'description' => 'Akta pendirian yayasan penyelenggara dan pengesahan badan hukum.',
                'meta' => collect([
                    Setting::get('madrasah_nomor_akta') ? 'Akta No. '.Setting::get('madrasah_nomor_akta') : null,
                    Setting::get('madrasah_tanggal_akta') ? $this->date(Setting::get('madrasah_tanggal_akta')) : null,
                    Setting::get('madrasah_nomor_sk_kemenkumham') ? 'SK '.Setting::get('madrasah_nomor_sk_kemenkumham') : null,
                ])->filter()->implode(' · '),
            ],
        ];

        return collect($documents)
            ->map(function (array $document): array {
                $path = Setting::get($document['key']);

                return [
                    'slug' => $document['slug'],
                    'label' => $document['label'],
                    'description' => $document['description'],
                    'meta' => $document['meta'],
                    'available' => $path && Storage::disk('local')->exists($path),
                    'url' => route('legalitas.unduh', $document['slug']),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private function legalMetadata(): array
    {
        return collect([
            ['label' => 'Nama madrasah', 'value' => Setting::get('madrasah_name')],
            ['label' => 'NPSN', 'value' => Setting::get('madrasah_npsn')],
            ['label' => 'NSM', 'value' => Setting::get('madrasah_nsm')],
            ['label' => 'Jenjang / status', 'value' => trim(Setting::get('madrasah_jenjang').' · '.Setting::get('madrasah_status'))],
            ['label' => 'Yayasan penyelenggara', 'value' => Setting::get('madrasah_nama_yayasan') ?: Setting::get('madrasah_naungan')],
            ['label' => 'Alamat', 'value' => collect([
                Setting::get('madrasah_jalan'),
                Setting::get('madrasah_desa'),
                Setting::get('madrasah_kecamatan'),
                Setting::get('madrasah_kabupaten'),
                Setting::get('madrasah_provinsi'),
            ])->filter()->implode(', ')],
            ['label' => 'Akta notaris', 'value' => collect([
                Setting::get('madrasah_nomor_akta') ? 'No. '.Setting::get('madrasah_nomor_akta') : null,
                Setting::get('madrasah_tanggal_akta') ? $this->date(Setting::get('madrasah_tanggal_akta')) : null,
            ])->filter()->implode(' · ')],
            ['label' => 'SK Kemenkumham', 'value' => collect([
                Setting::get('madrasah_nomor_sk_kemenkumham'),
                Setting::get('madrasah_tanggal_sk_kemenkumham') ? $this->date(Setting::get('madrasah_tanggal_sk_kemenkumham')) : null,
            ])->filter()->implode(' · ')],
            ['label' => 'Piagam NSM', 'value' => collect([
                Setting::get('madrasah_nomor_nsm') ? 'No. '.Setting::get('madrasah_nomor_nsm') : null,
                Setting::get('madrasah_tanggal_nsm') ? $this->date(Setting::get('madrasah_tanggal_nsm')) : null,
            ])->filter()->implode(' · ')],
            ['label' => 'Izin operasional', 'value' => collect([
                Setting::get('madrasah_nomor_ijop') ? 'No. '.Setting::get('madrasah_nomor_ijop') : null,
                Setting::get('madrasah_tanggal_ijop') ? $this->date(Setting::get('madrasah_tanggal_ijop')) : null,
                Setting::get('madrasah_masa_berlaku_ijop'),
            ])->filter()->implode(' · ')],
            ['label' => 'Akreditasi', 'value' => collect([
                Setting::get('madrasah_nilai_akreditasi'),
                Setting::get('madrasah_nomor_akreditasi') ? 'No. '.Setting::get('madrasah_nomor_akreditasi') : null,
                Setting::get('madrasah_berlaku_akreditasi') ? 's.d. '.$this->date(Setting::get('madrasah_berlaku_akreditasi')) : null,
            ])->filter()->implode(' · ')],
            ['label' => 'Kontak verifikasi', 'value' => Setting::get('madrasah_email')],
        ])
            ->filter(fn (array $row) => filled($row['value']))
            ->values()
            ->all();
    }

    private function date(?string $value): string
    {
        if (! $value) {
            return '';
        }

        try {
            return Carbon::parse($value)->locale('id')->translatedFormat('d F Y');
        } catch (\Throwable) {
            return $value;
        }
    }
}
