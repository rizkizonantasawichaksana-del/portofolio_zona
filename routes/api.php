<?php

use App\Http\Controllers\Api\Admin\CertificateController;
use App\Http\Controllers\Api\Admin\MessageController;
use App\Http\Controllers\Api\Admin\ProfilePhotoController;
use App\Http\Controllers\Api\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Api\Admin\ProjectController;
use App\Http\Controllers\Api\Admin\SkillController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\PublicPortfolioController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->group(function () {
    Route::get('/profile', [PortfolioController::class, 'profile']);
    Route::get('/skills', [PortfolioController::class, 'skills']);
    Route::get('/projects', [PortfolioController::class, 'projects']);
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail']);
    Route::get('/experiences', [PortfolioController::class, 'experiences']);
    Route::get('/certificates', [PortfolioController::class, 'certificates']);
    Route::post('/messages', [PortfolioController::class, 'storeMessage'])->middleware('throttle:5,1');
});

Route::get('/skills', [PortfolioController::class, 'skills']);
Route::get('/projects', [PublicPortfolioController::class, 'projects']);
Route::get('/certificates', [PublicPortfolioController::class, 'certificates']);
Route::get('/profile-photo', [PublicPortfolioController::class, 'profilePhoto']);

Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AdminAuthController::class, 'me']);
    Route::post('/logout', [AdminAuthController::class, 'logout']);
});

Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/me', [AdminAuthController::class, 'me']);
    Route::post('/logout', [AdminAuthController::class, 'logout']);
    Route::get('/projects/trash', [ProjectController::class, 'trashed']);
    Route::post('/projects/{project}/restore', [ProjectController::class, 'restore']);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('certificates', CertificateController::class);
    Route::apiResource('skills', SkillController::class);
    Route::patch('/profile', [AdminProfileController::class, 'update']);
    Route::get('/messages', [MessageController::class, 'index']);
    Route::patch('/messages/{message}/read', [MessageController::class, 'markRead']);
    Route::get('/profile-photo', [ProfilePhotoController::class, 'show']);
    Route::post('/profile-photo', [ProfilePhotoController::class, 'store']);
    Route::delete('/profile-photo', [ProfilePhotoController::class, 'destroy']);
});
