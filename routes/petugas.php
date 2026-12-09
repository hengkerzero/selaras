<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:petugas_samsat'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
    });
