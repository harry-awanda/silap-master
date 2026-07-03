@extends('layouts.app')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="mb-0">{{ $title }}</h4><a class="btn btn-outline-secondary" href="{{ route('guru.index') }}"><i class="bx bx-arrow-back me-1"></i> Kembali</a></div>
  <form class="card" method="POST" enctype="multipart/form-data" action="{{ $guru->exists ? route('guru.update', $guru) : route('guru.store') }}">
    @csrf @if($guru->exists) @method('PUT') @endif
    <div class="card-body form-grid">
      <div><label class="form-label">NIP</label><input class="form-control" name="nip" value="{{ old('nip', $guru->nip) }}" required></div>
      <div><label class="form-label">Nama Lengkap</label><input class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap', $guru->nama_lengkap) }}" required></div>
      <div><label class="form-label">Tempat Lahir</label><input class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"></div>
      <div><label class="form-label">Tanggal Lahir</label><input class="form-control" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($guru->tanggal_lahir)->toDateString()) }}"></div>
      <div><label class="form-label">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin"><option value="">-</option><option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin)==='L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin)==='P')>Perempuan</option></select></div>
      <div><label class="form-label">Kontak</label><input class="form-control" name="kontak" value="{{ old('kontak', $guru->kontak) }}"></div>
      <div><label class="form-label">Foto</label><input class="form-control" type="file" name="photo_file" accept="image/*"></div>
      <div><label class="form-label">Status</label><select class="form-select" name="status_master">@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status_master', $guru->status_master)===$status)>{{ str_replace('_', ' ', $status) }}</option>@endforeach</select></div>
      <div><label class="form-label">Tanggal Efektif Status</label><input class="form-control" type="date" name="status_effective_date" value="{{ old('status_effective_date', optional($guru->status_effective_date)->toDateString()) }}"></div>
      <div><label class="form-label">Alasan Status</label><input class="form-control" name="status_reason" value="{{ old('status_reason', $guru->status_reason) }}"></div>
      <div style="grid-column:1/-1"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="3">{{ old('alamat', $guru->alamat) }}</textarea></div>
    </div>
    <div class="card-footer"><button class="btn btn-primary" type="submit"><i class="bx bx-save me-1"></i> Simpan</button></div>
  </form>
@endsection
