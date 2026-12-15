<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'heading',
        'summary',
        'extended_bio',
        'stats',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'extended_bio' => 'array',
            'stats' => 'array',
        ];
    }
}
