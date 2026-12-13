<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\ProfileSetting;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PublicPortfolioController extends Controller
{
    public function projects(): JsonResponse
    {
        $projects = Project::query()
            ->with('skills')
            ->where('published', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Project $project) => $this->projectData($project));

        return response()->json($projects);
    }

    public function certificates(): JsonResponse
    {
        $certificates = Certificate::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Certificate $certificate) => [
                'id' => $certificate->id,
                'title' => $certificate->title,
                'issuer' => $certificate->issuer,
                'issued_at' => $certificate->issued_at?->format('Y-m-d'),
                'issued_date' => $certificate->issued_date?->format('Y-m-d'),
                'credential_url' => $certificate->credential_url,
                'description' => $certificate->description,
                'image_url' => $this->storedUrl($certificate->image_path),
                'is_sample' => $certificate->is_sample,
            ]);

        return response()->json($certificates);
    }

    public function profilePhoto(): JsonResponse
    {
        $path = ProfileSetting::query()->value('profile_photo_path');

        return response()->json(['url' => $this->storedUrl($path)]);
    }

    private function projectData(Project $project): array
    {
        return [
            'id' => $project->id,
            'slug' => $project->slug,
            'title' => $project->title,
            'summary' => $project->summary,
            'category' => $project->category,
            'year' => $project->year,
            'description' => $project->description,
            'project_url' => $project->demo_url ?: $project->project_url,
            'demo_url' => $project->demo_url ?: $project->project_url,
            'github_url' => $project->github_url,
            'thumbnail_url' => $project->thumbnail_url,
            'image_url' => $this->storedUrl($project->image_path),
            'is_sample' => $project->is_sample,
            'skills' => $project->skills->map(fn ($skill) => [
                'id' => $skill->id,
                'name' => $skill->name,
                'category' => $skill->category,
                'level' => $skill->level,
            ])->values(),
        ];
    }

    private function storedUrl(?string $path): ?string
    {
        return $path && Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path)
            : null;
    }
}
