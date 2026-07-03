<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaApiController extends Controller {
  public function index(Request $request) {
    $rows = Siswa::query()
      ->when($request->query('updated_since'), fn($q, $cursor) => $q->where('updated_at', '>=', $cursor))
      ->orderBy('id')
      ->get();

    return response()->json(['data' => $rows->map(fn(Siswa $siswa) => $this->payload($siswa))->values()]);
  }

  public function show(Siswa $siswa) {
    return response()->json(['data' => $this->payload($siswa)]);
  }

  private function payload(Siswa $siswa): array {
    return [
      'id' => $siswa->id,
      'nis' => $siswa->nis,
      'nama_lengkap' => $siswa->nama_lengkap,
      'jenis_kelamin' => $siswa->jenis_kelamin,
      'tempat_lahir' => $siswa->tempat_lahir,
      'tanggal_lahir' => optional($siswa->tanggal_lahir)->toDateString(),
      'agama' => $siswa->agama,
      'alamat' => $siswa->alamat,
      'kontak' => $siswa->kontak,
      'photo_url' => $siswa->photo,
      'nama_ayah' => $siswa->nama_ayah,
      'pekerjaan_ayah' => $siswa->pekerjaan_ayah,
      'kontak_ayah' => $siswa->kontak_ayah,
      'nama_ibu' => $siswa->nama_ibu,
      'pekerjaan_ibu' => $siswa->pekerjaan_ibu,
      'kontak_ibu' => $siswa->kontak_ibu,
      'nama_wali_murid' => $siswa->nama_wali_murid,
      'kontak_wali' => $siswa->kontak_wali,
      'alamat_orangtua' => $siswa->alamat_orangtua,
      'alamat_wali' => $siswa->alamat_wali,
      'status_master' => $siswa->status_master,
      'status_reason' => $siswa->status_reason,
      'status_effective_date' => optional($siswa->status_effective_date)->toDateString(),
      'updated_at' => optional($siswa->updated_at)->toIso8601String(),
    ];
  }
}

