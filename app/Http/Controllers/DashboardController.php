<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;

class DashboardController extends Controller {
  public function __invoke() {
    return view('dashboard.index', [
      'title' => 'Dashboard',
      'guruTotal' => Guru::count(),
      'guruAktif' => Guru::where('status_master', 'aktif')->count(),
      'guruNonaktif' => Guru::whereIn('status_master', ['berhenti', 'pensiun'])->count(),
      'siswaTotal' => Siswa::count(),
      'siswaAktif' => Siswa::whereIn('status_master', ['aktif', 'pindahan_masuk'])->count(),
      'siswaNonaktif' => Siswa::whereIn('status_master', ['mengundurkan_diri', 'mutasi_keluar'])->count(),
    ]);
  }
}
