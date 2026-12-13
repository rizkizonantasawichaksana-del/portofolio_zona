<?php

use App\Http\Controllers\Api\AdminAuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/latihan-4a', 'welcome')->name('exercise.4a.welcome');
Route::view('/karya', 'pages.work')->name('work');
Route::view('/tentang', 'pages.about')->name('about');
Route::view('/kontak', 'pages.contact')->name('contact');
Route::view('/jelajahi', 'pages.explore')->name('explore');
Route::view('/sertifikat', 'pages.certificates')->name('certificates');
Route::get('/admin/login', function () {
    if (Auth::user()?->is_admin) {
        return redirect()->route('admin.dashboard');
    }

    return view('admin.login');
})->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'webLogin'])
    ->middleware('throttle:5,1')
    ->name('admin.authenticate');
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'webLogout'])->name('admin.logout');
    Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');
    Route::view('/admin/dashboard', 'admin.dashboard');
});
