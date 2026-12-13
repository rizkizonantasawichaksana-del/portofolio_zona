<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilePhotoController extends Controller
{
    public function show(): JsonResponse
    {
        $setting = ProfileSetting::first();
        $path = $setting?->profile_photo_path;

        return response()->json([
            'url' => $path && Storage::disk('public')->exists($path)
                ? Storage::disk('public')->url($path)
                : null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $setting = ProfileSetting::firstOrCreate(['id' => 1]);
        $oldPhoto = $setting->profile_photo_path;
        $setting->update([
            'profile_photo_path' => $request->file('image')->store('profile', 'public'),
        ]);

        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return response()->json([
            'url' => Storage::disk('public')->url($setting->profile_photo_path),
        ]);
    }

    public function destroy(): JsonResponse
    {
        $setting = ProfileSetting::first();
        if ($setting?->profile_photo_path) {
            Storage::disk('public')->delete($setting->profile_photo_path);
            $setting->update(['profile_photo_path' => null]);
        }

        return response()->json(['message' => 'Foto profil kembali menggunakan gambar bawaan.']);
    }
}
