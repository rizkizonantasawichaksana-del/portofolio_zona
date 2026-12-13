<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Skill::query()->orderBy('category')->orderBy('name')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $skill = Skill::create($this->validated($request));

        return response()->json($skill, 201);
    }

    public function show(Skill $skill): JsonResponse
    {
        return response()->json($skill);
    }

    public function update(Request $request, Skill $skill): JsonResponse
    {
        $skill->update($this->validated($request, $skill));

        return response()->json($skill->fresh());
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();

        return response()->json(['message' => 'Keahlian berhasil dihapus.']);
    }

    private function validated(Request $request, ?Skill $skill = null): array
    {
        $required = $skill ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'name' => [...$required, 'string', 'max:255', Rule::unique('skills', 'name')->ignore($skill?->id)],
            'category' => [...$required, Rule::in(['Frontend', 'Backend', 'Database', 'Tools'])],
            'level' => [...$required, Rule::in(['Beginner', 'Intermediate', 'Advanced'])],
            'icon' => [...($skill ? ['sometimes'] : []), 'nullable', 'string', 'max:100'],
        ]);
    }
}
