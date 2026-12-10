<?php

use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\Petugas\MutationController;
use App\Http\Controllers\Petugas\SlaLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:petugas_samsat'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/pengajuan/{code}', [MutationController::class, 'show'])
            ->name('mutations.show');

        Route::post('/pengajuan/{code}/review-berkas', [MutationController::class, 'reviewDocuments'])
            ->name('mutations.review');
        Route::post('/pengajuan/{code}/cek-fisik', [MutationController::class, 'submitPhysicalCheck'])
            ->name('mutations.physical-check');
        Route::post('/pengajuan/{code}/terbitkan-efiskal', [MutationController::class, 'issueEfiskal'])
            ->name('mutations.efiskal');
        Route::post('/pengajuan/{code}/terbitkan-va', [MutationController::class, 'issueVa'])
            ->name('mutations.va');
        Route::post('/pengajuan/{code}/selesaikan', [MutationController::class, 'complete'])
            ->name('mutations.complete');
        Route::post('/pengajuan/{code}/tolak', [MutationController::class, 'reject'])
            ->name('mutations.reject');

        Route::get('/sla-log', [SlaLogController::class, 'index'])
            ->name('sla-log');
        Route::get('/sla-log/export', [SlaLogController::class, 'exportCsv'])
            ->name('sla-log.export');
    });
