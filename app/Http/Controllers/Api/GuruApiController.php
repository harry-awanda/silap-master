<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruApiController extends Controller {
  public function index(Request $request) {
    $rows = Guru::query()
      ->when($request->query('updated_since'), fn($q, $cursor) => $q->where('updated_at', '>=', $cursor))
      ->orderBy('id')
      ->get();

    return response()->json(['data' => $rows->map(fn(Guru $guru) => $this->payload($guru))->values()]);
  }

  public function show(Guru $guru) {
    return response()->json(['data' => $this->payload($guru)]);
  }

  private function payload(Guru $guru): array {
    return [
      'id' => $guru->id,
      'nip' => $guru->nip,
      'nama_lengkap' => $guru->nama_lengkap,
      'tempat_lahir' => $guru->tempat_lahir,
      'tanggal_lahir' => optional($guru->tanggal_lahir)->toDateString(),
      'jenis_kelamin' => $guru->jenis_kelamin,
      'alamat' => $guru->alamat,
      'kontak' => $guru->kontak,
      'photo_url' => $guru->photo,
      'status_master' => $guru->status_master,
      'status_reason' => $guru->status_reason,
      'status_effective_date' => optional($guru->status_effective_date)->toDateString(),
      'updated_at' => optional($guru->updated_at)->toIso8601String(),
    ];
  }
}

