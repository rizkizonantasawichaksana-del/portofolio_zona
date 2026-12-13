<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Certificate::query()->orderBy('sort_order')->orderByDesc('created_at')->get()
                ->map(fn (Certificate $certificate) => $this->data($certificate))
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'issuer' => ['required', 'string', 'max:255'],
            'issued_at' => ['nullable', 'date'],
            'issued_date' => ['nullable', 'date'],
            'credential_url' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('certificates', 'public');
        }
        unset($data['image']);
        if (isset($data['issued_date']) && ! isset($data['issued_at'])) {
            $data['issued_at'] = $data['issued_date'];
        }
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['published'] = $request->boolean('published');

        $certificate = Certificate::create($data);

        return response()->json($this->data($certificate), 201);
    }

    public function show(Certificate $certificate): JsonResponse
    {
        return response()->json($this->data($certificate));
    }

    public function update(Request $request, Certificate $certificate): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'issuer' => ['sometimes', 'required', 'string', 'max:255'],
            'issued_at' => ['sometimes', 'nullable', 'date'],
            'issued_date' => ['sometimes', 'nullable', 'date'],
            'credential_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'published' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $certificate->image_path;
            $data['image_path'] = $request->file('image')->store('certificates', 'public');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }
        unset($data['image']);
        if (array_key_exists('issued_date', $data) && ! array_key_exists('issued_at', $data)) {
            $data['issued_at'] = $data['issued_date'];
        }
        $certificate->update($data);

        return response()->json($this->data($certificate->fresh()));
    }

    public function destroy(Certificate $certificate): JsonResponse
    {
        if ($certificate->image_path) {
            Storage::disk('public')->delete($certificate->image_path);
        }
        $certificate->delete();

        return response()->json(['message' => 'Sertifikat berhasil dihapus.']);
    }

    private function data(Certificate $certificate): array
    {
        return [
            'id' => $certificate->id,
            'title' => $certificate->title,
            'issuer' => $certificate->issuer,
            'issued_at' => $certificate->issued_at?->format('Y-m-d'),
            'issued_date' => $certificate->issued_date?->format('Y-m-d'),
            'credential_url' => $certificate->credential_url,
            'description' => $certificate->description,
            'image_path' => $certificate->image_path,
            'sort_order' => $certificate->sort_order,
            'published' => $certificate->published,
            'is_sample' => $certificate->is_sample,
            'image_url' => $certificate->image_path && Storage::disk('public')->exists($certificate->image_path)
                ? Storage::disk('public')->url($certificate->image_path)
                : null,
        ];
    }
}
