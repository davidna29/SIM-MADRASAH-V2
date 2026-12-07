<?php

namespace App\Http\Requests;

use App\Models\SchoolAchievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SchoolAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'activity' => ['required', 'string', 'max:180'],
            'participant_name' => ['nullable', 'string', 'max:180'],
            'participant_type' => ['required', Rule::in(array_keys(SchoolAchievement::PARTICIPANT_TYPES))],
            'class_name' => ['nullable', 'string', 'max:50'],
            'category' => ['required', Rule::in(array_keys(SchoolAchievement::CATEGORIES))],
            'level' => ['required', Rule::in(array_keys(SchoolAchievement::LEVELS))],
            'level_raw' => ['nullable', 'string', 'max:60'],
            'rank' => ['nullable', 'string', 'max:60'],
            'rank_group' => ['nullable', Rule::in(array_keys(SchoolAchievement::RANK_GROUPS))],
            'organizer' => ['nullable', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'year' => 'tahun',
            'activity' => 'nama kegiatan',
            'participant_name' => 'nama peserta',
            'participant_type' => 'jenis peserta',
            'class_name' => 'kelas',
            'category' => 'kategori',
            'level' => 'tingkat',
            'rank' => 'peringkat',
            'rank_group' => 'kelompok peringkat',
            'organizer' => 'penyelenggara',
        ];
    }
}
