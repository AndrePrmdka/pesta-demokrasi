<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;

Route::get('/', [IndexController::class, 'index'])->name('index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/vote', [DashboardController::class, 'vote'])->name('dashboard.vote');

Route::prefix('admin/laporan')->group(function () {
    Route::get('/export-pdf/bar', [LaporanController::class, 'exportPdfBar'])->name('laporan.export.pdf.bar');
    Route::get('/export-pdf/pie', [LaporanController::class, 'exportPdfPie'])->name('laporan.export.pdf.pie');
});
