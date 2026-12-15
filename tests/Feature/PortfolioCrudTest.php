<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_manage_studio_page_renders(): void
    {
        $response = $this->get(route('portfolio.manage'));

        $response->assertOk();
        $response->assertSee('Manage About', false);
        $response->assertSee('Skills CRUD');
        $response->assertSee('Edit About Section');
    }

    public function test_can_create_update_and_delete_skill(): void
    {
        $createResponse = $this->post(route('skills.store'), [
            'name' => 'Laravel',
            'icon_key' => 'laravel',
            'level' => 92,
            'sort_order' => 1,
        ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseHas('skills', [
            'name' => 'Laravel',
            'icon_key' => 'laravel',
            'level' => 92,
        ]);

        $skill = Skill::query()->where('name', 'Laravel')->firstOrFail();

        $this->get(route('portfolio.home'))
            ->assertOk()
            ->assertSee('Laravel')
            ->assertSee('92%');

        $updateResponse = $this->put(route('skills.update', $skill), [
            'name' => 'Laravel 13',
            'icon_key' => 'laravel',
            'level' => 98,
            'sort_order' => 2,
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'name' => 'Laravel 13',
            'level' => 98,
            'sort_order' => 2,
        ]);

        $deleteResponse = $this->delete(route('skills.destroy', $skill));

        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_can_update_about_section_and_metrics(): void
    {
        $response = $this->put(route('about.update'), [
            'heading' => 'Building scalable Laravel & React systems',
            'summary' => 'Passionate full-stack engineer focused on clean architecture and great UX.',
            'extended_bio_text' => "First custom paragraph.\nSecond custom paragraph.",
            'stats' => [
                ['value' => '5+', 'label' => 'Years Experience', 'icon' => 'calendar'],
                ['value' => '65+', 'label' => 'Projects Shipped', 'icon' => 'code'],
                ['value' => '40+', 'label' => 'Happy Clients', 'icon' => 'smile'],
                ['value' => '100%', 'label' => 'Client Satisfaction', 'icon' => 'trophy'],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('about_settings', [
            'heading' => 'Building scalable Laravel & React systems',
        ]);

        $this->get(route('portfolio.home'))
            ->assertOk()
            ->assertSee('Building scalable Laravel', false)
            ->assertSee('65+')
            ->assertSee('Projects Shipped');
    }

    public function test_can_create_update_and_delete_experience(): void
    {
        $this->post(route('experiences.store'), [
            'period' => '2025 — Present',
            'role' => 'Lead Full-Stack Engineer',
            'company' => 'VANTIN Studio',
            'summary' => 'Architecting modern web platforms.',
        ])->assertRedirect();

        $experience = Experience::query()->where('company', 'VANTIN Studio')->firstOrFail();

        $this->put(route('experiences.update', $experience), [
            'period' => '2025 — Present',
            'role' => 'Principal Engineer',
            'company' => 'VANTIN Studio',
            'summary' => 'Leading full-stack web engineering.',
        ])->assertRedirect();

        $this->assertDatabaseHas('experiences', [
            'id' => $experience->id,
            'role' => 'Principal Engineer',
        ]);

        $this->delete(route('experiences.destroy', $experience))->assertRedirect();
        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }
}
