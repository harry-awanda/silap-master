@extends('layouts.app')
@section('content')
  <div class="top">
    <h1>{{ $title }}</h1>
    <a class="btn" href="{{ route('guru.create') }}">Tambah Guru</a>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>NIP</th><th>Nama</th><th>Kontak</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse($guru as $row)
        <tr>
          <td>{{ $row->nip }}</td>
          <td>{{ $row->nama_lengkap }}</td>
          <td>{{ $row->kontak ?? '-' }}</td>
          <td><span class="badge">{{ str_replace('_', ' ', $row->status_master) }}</span></td>
          <td class="actions">
            <a class="btn secondary" href="{{ route('guru.edit', $row) }}">Edit</a>
            <form method="POST" action="{{ route('guru.destroy', $row) }}">@csrf @method('DELETE')<button class="btn danger" type="submit">Nonaktif</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5">Belum ada data guru.</td></tr>
      @endforelse
      </tbody>
    </table>
    {{ $guru->links() }}
  </div>
@endsection
