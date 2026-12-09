<?php

use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman publik Landing Page SELARAS & Kalkulator PNBP
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::post('/demo-login/{accountKey}', DemoLoginController::class)
    ->middleware('throttle:30,1')
    ->name('demo.login');

Route::get('/dashboard', function () {
    return auth()->user()?->role === 'petugas_samsat'
        ? redirect()->route('petugas.dashboard')
        : redirect()->route('pemohon.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/pemohon.php';
require __DIR__.'/petugas.php';
