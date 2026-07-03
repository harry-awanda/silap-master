<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GuruApiController;
use App\Http\Controllers\Api\SiswaApiController;

Route::prefix('v1')->middleware('master.api')->group(function () {
  Route::get('health', fn() => ['ok' => true, 'service' => 'silap-master', 'version' => 'v1']);
  Route::get('guru', [GuruApiController::class, 'index']);
  Route::get('guru/{guru}', [GuruApiController::class, 'show']);
  Route::get('siswa', [SiswaApiController::class, 'index']);
  Route::get('siswa/{siswa}', [SiswaApiController::class, 'show']);
});
