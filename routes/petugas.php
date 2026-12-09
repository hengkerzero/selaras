<?php

use App\Http\Controllers\Petugas\MutationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:petugas_samsat'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::post('/pengajuan/{code}/cek-fisik', [MutationController::class, 'submitPhysicalCheck'])
            ->name('mutations.physical-check');
        Route::post('/pengajuan/{code}/tolak', [MutationController::class, 'reject'])
            ->name('mutations.reject');
    });
