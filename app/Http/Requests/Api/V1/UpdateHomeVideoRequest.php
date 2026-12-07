<?php

namespace App\Http\Requests\Api\V1;

use App\Services\Publikasi\HomeVideoService;
use App\Support\Media\YoutubeUrl;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomeVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $manual = fn (): bool => $this->input('mode') === HomeVideoService::MODE_MANUAL;

        return [
            'mode' => ['required', Rule::in([HomeVideoService::MODE_MANUAL, HomeVideoService::MODE_LATEST])],
            'video_url' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($manual),
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value !== null && $value !== '' && ! YoutubeUrl::videoId((string) $value)) {
                        $fail('video_url harus tautan YouTube yang valid (youtube.com/watch?v=… atau youtu.be/…).');
                    }
                },
            ],
            'title' => ['nullable', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'video_url.required' => 'video_url wajib diisi untuk mode manual.',
        ];
    }
}
