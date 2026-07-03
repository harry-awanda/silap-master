<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiswaController extends Controller {
  public function index(Request $request) {
    $siswa = Siswa::query()
      ->when($request->query('status'), fn($q, $status) => $q->where('status_master', $status))
      ->when($request->query('q'), function ($q, $search) {
        $q->where(function ($qq) use ($search) {
          $qq->where('nis', 'like', "%{$search}%")
            ->orWhere('nama_lengkap', 'like', "%{$search}%")
            ->orWhere('kontak', 'like', "%{$search}%");
        });
      })
      ->orderBy('nama_lengkap')
      ->paginate(25)
      ->withQueryString();

    return view('siswa.index', ['title' => 'Data Siswa', 'siswa' => $siswa, 'statuses' => Siswa::STATUS]);
  }

  public function create() {
    return view('siswa.form', ['title' => 'Tambah Siswa', 'siswa' => new Siswa(['status_master' => 'aktif']), 'statuses' => Siswa::STATUS]);
  }

  public function store(Request $request) {
    Siswa::create($this->payload($request));
    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dibuat.');
  }

  public function edit(Siswa $siswa) {
    return view('siswa.form', ['title' => 'Edit Siswa', 'siswa' => $siswa, 'statuses' => Siswa::STATUS]);
  }

  public function update(Request $request, Siswa $siswa) {
    $siswa->update($this->payload($request, $siswa));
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

  public function export(Request $request): StreamedResponse {
    $fileName = 'siswa-master-' . now()->format('Ymd-His') . '.csv';
    $rows = Siswa::orderBy('nama_lengkap')->get();

    return response()->streamDownload(function () use ($rows) {
      $out = fopen('php://output', 'w');
      $headers = ['nis', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'kontak', 'photo', 'nama_ayah', 'pekerjaan_ayah', 'kontak_ayah', 'nama_ibu', 'pekerjaan_ibu', 'kontak_ibu', 'nama_wali_murid', 'kontak_wali', 'alamat_orangtua', 'alamat_wali', 'status_master', 'status_reason', 'status_effective_date'];
      fputcsv($out, $headers);
      foreach ($rows as $row) {
        fputcsv($out, [
          $row->nis,
          $row->nama_lengkap,
          $row->jenis_kelamin,
          $row->tempat_lahir,
          optional($row->tanggal_lahir)->toDateString(),
          $row->agama,
          $row->alamat,
          $row->kontak,
          $row->photo,
          $row->nama_ayah,
          $row->pekerjaan_ayah,
          $row->kontak_ayah,
          $row->nama_ibu,
          $row->pekerjaan_ibu,
          $row->kontak_ibu,
          $row->nama_wali_murid,
          $row->kontak_wali,
          $row->alamat_orangtua,
          $row->alamat_wali,
          $row->status_master,
          $row->status_reason,
          optional($row->status_effective_date)->toDateString(),
        ]);
      }
      fclose($out);
    }, $fileName, ['Content-Type' => 'text/csv']);
  }

  public function import(Request $request) {
    $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:10240']]);

    $handle = fopen($request->file('file')->getRealPath(), 'r');
    $headers = fgetcsv($handle) ?: [];
    $headers = array_map(fn($h) => trim((string) $h), $headers);
    $imported = 0;

    while (($line = fgetcsv($handle)) !== false) {
      $row = array_combine($headers, array_pad($line, count($headers), null));
      if (!$row || blank($row['nis'] ?? null)) continue;

      Siswa::updateOrCreate(
        ['nis' => $row['nis']],
        [
          'nama_lengkap' => $row['nama_lengkap'] ?? $row['nis'],
          'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
          'tempat_lahir' => $row['tempat_lahir'] ?? null,
          'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
          'agama' => $row['agama'] ?? null,
          'alamat' => $row['alamat'] ?? null,
          'kontak' => $row['kontak'] ?? null,
          'photo' => $row['photo'] ?? null,
          'nama_ayah' => $row['nama_ayah'] ?? null,
          'pekerjaan_ayah' => $row['pekerjaan_ayah'] ?? null,
          'kontak_ayah' => $row['kontak_ayah'] ?? null,
          'nama_ibu' => $row['nama_ibu'] ?? null,
          'pekerjaan_ibu' => $row['pekerjaan_ibu'] ?? null,
          'kontak_ibu' => $row['kontak_ibu'] ?? null,
          'nama_wali_murid' => $row['nama_wali_murid'] ?? null,
          'kontak_wali' => $row['kontak_wali'] ?? null,
          'alamat_orangtua' => $row['alamat_orangtua'] ?? null,
          'alamat_wali' => $row['alamat_wali'] ?? null,
          'status_master' => in_array(($row['status_master'] ?? 'aktif'), Siswa::STATUS, true) ? $row['status_master'] : 'aktif',
          'status_reason' => $row['status_reason'] ?? null,
          'status_effective_date' => $row['status_effective_date'] ?? null,
        ]
      );
      $imported++;
    }

    fclose($handle);

    return redirect()->route('siswa.index')->with('success', "Import siswa selesai. {$imported} baris diproses.");
  }

  private function payload(Request $request, ?Siswa $siswa = null): array {
    $data = $request->validate([
      'nis' => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswa)],
      'nama_lengkap' => ['required', 'string', 'max:100'],
      'jenis_kelamin' => ['nullable', 'in:L,P'],
      'tempat_lahir' => ['nullable', 'string', 'max:100'],
      'tanggal_lahir' => ['nullable', 'date'],
      'agama' => ['nullable', 'string', 'max:50'],
      'alamat' => ['nullable', 'string'],
      'kontak' => ['nullable', 'string', 'max:50'],
      'photo_file' => ['nullable', 'image', 'max:2048'],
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

    unset($data['photo_file']);

    if ($request->hasFile('photo_file')) {
      if ($siswa?->photo && !str_starts_with($siswa->photo, 'http')) {
        Storage::disk('public')->delete($siswa->photo);
      }
      $data['photo'] = $request->file('photo_file')->store('siswa', 'public');
    }

    return $data;
  }
}
