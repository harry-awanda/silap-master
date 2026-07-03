<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Master\GuruController;
use App\Http\Controllers\Master\SiswaController;

Route::middleware('guest')->group(function () {
  Route::get('login', [AuthController::class, 'showLogin'])->name('login');
  Route::post('login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
  Route::post('logout', [AuthController::class, 'logout'])->name('logout');
  Route::get('/', DashboardController::class)->name('dashboard');

  Route::get('guru/export', [GuruController::class, 'export'])->name('guru.export');
  Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');
  Route::resource('guru', GuruController::class)->except(['show']);

  Route::get('siswa/export', [SiswaController::class, 'export'])->name('siswa.export');
  Route::post('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
  Route::resource('siswa', SiswaController::class)->except(['show']);
});
