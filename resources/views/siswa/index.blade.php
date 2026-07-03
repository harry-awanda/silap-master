@extends('layouts.app')
@section('content')
  <div class="top">
    <h1>{{ $title }}</h1>
    <a class="btn" href="{{ route('siswa.create') }}">Tambah Siswa</a>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>NIS</th><th>Nama</th><th>Kontak</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse($siswa as $row)
        <tr>
          <td>{{ $row->nis }}</td>
          <td>{{ $row->nama_lengkap }}</td>
          <td>{{ $row->kontak ?? '-' }}</td>
          <td><span class="badge">{{ str_replace('_', ' ', $row->status_master) }}</span></td>
          <td class="actions">
            <a class="btn secondary" href="{{ route('siswa.edit', $row) }}">Edit</a>
            <form method="POST" action="{{ route('siswa.destroy', $row) }}">@csrf @method('DELETE')<button class="btn danger" type="submit">Mutasi</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5">Belum ada data siswa.</td></tr>
      @endforelse
      </tbody>
    </table>
    {{ $siswa->links() }}
  </div>
@endsection
