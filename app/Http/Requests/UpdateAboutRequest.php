<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAboutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'heading' => ['required', 'string', 'min:3', 'max:180'],
            'summary' => ['required', 'string', 'min:10', 'max:1500'],
            'extended_bio_text' => ['nullable', 'string', 'max:4000'],
            'stats' => ['required', 'array', 'size:4'],
            'stats.*.value' => ['required', 'string', 'max:24'],
            'stats.*.label' => ['required', 'string', 'max:60'],
            'stats.*.icon' => ['required', 'string', Rule::in(['calendar', 'code', 'smile', 'trophy'])],
        ];
    }
}
