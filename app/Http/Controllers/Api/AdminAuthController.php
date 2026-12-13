<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $user = $this->validatedAdmin($request);

        return response()->json([
            'token' => $this->createAdminToken($user),
            'user' => $user->only(['id', 'name', 'email']),
        ]);
    }

    public function webLogin(Request $request): JsonResponse
    {
        $user = $this->validatedAdmin($request);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return response()->json([
            'token' => $this->createAdminToken($user),
            'user' => $user->only(['id', 'name', 'email']),
        ]);
    }

    public function webLogout(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->tokens()->where('name', 'admin-panel')->delete();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()->only(['id', 'name', 'email']));
    }

    private function validatedAdmin(Request $request): User
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->is_admin || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password tidak valid.'],
            ]);
        }

        return $user;
    }

    private function createAdminToken(User $user): string
    {
        $user->tokens()->where('name', 'admin-panel')->delete();

        return $user->createToken('admin-panel', ['admin'], now()->addHours(8))->plainTextToken;
    }
}
