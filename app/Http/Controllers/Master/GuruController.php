<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuruController extends Controller {
  public function index(Request $request) {
    $guru = Guru::query()
      ->when($request->query('status'), fn($q, $status) => $q->where('status_master', $status))
      ->when($request->query('q'), function ($q, $search) {
        $q->where(function ($qq) use ($search) {
          $qq->where('nip', 'like', "%{$search}%")
            ->orWhere('nama_lengkap', 'like', "%{$search}%")
            ->orWhere('kontak', 'like', "%{$search}%");
        });
      })
      ->orderBy('nama_lengkap')
      ->paginate(25)
      ->withQueryString();

    return view('guru.index', ['title' => 'Data Guru', 'guru' => $guru, 'statuses' => Guru::STATUS]);
  }

  public function create() {
    return view('guru.form', ['title' => 'Tambah Guru', 'guru' => new Guru(['status_master' => 'aktif']), 'statuses' => Guru::STATUS]);
  }

  public function store(Request $request) {
    Guru::create($this->payload($request));
    return redirect()->route('guru.index')->with('success', 'Data guru berhasil dibuat.');
  }

  public function edit(Guru $guru) {
    return view('guru.form', ['title' => 'Edit Guru', 'guru' => $guru, 'statuses' => Guru::STATUS]);
  }

  public function update(Request $request, Guru $guru) {
    $guru->update($this->payload($request, $guru));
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

  public function export(Request $request): StreamedResponse {
    $fileName = 'guru-master-' . now()->format('Ymd-His') . '.csv';
    $rows = Guru::orderBy('nama_lengkap')->get();

    return response()->streamDownload(function () use ($rows) {
      $out = fopen('php://output', 'w');
      fputcsv($out, ['nip', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'kontak', 'photo', 'status_master', 'status_reason', 'status_effective_date']);
      foreach ($rows as $row) {
        fputcsv($out, [
          $row->nip,
          $row->nama_lengkap,
          $row->tempat_lahir,
          optional($row->tanggal_lahir)->toDateString(),
          $row->jenis_kelamin,
          $row->alamat,
          $row->kontak,
          $row->photo,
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
      if (!$row || blank($row['nip'] ?? null)) continue;

      Guru::updateOrCreate(
        ['nip' => $row['nip']],
        [
          'nama_lengkap' => $row['nama_lengkap'] ?? $row['nip'],
          'tempat_lahir' => $row['tempat_lahir'] ?? null,
          'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
          'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
          'alamat' => $row['alamat'] ?? null,
          'kontak' => $row['kontak'] ?? null,
          'photo' => $row['photo'] ?? null,
          'status_master' => in_array(($row['status_master'] ?? 'aktif'), Guru::STATUS, true) ? $row['status_master'] : 'aktif',
          'status_reason' => $row['status_reason'] ?? null,
          'status_effective_date' => $row['status_effective_date'] ?? null,
        ]
      );
      $imported++;
    }

    fclose($handle);

    return redirect()->route('guru.index')->with('success', "Import guru selesai. {$imported} baris diproses.");
  }

  private function payload(Request $request, ?Guru $guru = null): array {
    $data = $request->validate([
      'nip' => ['required', 'string', 'max:50', Rule::unique('guru', 'nip')->ignore($guru)],
      'nama_lengkap' => ['required', 'string', 'max:255'],
      'tempat_lahir' => ['nullable', 'string', 'max:100'],
      'tanggal_lahir' => ['nullable', 'date'],
      'jenis_kelamin' => ['nullable', 'in:L,P'],
      'alamat' => ['nullable', 'string'],
      'kontak' => ['nullable', 'string', 'max:50'],
      'photo_file' => ['nullable', 'image', 'max:2048'],
      'status_master' => ['required', Rule::in(Guru::STATUS)],
      'status_reason' => ['nullable', 'string', 'max:255'],
      'status_effective_date' => ['nullable', 'date'],
    ]);

    unset($data['photo_file']);

    if ($request->hasFile('photo_file')) {
      if ($guru?->photo && !str_starts_with($guru->photo, 'http')) {
        Storage::disk('public')->delete($guru->photo);
      }
      $data['photo'] = $request->file('photo_file')->store('guru', 'public');
    }

    return $data;
  }
}
