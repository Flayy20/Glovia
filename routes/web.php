<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/riwayat', [DashboardController::class, 'history'])->name('history');
Route::get('/kamus-gesture', [DashboardController::class, 'gesture'])->name('gesture');
Route::get('/pengaturan', [DashboardController::class, 'settings'])->name('settings');