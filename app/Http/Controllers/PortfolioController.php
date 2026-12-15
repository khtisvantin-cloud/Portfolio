<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Http\Requests\SkillRequest;
use App\Models\AboutSetting;
use App\Models\Experience;
use App\Models\Skill;
use App\Support\PortfolioData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortfolioController extends Controller
{
    /**
     * Display the primary developer portfolio page.
     */
    public function index(): View
    {
        return view('portfolio.index', [
            'portfolio' => $this->resolvePortfolioData(),
            'activeNav' => 'home',
        ]);
    }

    /**
     * Display the developer blog page.
     */
    public function blog(): View
    {
        return view('portfolio.blog', [
            'portfolio' => $this->resolvePortfolioData(),
            'activeNav' => 'blog',
        ]);
    }

    /**
     * Display the About Me & Skills CRUD management studio.
     */
    public function manage(): View
    {
        $portfolio = $this->resolvePortfolioData();

        $skills = Schema::hasTable('skills')
            ? Skill::query()->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        $about = Schema::hasTable('about_settings')
            ? AboutSetting::query()->first()
            : null;

        $experiences = Schema::hasTable('experiences')
            ? Experience::query()->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        return view('portfolio.manage', [
            'portfolio' => $portfolio,
            'skills' => $skills,
            'about' => $about,
            'experiences' => $experiences,
            'availableIcons' => SkillRequest::availableIcons(),
            'activeNav' => 'manage',
        ]);
    }

    /**
     * Download a formatted copy of the developer's CV.
     */
    public function downloadCv(): StreamedResponse
    {
        $portfolio = $this->resolvePortfolioData();

        $skillsList = implode(', ', array_map(
            static fn (array $skill): string => "{$skill['name']} ({$skill['level']}%)",
            $portfolio['skills']
        ));

        $experienceLines = [];
        foreach ($portfolio['experience'] as $item) {
            $experienceLines[] = "- {$item['role']} @ {$item['company']} ({$item['period']})";
            $experienceLines[] = "  {$item['summary']}";
        }

        $projectLines = [];
        foreach (array_slice($portfolio['projects'], 0, 3) as $project) {
            $stack = implode(', ', $project['stack']);
            $projectLines[] = "- {$project['title']} [{$stack}]";
            $projectLines[] = "  {$project['shortDescription']}";
        }

        $content = implode("\n", [
            strtoupper($portfolio['fullName']).' — '.strtoupper($portfolio['role']),
            str_repeat('=', 60),
            "Brand:    {$portfolio['brand']}",
            "Email:    {$portfolio['contact']['email']}",
            "Phone:    {$portfolio['contact']['phone']}",
            "Location: {$portfolio['contact']['location']}",
            '',
            'SUMMARY',
            '-------',
            $portfolio['bio'],
            $portfolio['aboutSummary'],
            '',
            'CORE SKILLS',
            '-----------',
            $skillsList,
            '',
            'EXPERIENCE',
            '----------',
            ...$experienceLines,
            '',
            'FEATURED PROJECTS',
            '-----------------',
            ...$projectLines,
            '',
        ]);

        return response()->streamDownload(
            static function () use ($content): void {
                echo $content;
            },
            'VANTIN_CV.txt',
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    /**
     * Handle incoming contact and hire-me inquiries.
     */
    public function sendContact(ContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        Log::info('Portfolio contact inquiry received', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'] ?? 'Project Inquiry',
        ]);

        $successMessage = "Thanks, {$validated['name']}! Your message has been received and I'll get back to you within 24 hours.";

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => $successMessage,
            ]);
        }

        return redirect()
            ->route('portfolio.home', ['#contact'])
            ->with('contact_success', $successMessage);
    }

    /**
     * Merge static portfolio defaults with live database records for About & Skills.
     *
     * @return array<string, mixed>
     */
    private function resolvePortfolioData(): array
    {
        $portfolio = PortfolioData::all();

        if (Schema::hasTable('skills')) {
            $dbSkills = Skill::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($dbSkills->isNotEmpty()) {
                $portfolio['skills'] = $dbSkills->map(static fn (Skill $skill): array => [
                    'id' => $skill->id,
                    'name' => $skill->name,
                    'key' => $skill->icon_key,
                    'level' => $skill->level,
                ])->all();
            }
        }

        if (Schema::hasTable('about_settings')) {
            $about = AboutSetting::query()->first();

            if ($about !== null) {
                $portfolio['aboutHeading'] = $about->heading;
                $portfolio['aboutSummary'] = $about->summary;

                if (is_array($about->extended_bio) && count($about->extended_bio) > 0) {
                    $portfolio['aboutExtended'] = $about->extended_bio;
                }

                if (is_array($about->stats) && count($about->stats) > 0) {
                    $portfolio['stats'] = $about->stats;
                }
            }
        }

        if (Schema::hasTable('experiences')) {
            $dbExperiences = Experience::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($dbExperiences->isNotEmpty()) {
                $portfolio['experience'] = $dbExperiences->map(static fn (Experience $experience): array => [
                    'id' => $experience->id,
                    'period' => $experience->period,
                    'role' => $experience->role,
                    'company' => $experience->company,
                    'summary' => $experience->summary,
                ])->all();
            }
        }

        return $portfolio;
    }
}
