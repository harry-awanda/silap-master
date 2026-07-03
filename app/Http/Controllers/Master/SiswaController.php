<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller {
  public function index() {
    $siswa = Siswa::orderBy('nama_lengkap')->paginate(25);
    return view('siswa.index', ['title' => 'Data Siswa', 'siswa' => $siswa, 'statuses' => Siswa::STATUS]);
  }

  public function create() {
    return view('siswa.form', ['title' => 'Tambah Siswa', 'siswa' => new Siswa(['status_master' => 'aktif']), 'statuses' => Siswa::STATUS]);
  }

  public function store(Request $request) {
    Siswa::create($this->validated($request));
    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dibuat.');
  }

  public function edit(Siswa $siswa) {
    return view('siswa.form', ['title' => 'Edit Siswa', 'siswa' => $siswa, 'statuses' => Siswa::STATUS]);
  }

  public function update(Request $request, Siswa $siswa) {
    $siswa->update($this->validated($request, $siswa));
    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
  }

  public function destroy(Siswa $siswa) {
    $siswa->update([
      'status_master' => 'mutasi_keluar',
      'status_reason' => $siswa->status_reason ?: 'Dinonaktifkan dari SILAP Master.',
      'status_effective_date' => now()->toDateString(),
    ]);

    return redirect()->route('siswa.index')->with('success', 'Siswa ditandai mutasi keluar.');
  }

  private function validated(Request $request, ?Siswa $siswa = null): array {
    return $request->validate([
      'nis' => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswa)],
      'nama_lengkap' => ['required', 'string', 'max:100'],
      'jenis_kelamin' => ['nullable', 'in:L,P'],
      'tempat_lahir' => ['nullable', 'string', 'max:100'],
      'tanggal_lahir' => ['nullable', 'date'],
      'agama' => ['nullable', 'string', 'max:50'],
      'alamat' => ['nullable', 'string'],
      'kontak' => ['nullable', 'string', 'max:50'],
      'photo' => ['nullable', 'string', 'max:255'],
      'nama_ayah' => ['nullable', 'string', 'max:100'],
      'pekerjaan_ayah' => ['nullable', 'string', 'max:100'],
      'kontak_ayah' => ['nullable', 'string', 'max:30'],
      'nama_ibu' => ['nullable', 'string', 'max:100'],
      'pekerjaan_ibu' => ['nullable', 'string', 'max:100'],
      'kontak_ibu' => ['nullable', 'string', 'max:30'],
      'nama_wali_murid' => ['nullable', 'string', 'max:100'],
      'kontak_wali' => ['nullable', 'string', 'max:30'],
      'alamat_orangtua' => ['nullable', 'string', 'max:255'],
      'alamat_wali' => ['nullable', 'string', 'max:255'],
      'status_master' => ['required', Rule::in(Siswa::STATUS)],
      'status_reason' => ['nullable', 'string', 'max:255'],
      'status_effective_date' => ['nullable', 'date'],
    ]);
  }
}
