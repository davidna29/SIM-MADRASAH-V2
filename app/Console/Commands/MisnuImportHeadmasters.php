<?php

namespace App\Console\Commands;

use App\Models\Headmaster;
use App\Support\Images\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use SimpleXMLElement;
use ZipArchive;

class MisnuImportHeadmasters extends Command
{
    protected $signature = 'misnu:import-kepala-madrasah
        {--file= : Path PROFIL .docx}
        {--dry-run : Baca tabel dan foto tanpa menulis database/berkas}';

    protected $description = 'Mengimpor 14 kepala madrasah beserta foto dari tabel PROFIL MIS NU.';

    private const DEFAULT_FILE = '/Users/admin/Downloads/TENTANG MIS Nahdlatul Ulama Palangka Raya/PROFIL MIS NU TAHUN 2026-2027.docx';

    /** @var array<string, string> */
    private const NAME_FIXES = [
        'Muahmmad Taslim' => 'Muhammad Taslim',
        'E r n a' => 'Erna',
        'Drs. H. Anwar Isa,Lc' => 'Drs. H. Anwar Isa, Lc.',
        'Kartiah,S.PdI' => 'Kartiah, S.Pd.I.',
        'Abdullah. T, S.Ag' => 'Abdullah T., S.Ag.',
        'Hj. Asyiah, S.Ag' => 'Hj. Asyiah, S.Ag.',
    ];

