<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ===================
// HALAMAN UTAMA
// ===================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===================
// AUTH GUEST
// ===================
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']); // ← FIX INI (hapus Controller yang double)

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');
});

// ===================
// AUTH USER
// ===================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // ===================
    // DOKUMEN (CRUD UTAMA)
    // ===================
    Route::resource('dokumen', DokumenController::class)->parameters([
        'dokumen' => 'dokumen'
    ]);

    // FITUR TAMBAHAN DOKUMEN
    Route::get('/dokumen-search', [DokumenController::class, 'search'])
        ->name('dokumen.search');

    Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])
        ->name('dokumen.download');

    Route::get('/dokumen/{dokumen}/preview', [DokumenController::class, 'preview'])
        ->name('dokumen.preview');
});

// ===================
// LOGOUT
// ===================
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');