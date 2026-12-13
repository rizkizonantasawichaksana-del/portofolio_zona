<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return response()->json(['message' => 'Profil belum tersedia. Jalankan seeder portofolio terlebih dahulu.'], 404);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'email' => ['required', 'email', 'max:255', Rule::unique('profiles', 'email')->ignore($profile->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:2048'],
            'cv_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $profile->update($data);

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'data' => $profile->fresh(),
        ]);
    }
}
