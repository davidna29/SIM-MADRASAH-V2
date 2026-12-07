<?php

namespace App\Http\Requests\Api\V1;

use App\Models\SchoolAchievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkSchoolAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.year' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'items.*.activity' => ['required', 'string', 'max:180'],
            'items.*.participant_name' => ['nullable', 'string', 'max:180'],
            'items.*.participant_type' => ['required', Rule::in(array_keys(SchoolAchievement::PARTICIPANT_TYPES))],
            'items.*.class_name' => ['nullable', 'string', 'max:50'],
            'items.*.category' => ['required', Rule::in(array_keys(SchoolAchievement::CATEGORIES))],
            'items.*.level' => ['required', Rule::in(array_keys(SchoolAchievement::LEVELS))],
            'items.*.level_raw' => ['nullable', 'string', 'max:60'],
            'items.*.rank' => ['nullable', 'string', 'max:60'],
            'items.*.rank_group' => ['nullable', Rule::in(array_keys(SchoolAchievement::RANK_GROUPS))],
            'items.*.organizer' => ['nullable', 'string', 'max:180'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
            'items.*.is_featured' => ['nullable', 'boolean'],
            'items.*.is_published' => ['nullable', 'boolean'],
        ];
    }
}
