<?php

use App\Http\Controllers\Pemohon\MutationController as PemohonMutationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:pemohon'])
    ->prefix('pemohon')
    ->name('pemohon.')
    ->group(function () {
        Route::get('/dashboard', [PemohonMutationController::class, 'index'])
            ->name('dashboard');
        Route::get('/pengajuan/baru', [PemohonMutationController::class, 'create'])
            ->name('mutations.create');
        Route::get('/pengajuan/{code}', [PemohonMutationController::class, 'show'])
            ->name('mutations.show');

        Route::post('/pengajuan', [PemohonMutationController::class, 'store'])
            ->name('mutations.store');
        Route::post('/pengajuan/{code}/revisi/{docId}', [PemohonMutationController::class, 'reviseDocument'])
            ->name('mutations.revise');
        Route::post('/pengajuan/{code}/bayar', [PemohonMutationController::class, 'submitPayment'])
            ->name('mutations.pay');
    });
