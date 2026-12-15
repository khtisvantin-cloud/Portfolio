<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_portfolio_home_page_renders_all_sections(): void
    {
        $response = $this->get(route('portfolio.home'));

        $response->assertOk();
        $response->assertSee('CodeCraft');
        $response->assertSee("I'M A WEB DEVELOPER");
        $response->assertSee('I build things for the web.');
        $response->assertSee('View My Work');
        $response->assertSee('Download CV');
        $response->assertSee('Technologies I Master');
        $response->assertSee('Some of My Recent Work');
        $response->assertSee('E-Commerce Platform');
        $response->assertSee('Task Management App');
        $response->assertSee('Crypto Dashboard');
        $response->assertSee('VANTIN');
        $response->assertSee('Sarah Johnson');
        $response->assertSee('hello@vantindev.com');
    }

    public function test_blog_page_renders_successfully(): void
    {
        $response = $this->get(route('portfolio.blog'));

        $response->assertOk();
        $response->assertSee('Thoughts on Web Engineering', false);
        $response->assertSee('Crafting High-Contrast Dark Mode Interfaces That Feel Effortless');
    }

    public function test_cv_download_returns_text_attachment(): void
    {
        $response = $this->get(route('portfolio.cv'));

        $response->assertOk();
        $response->assertDownload('VANTIN_CV.txt');
    }

    public function test_contact_form_validates_payload(): void
    {
        $response = $this->postJson(route('portfolio.contact'), [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'email', 'message']);
    }

    public function test_contact_form_accepts_valid_inquiry(): void
    {
        $response = $this->postJson(route('portfolio.contact'), [
            'name' => 'Sarah Johnson',
            'email' => 'sarah@techstart.io',
            'subject' => 'New Web App',
            'message' => 'We would love to collaborate on our upcoming SaaS launch.',
        ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'ok',
        ]);
    }
}
