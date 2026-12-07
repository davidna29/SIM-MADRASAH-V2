<?php

namespace App\Console\Commands;

use App\Models\SchoolAchievement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MisnuImportSchoolAchievements extends Command
{
    protected $signature = 'misnu:import-prestasi-arsip
        {--file= : CSV hasil ekstraksi tabel prestasi PROFIL}
        {--dry-run : Validasi dan hitung tanpa menulis database}
        {--report= : Path laporan CSV anomali}';

    protected $description = 'Mengimpor arsip prestasi MIS NU 1980–2024 dari CSV profil ke school_achievements.';

    private const DEFAULT_FILE = 'storage/app/reports/prestasi-misnu.csv';

    /** @var array<string, string> */
    private const ACTIVITY_FIXES = [
        'putr i' => 'putri',
        'puti' => 'putri',
        'purta' => 'putra',
        'purti' => 'putri',
        'pelajara' => 'pelajaran',
        'ollimpiade' => 'olimpiade',
        'vidio' => 'video',
        'loma adzab' => 'lomba adzan',
        'penggalan' => 'penggalang',
        'hut kamenag' => 'hut kemenag',
        'mobile legend' => 'mobile legends',
    ];

    private int $created = 0;

    private int $updated = 0;

    private int $skipped = 0;

    /** @var list<array{baris: int, masalah: string, data: string}> */
    private array $issues = [];

    /** @var array<string, int> */
    private array $seen = [];

    public function handle(): int
    {
        $file = (string) ($this->option('file') ?: base_path(self::DEFAULT_FILE));

        if (! is_file($file)) {
            $this->error("CSV tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        $handle = fopen($file, 'rb');
        $header = fgetcsv($handle);
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) ($header[0] ?? ''));
        $header = array_map(fn ($value) => strtolower(trim((string) $value)), $header);

        $rows = [];

        while (($line = fgetcsv($handle)) !== false) {
            if (count($line) === 1 && trim((string) $line[0]) === '') {
                continue;
            }

            $rows[] = [
                'line' => count($rows) + 2,
                'data' => array_combine($header, array_pad($line, count($header), null)) ?: [],
            ];
        }

        fclose($handle);

        $dryRun = (bool) $this->option('dry-run');

        $callback = function () use ($rows, $dryRun) {
            foreach ($rows as $index => $row) {
                $prepared = $this->prepare($row['data'], $row['line'], $index + 1);

                if ($prepared === null) {
                    $this->skipped++;

                    continue;
                }

                $key = implode('|', [
                    $prepared['year'],
                    mb_strtolower($prepared['activity']),
                    mb_strtolower((string) $prepared['participant_name']),
                    mb_strtolower((string) $prepared['rank']),
                    $prepared['level'],
                ]);

                if (isset($this->seen[$key])) {
                    $this->issues[] = ['baris' => $row['line'], 'masalah' => 'Duplikat, digabung dengan baris '.$this->seen[$key], 'data' => $prepared['activity']];
                    $this->skipped++;

                    continue;
                }

                $this->seen[$key] = $row['line'];

                if ($dryRun) {
                    $this->created++;

                    continue;
                }

                $achievement = SchoolAchievement::firstOrNew([
                    'year' => $prepared['year'],
                    'activity' => $prepared['activity'],
                    'participant_name' => $prepared['participant_name'],
                    'rank' => $prepared['rank'],
                    'level' => $prepared['level'],
                ]);

                if ($achievement->exists) {
                    $this->updated++;
                } else {
                    $this->created++;
                }

                $achievement->fill($prepared)->save();
            }
        };

        if ($dryRun) {
            $callback();
        } else {
            DB::transaction($callback);
        }

        $this->table(['Metrik', 'Nilai'], [
            ['Baris CSV', count($rows)],
            ['Dibuat', $this->created],
            ['Diperbarui', $this->updated],
            ['Dilewati', $this->skipped],
            ['Anomali', count($this->issues)],
        ]);

        if ($this->issues !== []) {
            $report = (string) ($this->option('report') ?: storage_path('app/reports/prestasi-arsip-anomali.csv'));
            $dir = dirname($report);
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $fh = fopen($report, 'wb');
            fwrite($fh, "\xEF\xBB\xBF");
            fputcsv($fh, ['baris', 'masalah', 'data']);
            foreach ($this->issues as $issue) {
                fputcsv($fh, [$issue['baris'], $issue['masalah'], $issue['data']]);
            }
            fclose($fh);
            $this->info('Laporan: '.$report);
        }

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function prepare(array $row, int $line, int $sortOrder): ?array
    {
        $year = $this->year($row['tahun'] ?? null);
        $activity = $this->cleanActivity($row['kegiatan'] ?? null);

        if (! $year || $activity === '') {
            $this->issues[] = ['baris' => $line, 'masalah' => 'Tahun/kegiatan tidak valid', 'data' => $activity];

            return null;
        }

        [$name, $className] = $this->participant($row['nama_siswa'] ?? null);
        $type = $this->participantType($name, $activity);
        $levelRaw = $this->text($row['tingkat'] ?? null);
        $rank = $this->rank($row['peringkat'] ?? null);
        $category = $this->category($activity, $type);
        $level = $this->level($levelRaw);

        return [
            'year' => $year,
            'activity' => mb_substr($activity, 0, 180),
            'participant_name' => $name ? mb_substr($name, 0, 180) : null,
            'participant_type' => $type,
            'class_name' => $className ? mb_substr($className, 0, 50) : null,
            'category' => $category,
            'level' => $level,
            'level_raw' => $levelRaw ? mb_substr($levelRaw, 0, 60) : null,
            'rank' => $rank ? mb_substr($rank, 0, 60) : null,
            'rank_group' => $this->rankGroup($rank),
            'organizer' => $this->organizer($row['penyelenggara'] ?? null),
            'is_featured' => $this->featured($year, $level, $rank),
            'is_published' => true,
            'sort_order' => $sortOrder,
        ];
    }

    private function year(mixed $value): ?int
    {
        if (preg_match('/(19|20)\d{2}/', (string) $value, $matches) !== 1) {
            return null;
        }

        $year = (int) $matches[0];

        return $year >= 1900 && $year <= (int) date('Y') + 1 ? $year : null;
    }

    private function cleanActivity(mixed $value): string
    {
        $text = $this->text($value);

        $replacements = [
            'putr i' => 'Putri',
            'puti' => 'Putri',
            'purta' => 'Putra',
            'purti' => 'Putri',
            'pelajara' => 'Pelajaran',
            'ollimpiade' => 'Olimpiade',
            'vidio' => 'Video',
            'loma adzab' => 'Lomba Adzan',
            'penggalan' => 'Penggalang',
            'hut kamenag' => 'HUT Kemenag',
            'mobile legend bang bang' => 'Mobile Legends Bang Bang',
        ];

        foreach ($replacements as $search => $replace) {
            $text = preg_replace('/\b'.preg_quote($search, '/').'\b/i', $replace, $text) ?? $text;
        }

        $text = preg_replace('/\bPutr\s*i\b/i', 'Putri', $text) ?? $text;
        $text = preg_replace('/\bKamenag\b/i', 'Kemenag', $text) ?? $text;

        return $this->titleish($text);
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function participant(mixed $value): array
    {
        $raw = $this->text($value);
        $class = null;

        if (preg_match('/\(Kelas\s*([^)]+)\)/i', $raw, $matches) === 1) {
            $class = trim($matches[1]);
            $raw = trim(str_replace($matches[0], '', $raw));
        }

        $raw = $this->fixGluedNames($raw);
        $raw = $this->personNameCase($raw);

        if ($raw === '' || in_array(mb_strtolower($raw), ['group', 'kelompok', 'tim', 'tim misnu', 'misnu', 'barung', 'barung misnu', 'kelompok mis nu'], true)) {
            return [null, $class];
        }

        if (preg_match('/^group\s+(.+)$/i', $raw, $matches) === 1) {
            return ['Tim '.trim($matches[1]), $class];
        }

        return [$raw, $class];
    }

    private function fixGluedNames(string $name): string
    {
        $map = [
            'Erna,S.AgSiti Istikharoh,S.Pd' => 'Erna, S.Ag.; Siti Istikharoh, S.Pd.',
            'M. Dede Maulana,S.PAkmad Hulaifi' => 'M. Dede Maulana, S.Pd.; Akhmad Hulaifi',
            'Ahmad Baihaki,S.PdI' => 'Ahmad Baihaki, S.Pd.I.',
            'M.Syairfurrahman,S.Pd' => 'M. Syairfurrahman, S.Pd.',
            'Nida Rahmawati, S.Pd, Mely Astuti, S.Pd, Rasidah, S.Pd' => 'Nida Rahmawati, S.Pd.; Mely Astuti, S.Pd.; Rasidah, S.Pd.',
            'Hulaifi, Dede, Alwafa, Felia, Fitri, dan Nurlatifah' => 'Hulaifi; Dede; Alwafa; Felia; Fitri; Nurlatifah',
        ];

        return $map[$name] ?? $name;
    }

    private function participantType(?string $name, string $activity): string
    {
        $lower = mb_strtolower(trim((string) $name.' '.$activity));

        if ($name === null) {
            return 'kelompok';
        }

        if (str_contains($lower, 'humas')) {
            return 'lembaga';
        }

        if (preg_match('/\b(S\.?Pd|S\.?Ag|M\.?Pd|A\.?Ma|S\.?Pd\.?I)\b/i', $lower) === 1
            || str_contains($lower, 'guru misnu')
            || str_contains($lower, 'baihaki')
            || str_contains($lower, 'istikharoh')
            || str_contains($lower, 'hulaifi')
            || str_contains($lower, 'rasidah')
            || str_contains($lower, 'nida rahmawati')
            || str_contains($lower, 'mely astuti')) {
            return 'guru';
        }

        if (str_starts_with($lower, 'tim ')) {
            return 'kelompok';
        }

        return 'siswa';
    }

    private function category(string $activity, string $type): string
    {
        if ($type === 'guru') {
            return 'guru';
        }

        if ($type === 'lembaga') {
            return 'lembaga';
        }

        $text = mb_strtolower($activity);

        $map = [
            'kepramukaan' => ['pramuka', 'penggalang', 'kblp', 'lkbb', 'kemah', 'perjusami', 'barung'],
            'akademik' => ['olimpiade', 'olimpiade', 'kton', 'ksm', 'cerdas cermat', 'ipa', 'ips', 'matematika', 'sains', 'gibs', 'ksn'],
            'seni' => ['nasyid', 'habsy', 'rebana', 'tari', 'paduan suara', 'busana', 'fashion', 'mewarna', 'menggambar', 'kaligrafi'],
            'olahraga' => ['badminton', 'senam', 'sepak bola', 'atletik', 'poco', 'skj', 'mobile legends'],
            'keagamaan' => ['tahfidz', 'tartil', 'tilawah', 'mtq', 'mtqh', 'adzan', 'da’i', "da'i", 'pildacil', 'pawai ta’aruf', 'pawai ta\'aruf', 'kadarkum'],
        ];

        foreach ($map as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $category;
                }
            }
        }

        return 'lainnya';
    }

    private function level(?string $raw): string
    {
        $text = mb_strtolower(trim((string) $raw));

        return match (true) {
            str_contains($text, 'yayasan') || str_contains($text, 'lingkungan') => 'sekolah',
            str_contains($text, 'internasional') => 'internasional',
            str_contains($text, 'nasional') => 'nasional',
            str_contains($text, 'provinsi') || str_contains($text, 'kalteng') || str_contains($text, 'kalimantan') => 'provinsi',
            str_contains($text, 'kota') || str_contains($text, 'p.raya') || str_contains($text, 'p. raya') || str_contains($text, 'palangka raya') => 'kota',
            str_contains($text, 'kecamatan') => 'kecamatan',
            str_contains($text, 'sd/mi') || str_contains($text, 'tpa/mi') || str_contains($text, 'tk-sd')
                || trim($text) === 'mi' => 'sekolah',
            default => 'lainnya',
        };
    }

    private function rank(mixed $value): ?string
    {
        $text = $this->text($value);

        if ($text === '' || $text === '-') {
            return null;
        }

        $text = preg_replace('/\s+/', ' ', $text) ?? $text;
        $text = str_ireplace(['Juara H-1', 'Harapan IIII'], ['Harapan I', 'Harapan III'], $text);
        $text = preg_replace('/\bJuara\s*Harapan\s*([1-5])\b/i', 'Harapan $1', $text) ?? $text;
        $text = preg_replace('/\bJuara\s*Harapan\b/i', 'Harapan', $text) ?? $text;
        $text = preg_replace('/\bPeraih Emas\b/i', 'Medali Emas', $text) ?? $text;
        $text = preg_replace('/\bJuara\s*([1-5])\b/i', 'Juara $1', $text) ?? $text;

        $roman = ['1' => 'I', '2' => 'II', '3' => 'III', '4' => 'IV', '5' => 'V'];
        $text = preg_replace_callback('/\bJuara\s+([1-5])\b/i', fn ($matches) => 'Juara '.$roman[$matches[1]], $text) ?? $text;
        $text = preg_replace_callback('/\bHarapan\s+([1-5])\b/i', fn ($matches) => 'Harapan '.$roman[$matches[1]], $text) ?? $text;

        return $this->titleish($text);
    }

    private function rankGroup(?string $rank): ?string
    {
        if (! $rank) {
            return null;
        }

        $text = mb_strtolower($rank);

        if (str_contains($text, 'medali') || str_contains($text, 'emas') || str_contains($text, 'perak') || str_contains($text, 'perunggu')) {
            return 'medali';
        }

        if (str_contains($text, 'harapan')) {
            return 'harapan';
        }

        if (str_contains($text, 'juara i') || str_contains($text, 'juara 1')) {
            return 'juara_1';
        }

        if (str_contains($text, 'juara ii') || str_contains($text, 'juara 2')) {
            return 'juara_2';
        }

        if (str_contains($text, 'juara iii') || str_contains($text, 'juara 3')) {
            return 'juara_3';
        }

        return 'lainnya';
    }

    private function featured(int $year, string $level, ?string $rank): bool
    {
        if ($year < 2023) {
            return false;
        }

        if ($level === 'nasional' && $rank) {
            return true;
        }

        return in_array($this->rankGroup($rank), ['medali', 'juara_1'], true) && in_array($level, ['nasional', 'provinsi'], true);
    }

    private function organizer(mixed $value): ?string
    {
        $text = $this->text($value);

        if ($text === '' || $text === '-') {
            return null;
        }

        $text = str_ireplace(['Kamenag', 'Vidio', 'Ollimpiade'], ['Kemenag', 'Video', 'Olimpiade'], $text);

        return $this->titleish(mb_substr($text, 0, 180));
    }

    private function text(mixed $value): string
    {
        if (! is_scalar($value)) {
            return '';
        }

        return trim(preg_replace('/\s+/', ' ', (string) $value) ?? (string) $value);
    }

    private function personNameCase(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            return '';
        }

        $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
        $name = str_ireplace(['Misnu', 'Kamenag', 'Vidio'], ['MISNU', 'Kemenag', 'Video'], $name);
        $name = preg_replace('/\bS\.\s*Ag\.?/i', 'S.Ag.', $name) ?? $name;
        $name = preg_replace('/\bS\.\s*Pd\.\s*I\.?/i', 'S.Pd.I.', $name) ?? $name;
        $name = preg_replace('/\bS\.\s*Pd\.?/i', 'S.Pd.', $name) ?? $name;
        $name = preg_replace('/\bM\.\s*Pd\.?/i', 'M.Pd.', $name) ?? $name;
        $name = preg_replace('/\bA\.\s*Ma\.?/i', 'A.Ma.', $name) ?? $name;

        return $name;
    }

    private function titleish(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        // Pertahankan akronim dan gelar; hanya rapikan awal kalimat.
        return mb_strtoupper(mb_substr($value, 0, 1)).mb_substr($value, 1);
    }
}