    public function handle(): int
    {
        $file = (string) ($this->option('file') ?: self::DEFAULT_FILE);

        if (! is_file($file)) {
            $this->error("Docx tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        if (! class_exists(ZipArchive::class)) {
            $this->error('Ekstensi PHP zip tidak tersedia.');

            return self::FAILURE;
        }

        $zip = new ZipArchive;

        if ($zip->open($file) !== true) {
            $this->error('Gagal membuka docx.');

            return self::FAILURE;
        }

        $documentXml = $zip->getFromName('word/document.xml');
        $relsXml = $zip->getFromName('word/_rels/document.xml.rels');

        if ($documentXml === false || $relsXml === false) {
            $zip->close();
            $this->error('Struktur docx tidak dikenali.');

            return self::FAILURE;
        }

        $document = simplexml_load_string($documentXml);

        if (! $document instanceof SimpleXMLElement) {
            $zip->close();
            $this->error('XML document tidak valid.');

            return self::FAILURE;
        }

        $rels = simplexml_load_string($relsXml);
        $relMap = [];

        if ($rels instanceof SimpleXMLElement) {
            foreach ($rels->Relationship as $relationship) {
                $relMap[(string) $relationship['Id']] = (string) $relationship['Target'];
            }
        }

        $document->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $document->registerXPathNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $document->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $table = null;

        foreach ($document->xpath('//w:tbl') ?: [] as $candidate) {
            $text = $this->nodeText($candidate);

            if (str_contains($text, 'SUTRA ALI') || (str_contains($text, 'Periode') && str_contains($text, 'Poto'))) {
                $table = $candidate;

                break;
            }
        }

        if ($table === null) {
            $zip->close();
            $this->error('Tabel "Periode Tugas" tidak ditemukan.');

            return self::FAILURE;
        }

        $rows = [];
        $index = 0;

        foreach ($table->xpath('./w:tr') ?: [] as $row) {
            $cells = $row->xpath('./w:tc') ?: [];

            if (count($cells) < 3) {
                continue;
            }

            $offset = ctype_digit(trim($this->nodeText($cells[0]))) ? 1 : 0;
            $name = $this->cleanName($this->nodeText($cells[$offset] ?? $cells[0]));
            $periodText = $this->nodeText($cells[$offset + 1] ?? $cells[1]);

            if ($name === '' || $name === 'Nama' || ! preg_match('/(\d{4})\s*[–\-—]\s*(Sekarang|S\.?d\.?|(\d{4}))/iu', $periodText, $matches)) {
                continue;
            }

            $index++;
            $start = (int) $matches[1];
            $end = isset($matches[3]) && $matches[3] !== '' ? (int) $matches[3] : null;
            $relationId = $this->imageRelationId($row);
            $image = $relationId ? ($relMap[$relationId] ?? null) : null;

            $rows[] = [
                'name' => $name,
                'period_start' => $start,
                'period_end' => $end,
                'period_label' => $start.'–'.($end ?: 'sekarang'),
                'appointed_by' => $this->appointedBy($start),
                'is_current' => $end === null,
                'sort_order' => $index,
                'image' => $image,
            ];
        }

        $zip->close();

        if ($rows === []) {
            $this->error('Tidak ada baris kepala madrasah yang terbaca.');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $created = 0;
        $updated = 0;

        $zip = new ZipArchive;
        $zip->open($file);

        foreach ($rows as $row) {
            $photoPath = null;

            if ($row['image']) {
                $photoPath = 'kepala-madrasah/'.$row['period_start'].'-'.Str::slug($row['name']).'.jpg';

                if (! $dryRun && ! is_file(storage_path('app/public/'.$photoPath))) {
                    $this->storeImage($zip, $row['image'], storage_path('app/public/'.$photoPath));
                }
            }

            if ($dryRun) {
                $this->line(sprintf('%s | %s | %s | %s', $row['period_label'], $row['name'], $row['appointed_by'], $row['image'] ? 'foto' : 'tanpa foto'));

                continue;
            }

            $headmaster = Headmaster::firstOrNew([
                'name' => $row['name'],
                'period_start' => $row['period_start'],
            ]);

            $headmaster->exists ? $updated++ : $created++;
            $headmaster->fill([
                'period_end' => $row['period_end'],
                'period_label' => $row['period_label'],
                'appointed_by' => $row['appointed_by'],
                'is_current' => $row['is_current'],
                'is_published' => true,
                'sort_order' => $row['sort_order'],
                'photo_path' => $photoPath ?: $headmaster->photo_path,
            ])->save();
        }

        $zip->close();

        $this->table(['Metrik', 'Nilai'], [
            ['Baris kepala madrasah', count($rows)],
            ['Dibuat', $created],
            ['Diperbarui', $updated],
        ]);

        return self::SUCCESS;
    }

    private function nodeText(SimpleXMLElement $node): string
    {
        $node->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $parts = [];

        foreach ($node->xpath('.//w:t') ?: [] as $text) {
            $parts[] = (string) $text;
        }

        return trim(preg_replace('/\s+/', ' ', implode('', $parts)) ?? implode('', $parts));
    }

    private function imageRelationId(SimpleXMLElement $node): ?string
    {
        $node->registerXPathNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');

        foreach ($node->xpath('.//a:blip') ?: [] as $blip) {
            $attributes = $blip->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');

            if ($attributes && isset($attributes['embed'])) {
                return (string) $attributes['embed'];
            }
        }

        return null;
    }

    private function cleanName(string $name): string
    {
        $name = trim(preg_replace('/\s+/', ' ', $name) ?? $name);
        $name = preg_replace('/\bE\s+r\s+n\s+a\b/i', 'Erna', $name) ?? $name;
        $name = self::NAME_FIXES[$name] ?? $name;

        $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
        $name = preg_replace('/S\.?\s*Pd\.?\s*I\.?/i', 'S.Pd.I.', $name) ?? $name;
        $name = preg_replace('/S\.?\s*Pd\.?/i', 'S.Pd.', $name) ?? $name;
        $name = preg_replace('/S\.?\s*Ag\.?/i', 'S.Ag.', $name) ?? $name;
        $name = preg_replace('/M\.?\s*Pd\.?/i', 'M.Pd.', $name) ?? $name;
        $name = preg_replace('/\.{2,}/', '.', $name) ?? $name;

        return $name;
    }

    private function appointedBy(int $start): string
    {
        return match (true) {
            $start < 1999 => 'yayasan_maarif',
            $start < 2018 => 'kemenag',
            default => 'yayasan_almaarif',
        };
    }

    private function storeImage(ZipArchive $zip, string $target, string $destination): void
    {
        $entry = 'word/'.ltrim(str_replace('../', '', $target), '/');
        $contents = $zip->getFromName($entry);

        if ($contents === false) {
            return;
        }

        $temp = tempnam(sys_get_temp_dir(), 'kamad').'.jpg';
        file_put_contents($temp, $contents);

        try {
            ImageOptimizer::saveFit($temp, $destination, 600, 600, 85);
        } finally {
            @unlink($temp);
        }
    }
}
