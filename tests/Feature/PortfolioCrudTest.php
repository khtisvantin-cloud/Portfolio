<?php

namespace Tests\Feature;

use App\Mail\ManageVerificationCodeMail;
use App\Models\Experience;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{manage_verified_email: string, manage_verified_at: int}
     */
    private function verifiedSession(): array
    {
        return [
            'manage_verified_email' => (string) config('portfolio.admin_email'),
            'manage_verified_at' => now()->timestamp,
        ];
    }

    public function test_unverified_visitor_is_redirected_to_gmail_verification(): void
    {
        $this->get(route('portfolio.manage'))
            ->assertRedirect(route('manage.verify.show'));

        $this->post(route('skills.store'), [
            'name' => 'Laravel',
            'icon_key' => 'laravel',
            'level' => 90,
        ])->assertRedirect(route('manage.verify.show'));
    }

    public function test_gmail_verification_code_flow_unlocks_manage_studio(): void
    {
        Mail::fake();

        $adminEmail = (string) config('portfolio.admin_email');

        $this->get(route('manage.verify.show'))
            ->assertOk()
            ->assertSee('Unlock Portfolio Studio');

        $this->post(route('manage.verify.send'), [
            'email' => 'unauthorized@gmail.com',
        ])->assertSessionHasErrors('email');

        $this->post(route('manage.verify.send'), [
            'email' => $adminEmail,
        ])->assertRedirect(route('manage.verify.show'));

        $capturedCode = '';
        Mail::assertSent(ManageVerificationCodeMail::class, function (ManageVerificationCodeMail $mail) use ($adminEmail, &$capturedCode): bool {
            $capturedCode = $mail->code;

            return $mail->hasTo($adminEmail) && strlen($mail->code) === 6;
        });

        $this->post(route('manage.verify.check'), [
            'email' => $adminEmail,
            'code' => '000000',
        ])->assertSessionHasErrors('code');

        $this->post(route('manage.verify.check'), [
            'email' => $adminEmail,
            'code' => $capturedCode,
        ])->assertRedirect(route('portfolio.manage'));

        $this->get(route('portfolio.manage'))
            ->assertOk()
            ->assertSee('Skills CRUD');

        $this->post(route('manage.logout'))
            ->assertRedirect(route('portfolio.home'));

        $this->get(route('portfolio.manage'))
            ->assertRedirect(route('manage.verify.show'));
    }

    public function test_manage_studio_page_renders_when_verified(): void
    {
        $response = $this->withSession($this->verifiedSession())
            ->get(route('portfolio.manage'));

        $response->assertOk();
        $response->assertSee('Manage About', false);
        $response->assertSee('Skills CRUD');
        $response->assertSee('Edit About Section');
    }

    public function test_can_create_update_and_delete_skill(): void
    {
        $createResponse = $this->withSession($this->verifiedSession())
            ->post(route('skills.store'), [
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

        $updateResponse = $this->withSession($this->verifiedSession())
            ->put(route('skills.update', $skill), [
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

        $deleteResponse = $this->withSession($this->verifiedSession())
            ->delete(route('skills.destroy', $skill));

        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_can_update_about_section_and_metrics(): void
    {
        $response = $this->withSession($this->verifiedSession())
            ->put(route('about.update'), [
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
        $this->withSession($this->verifiedSession())
            ->post(route('experiences.store'), [
                'period' => '2025 — Present',
                'role' => 'Lead Full-Stack Engineer',
                'company' => 'VANTIN Studio',
                'summary' => 'Architecting modern web platforms.',
            ])->assertRedirect();

        $experience = Experience::query()->where('company', 'VANTIN Studio')->firstOrFail();

        $this->withSession($this->verifiedSession())
            ->put(route('experiences.update', $experience), [
                'period' => '2025 — Present',
                'role' => 'Principal Engineer',
                'company' => 'VANTIN Studio',
                'summary' => 'Leading full-stack web engineering.',
            ])->assertRedirect();

        $this->assertDatabaseHas('experiences', [
            'id' => $experience->id,
            'role' => 'Principal Engineer',
        ]);

        $this->withSession($this->verifiedSession())
            ->delete(route('experiences.destroy', $experience))
            ->assertRedirect();
        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }
}
