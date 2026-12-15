<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExperienceRequest;
use App\Http\Requests\UpdateAboutRequest;
use App\Models\AboutSetting;
use App\Models\Experience;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class AboutController extends Controller
{
    /**
     * Update the About Me heading, summary, extended bio, and metrics.
     */
    public function update(UpdateAboutRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $extendedBio = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['extended_bio_text'] ?? '')) ?: []),
            static fn (string $line): bool => $line !== ''
        ));

        $about = AboutSetting::query()->first();

        $payload = [
            'heading' => $validated['heading'],
            'summary' => $validated['summary'],
            'extended_bio' => $extendedBio,
            'stats' => array_values($validated['stats']),
        ];

        if ($about !== null) {
            $about->update($payload);
        } else {
            $about = AboutSetting::query()->create($payload);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => 'About section updated successfully.',
                'about' => $about->fresh(),
            ]);
        }

        return redirect()
            ->route('portfolio.manage', ['#about-manager'])
            ->with('status_success', 'About Me & Metrics updated successfully.');
    }

    /**
     * Store a new experience entry.
     */
    public function storeExperience(ExperienceRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $nextOrder = ((int) Experience::query()->max('sort_order')) + 1;

        $experience = Experience::query()->create([
            'period' => $validated['period'],
            'role' => $validated['role'],
            'company' => $validated['company'],
            'summary' => $validated['summary'],
            'sort_order' => $validated['sort_order'] ?? $nextOrder,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Experience \"{$experience->role}\" created.",
                'experience' => $experience,
            ], 201);
        }

        return redirect()
            ->route('portfolio.manage', ['#experience-manager'])
            ->with('status_success', "Experience \"{$experience->role}\" added.");
    }

    /**
     * Update an existing experience entry.
     */
    public function updateExperience(ExperienceRequest $request, Experience $experience): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $experience->update([
            'period' => $validated['period'],
            'role' => $validated['role'],
            'company' => $validated['company'],
            'summary' => $validated['summary'],
            'sort_order' => $validated['sort_order'] ?? $experience->sort_order,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Experience \"{$experience->role}\" updated.",
                'experience' => $experience->fresh(),
            ]);
        }

        return redirect()
            ->route('portfolio.manage', ['#experience-manager'])
            ->with('status_success', "Experience \"{$experience->role}\" updated.");
    }

    /**
     * Delete an experience entry.
     */
    public function destroyExperience(Experience $experience): JsonResponse|RedirectResponse
    {
        $role = $experience->role;
        $experience->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Experience \"{$role}\" deleted.",
            ]);
        }

        return redirect()
            ->route('portfolio.manage', ['#experience-manager'])
            ->with('status_success', "Experience \"{$role}\" deleted.");
    }
}
