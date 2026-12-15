<?php

namespace Database\Seeders;

use App\Models\AboutSetting;
use App\Models\Experience;
use App\Models\Skill;
use App\Support\PortfolioData;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = PortfolioData::all();

        if (Skill::query()->count() === 0) {
            foreach ($defaults['skills'] as $index => $skill) {
                Skill::query()->create([
                    'name' => $skill['name'],
                    'icon_key' => $skill['key'],
                    'level' => $skill['level'],
                    'sort_order' => $index + 1,
                ]);
            }
        }

        if (AboutSetting::query()->count() === 0) {
            AboutSetting::query()->create([
                'heading' => $defaults['aboutHeading'],
                'summary' => $defaults['aboutSummary'],
                'extended_bio' => $defaults['aboutExtended'],
                'stats' => $defaults['stats'],
            ]);
        }

        if (Experience::query()->count() === 0) {
            foreach ($defaults['experience'] as $index => $item) {
                Experience::query()->create([
                    'period' => $item['period'],
                    'role' => $item['role'],
                    'company' => $item['company'],
                    'summary' => $item['summary'],
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
