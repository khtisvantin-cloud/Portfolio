<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SkillRequest extends FormRequest
{
    /**
     * Supported icon keys for skill badges.
     *
     * @return list<string>
     */
    public static function availableIcons(): array
    {
        return [
            'html',
            'css',
            'javascript',
            'typescript',
            'react',
            'nextjs',
            'nodejs',
            'tailwind',
            'git',
            'laravel',
            'php',
            'vue',
            'python',
            'mysql',
            'docker',
            'figma',
            'code',
        ];
    }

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
            'name' => ['required', 'string', 'min:1', 'max:80'],
            'icon_key' => ['required', 'string', Rule::in(self::availableIcons())],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
