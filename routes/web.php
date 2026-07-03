<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\GuruController;
use App\Http\Controllers\Master\SiswaController;

Route::redirect('/', '/guru');
Route::resource('guru', GuruController::class)->except(['show']);
Route::resource('siswa', SiswaController::class)->except(['show']);
