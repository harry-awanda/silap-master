<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller {
  public function index() {
    $guru = Guru::orderBy('nama_lengkap')->paginate(25);
    return view('guru.index', ['title' => 'Data Guru', 'guru' => $guru, 'statuses' => Guru::STATUS]);
  }

  public function create() {
    return view('guru.form', ['title' => 'Tambah Guru', 'guru' => new Guru(['status_master' => 'aktif']), 'statuses' => Guru::STATUS]);
  }

  public function store(Request $request) {
    Guru::create($this->validated($request));
    return redirect()->route('guru.index')->with('success', 'Data guru berhasil dibuat.');
  }

  public function edit(Guru $guru) {
    return view('guru.form', ['title' => 'Edit Guru', 'guru' => $guru, 'statuses' => Guru::STATUS]);
  }

  public function update(Request $request, Guru $guru) {
    $guru->update($this->validated($request, $guru));
    return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
  }

  public function destroy(Guru $guru) {
    $guru->update([
      'status_master' => 'berhenti',
      'status_reason' => $guru->status_reason ?: 'Dinonaktifkan dari SILAP Master.',
      'status_effective_date' => now()->toDateString(),
    ]);

    return redirect()->route('guru.index')->with('success', 'Guru ditandai berhenti.');
  }

  private function validated(Request $request, ?Guru $guru = null): array {
    return $request->validate([
      'nip' => ['required', 'string', 'max:50', Rule::unique('guru', 'nip')->ignore($guru)],
      'nama_lengkap' => ['required', 'string', 'max:255'],
      'tempat_lahir' => ['nullable', 'string', 'max:100'],
      'tanggal_lahir' => ['nullable', 'date'],
      'jenis_kelamin' => ['nullable', 'in:L,P'],
      'alamat' => ['nullable', 'string'],
      'kontak' => ['nullable', 'string', 'max:50'],
      'photo' => ['nullable', 'string', 'max:255'],
      'status_master' => ['required', Rule::in(Guru::STATUS)],
      'status_reason' => ['nullable', 'string', 'max:255'],
      'status_effective_date' => ['nullable', 'date'],
    ]);
  }
}
