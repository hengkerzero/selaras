<?php

use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\DemoGuideController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PdfDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicVerificationController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

// Halaman publik Landing Page SELARAS & Kalkulator PNBP
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/verifikasi/{tracking_code}', [PublicVerificationController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('public.verify');

Route::get('/demo', DemoGuideController::class)
    ->name('demo.guide');

Route::post('/demo-login/{accountKey}', DemoLoginController::class)
    ->middleware('throttle:30,1')
    ->name('demo.login');

Route::get('/dashboard', function () {
    return auth()->user()?->role === 'petugas_samsat'
        ? redirect()->route('petugas.dashboard')
        : redirect()->route('pemohon.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/welcome', WelcomeController::class)
        ->name('welcome');
    Route::get('/dokumen/{docId}/lihat', [DocumentController::class, 'show'])
        ->name('documents.show');
    Route::get('/dokumen/{code}/pdf/{kind}', [PdfDocumentController::class, 'download'])
        ->name('documents.pdf');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/pemohon.php';
require __DIR__.'/petugas.php';
