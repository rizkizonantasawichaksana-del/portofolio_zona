<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Project::query()->with('skills')->orderBy('sort_order')->orderByDesc('created_at')->get()
                ->map(fn (Project $project) => $this->data($project))
        );
    }

    public function trashed(): JsonResponse
    {
        return response()->json(
            Project::onlyTrashed()->with('skills')->orderByDesc('deleted_at')->get()
                ->map(fn (Project $project) => $this->data($project))
        );
    }

    public function restore(string $project): JsonResponse
    {
        $trashedProject = Project::onlyTrashed()->with('skills')->findOrFail($project);
        $trashedProject->restore();

        return response()->json($this->data($trashedProject->fresh()->load('skills')));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:projects,slug'],
            'summary' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:5000'],
            'project_url' => ['nullable', 'url', 'max:2048'],
            'demo_url' => ['nullable', 'url', 'max:2048'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'thumbnail_url' => ['nullable', 'url', 'max:2048'],
            'skills' => ['sometimes', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('projects', 'public');
        }
        unset($data['image']);
        $skillIds = $data['skills'] ?? [];
        unset($data['skills']);
        $data['summary'] = $data['summary'] ?? $data['description'] ?? $data['title'];
        $data['demo_url'] = $data['demo_url'] ?? $data['project_url'] ?? null;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['published'] = $request->boolean('published');

        $project = Project::create($data);
        $project->skills()->sync($skillIds);

        return response()->json($this->data($project->load('skills')), 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($this->data($project));
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['sometimes', 'required', 'string', 'max:255', 'unique:projects,slug,'.$project->id],
            'summary' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'max:255'],
            'year' => ['sometimes', 'nullable', 'string', 'max:20'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'project_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'demo_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'github_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'thumbnail_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'skills' => ['sometimes', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'published' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $project->image_path;
            $data['image_path'] = $request->file('image')->store('projects', 'public');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }
        unset($data['image']);
        $skillIds = $data['skills'] ?? null;
        unset($data['skills']);
        if (array_key_exists('demo_url', $data) && ! array_key_exists('project_url', $data)) {
            $data['project_url'] = $data['demo_url'];
        }
        $project->update($data);
        if ($skillIds !== null) {
            $project->skills()->sync($skillIds);
        }

        return response()->json($this->data($project->fresh()->load('skills')));
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json(['message' => 'Karya dipindahkan ke arsip dan dapat dipulihkan.']);
    }

    private function data(Project $project): array
    {
        return [
            'id' => $project->id,
            'title' => $project->title,
            'slug' => $project->slug,
            'summary' => $project->summary,
            'category' => $project->category,
            'year' => $project->year,
            'description' => $project->description,
            'project_url' => $project->project_url,
            'demo_url' => $project->demo_url ?: $project->project_url,
            'github_url' => $project->github_url,
            'thumbnail_url' => $project->thumbnail_url,
            'image_path' => $project->image_path,
            'sort_order' => $project->sort_order,
            'published' => $project->published,
            'is_featured' => $project->is_featured,
            'is_sample' => $project->is_sample,
            'deleted_at' => $project->deleted_at?->toISOString(),
            'skills' => $project->relationLoaded('skills') ? $project->skills : [],
            'image_url' => $project->image_path && Storage::disk('public')->exists($project->image_path)
                ? Storage::disk('public')->url($project->image_path)
                : null,
        ];
    }
}
