<?php

namespace App\Http\Controllers;

use App\Http\Requests\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class SkillController extends Controller
{
    /**
     * Store a newly created skill.
     */
    public function store(SkillRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $nextOrder = ((int) Skill::query()->max('sort_order')) + 1;

        $skill = Skill::query()->create([
            'name' => $validated['name'],
            'icon_key' => $validated['icon_key'],
            'level' => $validated['level'],
            'sort_order' => $validated['sort_order'] ?? $nextOrder,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Skill \"{$skill->name}\" created successfully.",
                'skill' => $skill,
            ], 201);
        }

        return redirect()
            ->route('portfolio.manage', ['#skills-manager'])
            ->with('status_success', "Skill \"{$skill->name}\" added successfully.");
    }

    /**
     * Update an existing skill.
     */
    public function update(SkillRequest $request, Skill $skill): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $skill->update([
            'name' => $validated['name'],
            'icon_key' => $validated['icon_key'],
            'level' => $validated['level'],
            'sort_order' => $validated['sort_order'] ?? $skill->sort_order,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Skill \"{$skill->name}\" updated successfully.",
                'skill' => $skill->fresh(),
            ]);
        }

        return redirect()
            ->route('portfolio.manage', ['#skills-manager'])
            ->with('status_success', "Skill \"{$skill->name}\" updated successfully.");
    }

    /**
     * Remove a skill from storage.
     */
    public function destroy(Skill $skill): JsonResponse|RedirectResponse
    {
        $name = $skill->name;
        $skill->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Skill \"{$name}\" deleted successfully.",
            ]);
        }

        return redirect()
            ->route('portfolio.manage', ['#skills-manager'])
            ->with('status_success', "Skill \"{$name}\" deleted.");
    }
}
