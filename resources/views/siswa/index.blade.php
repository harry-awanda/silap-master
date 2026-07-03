@extends('layouts.app')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">{{ $title }}</h4>
    <a class="btn btn-primary" href="{{ route('siswa.create') }}"><i class="bx bx-plus me-1"></i> Tambah</a>
  </div>
  <div class="card mb-3"><div class="card-body toolbar">
    <form method="GET" action="{{ route('siswa.index') }}">
      <input class="form-control" style="width:240px" name="q" value="{{ request('q') }}" placeholder="Cari NIS/nama/kontak">
      <select class="form-select" style="width:190px" name="status"><option value="">Semua status</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ str_replace('_', ' ', $status) }}</option>@endforeach</select>
      <button class="btn btn-outline-primary" type="submit"><i class="bx bx-search"></i></button>
      <a class="btn btn-outline-secondary" href="{{ route('siswa.index') }}"><i class="bx bx-reset"></i></a>
    </form>
    <a class="btn btn-outline-success" href="{{ route('siswa.export') }}"><i class="bx bx-download me-1"></i> Export CSV</a>
    <form method="POST" action="{{ route('siswa.import') }}" enctype="multipart/form-data">@csrf<input class="form-control" type="file" name="file" accept=".csv,.txt" required><button class="btn btn-outline-primary" type="submit"><i class="bx bx-upload me-1"></i> Import</button></form>
  </div></div>
  <div class="card">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Foto</th><th>NIS</th><th>Nama</th><th>Kontak</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse($siswa as $row)
          <tr>
            <td>@if($row->photo)<img class="avatar-preview" src="{{ str_starts_with($row->photo, 'http') ? $row->photo : asset('storage/'.$row->photo) }}">@else<span class="avatar-preview d-inline-flex align-items-center justify-content-center"><i class="bx bx-user"></i></span>@endif</td>
            <td>{{ $row->nis }}</td><td>{{ $row->nama_lengkap }}</td><td>{{ $row->kontak ?? '-' }}</td>
            <td><span class="badge bg-label-{{ in_array($row->status_master, ['aktif','pindahan_masuk'], true) ? 'success' : 'secondary' }}">{{ str_replace('_', ' ', $row->status_master) }}</span></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('siswa.edit', $row) }}"><i class="bx bx-edit"></i></a><form class="d-inline" method="POST" action="{{ route('siswa.destroy', $row) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit"><i class="bx bx-user-x"></i></button></form></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-muted text-center">Belum ada data siswa.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $siswa->links() }}</div>
  </div>
@endsection
