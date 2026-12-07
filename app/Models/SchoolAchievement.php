<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SchoolAchievement extends Model
{
    public const PARTICIPANT_TYPES = [
        'siswa' => 'Siswa',
        'guru' => 'Guru',
        'kelompok' => 'Kelompok/Tim',
        'lembaga' => 'Lembaga',
    ];

    public const CATEGORIES = [
        'keagamaan' => 'Keagamaan',
        'akademik' => 'Akademik',
        'seni' => 'Seni',
        'olahraga' => 'Olahraga',
        'kepramukaan' => 'Kepramukaan',
        'guru' => 'Guru',
        'lembaga' => 'Lembaga',
        'lainnya' => 'Lainnya',
    ];

    public const LEVELS = [
        'internasional' => 'Internasional',
        'nasional' => 'Nasional',
        'provinsi' => 'Provinsi',
        'kota' => 'Kota',
        'kecamatan' => 'Kecamatan',
        'sekolah' => 'Sekolah/Madrasah',
        'lainnya' => 'Lainnya',
    ];

    public const RANK_GROUPS = [
        'juara_1' => 'Juara I',
        'juara_2' => 'Juara II',
        'juara_3' => 'Juara III',
        'harapan' => 'Juara Harapan',
        'medali' => 'Medali',
        'peserta' => 'Peserta',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'year', 'activity', 'participant_name', 'participant_type', 'class_name',
        'category', 'level', 'level_raw', 'rank', 'rank_group', 'organizer',
        'notes', 'is_featured', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function participantLabel(): string
    {
        if ($this->participant_name) {
            return $this->participant_name;
        }

        return match ($this->participant_type) {
            'kelompok' => 'Kelompok/Tim Madrasah',
            'lembaga' => 'Lembaga Madrasah',
            default => 'Madrasah',
        };
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function levelLabel(): string
    {
        return $this->level === 'lainnya' && $this->level_raw
            ? $this->level_raw
            : (self::LEVELS[$this->level] ?? ucfirst((string) $this->level));
    }

    public static function inferRankGroup(?string $rank): ?string
    {
        if (! $rank) {
            return null;
        }

        $text = mb_strtolower($rank);

        if (str_contains($text, 'harapan')) {
            return 'harapan';
        }

        if (str_contains($text, 'medali') || str_contains($text, 'emas') || str_contains($text, 'perak') || str_contains($text, 'perunggu')) {
            return 'medali';
        }

        foreach (['juara_1' => ['juara i', 'juara 1'], 'juara_2' => ['juara ii', 'juara 2'], 'juara_3' => ['juara iii', 'juara 3']] as $group => $needles) {
            foreach ($needles as $needle) {
                if (str_contains($text, $needle)) {
                    return $group;
                }
            }
        }

        return 'lainnya';
    }

    public function badgeVariant(): string
    {
        return match ($this->rank_group) {
            'juara_1', 'medali' => 'success',
            'juara_2' => 'info',
            'juara_3', 'harapan' => 'warning',
            default => 'neutral',
        };
    }
}
