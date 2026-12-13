<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    /**
     * Return the public profile for GET /api/portfolio/profile.
     */
    public function profile(): JsonResponse
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return $this->error('Profil belum tersedia.', 404);
        }

        return $this->success([
            'full_name' => $profile->full_name,
            'headline' => $profile->headline,
            'bio' => $profile->bio,
            'photo_url' => $profile->photo_url,
            'cv_url' => $profile->cv_url,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'location' => $profile->location,
            'github_url' => $profile->github_url,
            'linkedin_url' => $profile->linkedin_url,
            'instagram_url' => $profile->instagram_url,
        ], 'Profil berhasil dimuat.');
    }

    /**
     * Return categorized skills for GET /api/portfolio/skills.
     */
    public function skills(): JsonResponse
    {
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get()
            ->map(fn (Skill $skill): array => [
                'id' => $skill->id,
                'name' => $skill->name,
                'category' => $skill->category,
                'level' => $skill->level,
                'icon' => $skill->icon,
            ]);

        return $this->success($skills, 'Keahlian berhasil dimuat.');
    }

    /**
     * Return published projects and their skills for GET /api/portfolio/projects.
     */
    public function projects(): JsonResponse
    {
        $projects = Project::query()
            ->with('skills')
            ->where('published', true)
            ->when(request()->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Project $project): array => $this->projectData($project));

        return $this->success($projects, 'Proyek berhasil dimuat.');
    }

    /**
     * Return one published project or a JSON 404 for GET /api/portfolio/projects/{slug}.
     */
    public function projectDetail(string $slug): JsonResponse
    {
        $project = Project::query()
            ->with('skills')
            ->where('published', true)
            ->where('slug', $slug)
            ->first();

        if (! $project) {
            return $this->error('Proyek tidak ditemukan.', 404);
        }

        return $this->success($this->projectData($project), 'Detail proyek berhasil dimuat.');
    }

    /**
     * Return experience entries for GET /api/portfolio/experiences.
     */
    public function experiences(): JsonResponse
    {
        $experiences = Experience::query()
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->get()
            ->map(fn (Experience $experience): array => [
                'id' => $experience->id,
                'title' => $experience->title,
                'organization' => $experience->organization,
                'type' => $experience->type,
                'start_date' => $experience->start_date?->format('Y-m-d'),
                'end_date' => $experience->end_date?->format('Y-m-d'),
                'is_current' => $experience->is_current,
                'description' => $experience->description,
                'is_sample' => $experience->is_sample,
            ]);

        return $this->success($experiences, 'Pengalaman berhasil dimuat.');
    }

    /**
     * Return published certificates for GET /api/portfolio/certificates.
     */
    public function certificates(): JsonResponse
    {
        $certificates = Certificate::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->orderByDesc('issued_date')
            ->get()
            ->map(fn (Certificate $certificate): array => [
                'id' => $certificate->id,
                'title' => $certificate->title,
                'issuer' => $certificate->issuer,
                'issued_date' => $certificate->issued_date?->format('Y-m-d'),
                'credential_url' => $certificate->credential_url,
                'description' => $certificate->description,
                'is_sample' => $certificate->is_sample,
            ]);

        return $this->success($certificates, 'Sertifikat berhasil dimuat.');
    }

    /**
     * Validate, sanitize, and persist the public contact form submission.
     */
    public function storeMessage(StoreMessageRequest $request): JsonResponse
    {
        $data = $request->validated();
        $message = Message::create([
            'sender_name' => trim(strip_tags($data['sender_name'])),
            'sender_email' => strtolower(trim(strip_tags($data['sender_email']))),
            'subject' => trim(strip_tags($data['subject'])),
            'body' => trim(strip_tags($data['body'])),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            'data' => [
                'id' => $message->id,
                'sender_name' => $message->sender_name,
                'sender_email' => $message->sender_email,
                'subject' => $message->subject,
                'body' => $message->body,
                'created_at' => $message->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm'),
            ],
        ], 201);
    }

    private function projectData(Project $project): array
    {
        $thumbnailUrl = $project->thumbnail_url;
        if (! $thumbnailUrl && $project->image_path && Storage::disk('public')->exists($project->image_path)) {
            $thumbnailUrl = Storage::disk('public')->url($project->image_path);
        }

        return [
            'id' => $project->id,
            'title' => $project->title,
            'slug' => $project->slug,
            'summary' => $project->summary,
            'description' => $project->description,
            'category' => $project->category,
            'year' => $project->year,
            'thumbnail_url' => $thumbnailUrl,
            'demo_url' => $project->demo_url ?: $project->project_url,
            'github_url' => $project->github_url,
            'is_featured' => $project->is_featured,
            'is_sample' => $project->is_sample,
            'skills' => $project->skills->map(fn (Skill $skill): array => [
                'id' => $skill->id,
                'name' => $skill->name,
                'category' => $skill->category,
                'level' => $skill->level,
            ])->values(),
        ];
    }

    private function success(mixed $data, string $message): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ]);
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => null,
        ], $status);
    }
}
