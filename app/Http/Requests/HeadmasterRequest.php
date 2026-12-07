<?php

namespace App\Http\Requests;

use App\Models\Headmaster;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HeadmasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'period_start' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'period_end' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1), 'gte:period_start'],
            'appointed_by' => ['required', Rule::in(array_keys(Headmaster::APPOINTED_BY))],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'is_current' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
