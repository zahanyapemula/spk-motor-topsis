<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDataController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/nilai', [DashboardController::class, 'save'])->name('nilai.save');
    Route::post('/hitung', [DashboardController::class, 'recalculate'])->name('topsis.calculate');
    Route::post('/reset-preset', [MasterDataController::class, 'reset'])->name('preset.reset');
    Route::post('/kriteria', [MasterDataController::class, 'criteriaStore'])->name('criteria.store');
    Route::put('/kriteria/{kriteria}', [MasterDataController::class, 'criteriaUpdate'])->name('criteria.update');
    Route::delete('/kriteria/{kriteria}', [MasterDataController::class, 'criteriaDestroy'])->name('criteria.destroy');
    Route::post('/alternatif', [MasterDataController::class, 'alternativeStore'])->name('alternative.store');
    Route::put('/alternatif/{alternatif}', [MasterDataController::class, 'alternativeUpdate'])->name('alternative.update');
    Route::delete('/alternatif/{alternatif}', [MasterDataController::class, 'alternativeDestroy'])->name('alternative.destroy');

    Route::get('/laporan/cetak', [DashboardController::class, 'index'])->name('report.print');
    Route::get('/laporan/pdf', [DashboardController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/laporan/excel', [DashboardController::class, 'exportExcel'])->name('report.excel');
    Route::get('/laporan/csv', [DashboardController::class, 'exportCsv'])->name('report.csv');
    Route::post('/uji-bobot', [DashboardController::class, 'runSensitivity'])->name('sensitivity.run');
    Route::delete('/uji-bobot/{id}', [DashboardController::class, 'destroySensitivity'])->name('sensitivity.destroy');

    Route::post('/akun/{user}/approve', [MasterDataController::class, 'approveUser'])->name('users.approve');
    Route::post('/akun/{user}/reject', [MasterDataController::class, 'rejectUser'])->name('users.reject');
    Route::delete('/akun/{user}', [MasterDataController::class, 'destroyUser'])->name('users.destroy');
});
