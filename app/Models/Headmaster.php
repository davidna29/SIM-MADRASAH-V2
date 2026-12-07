<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Headmaster extends Model
{
    public const APPOINTED_BY = [
        'yayasan_maarif' => 'Yayasan Pendidikan Ma’arif',
        'kemenag' => 'Kementerian Agama Kota Palangka Raya',
        'yayasan_almaarif' => 'Yayasan Al-Ma’arif NU Kalimantan Tengah',
    ];

    protected $fillable = [
        'name', 'period_start', 'period_end', 'period_label', 'appointed_by',
        'photo_path', 'description', 'is_current', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'integer',
            'period_end' => 'integer',
            'is_current' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function periodLabel(): string
    {
        return $this->period_end ? $this->period_start.'–'.$this->period_end : $this->period_start.'–sekarang';
    }

    public function appointedByLabel(): string
    {
        return self::APPOINTED_BY[$this->appointed_by] ?? $this->appointed_by;
    }

    public function eraLabel(): string
    {
        return match ($this->appointed_by) {
            'yayasan_maarif' => 'Yayasan Ma’arif',
            'kemenag' => 'Kementerian Agama',
            'yayasan_almaarif' => 'Yayasan Al-Ma’arif',
            default => 'Lainnya',
        };
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($this->photo_path) ? $disk->url($this->photo_path) : null;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim(preg_replace('/[^A-Za-z\s]/', '', $this->name) ?? '')) ?: [];

        return mb_strtoupper(mb_substr($parts[0] ?? 'K', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }
}
