@extends('layouts.app')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="mb-0">{{ $title }}</h4><a class="btn btn-outline-secondary" href="{{ route('siswa.index') }}"><i class="bx bx-arrow-back me-1"></i> Kembali</a></div>
  <form class="card" method="POST" enctype="multipart/form-data" action="{{ $siswa->exists ? route('siswa.update', $siswa) : route('siswa.store') }}">
    @csrf @if($siswa->exists) @method('PUT') @endif
    <div class="card-body form-grid">
      <div><label class="form-label">NIS</label><input class="form-control" name="nis" value="{{ old('nis', $siswa->nis) }}" required></div>
      <div><label class="form-label">Nama Lengkap</label><input class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required></div>
      <div><label class="form-label">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin"><option value="">-</option><option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin)==='L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin)==='P')>Perempuan</option></select></div>
      <div><label class="form-label">Agama</label><input class="form-control" name="agama" value="{{ old('agama', $siswa->agama) }}"></div>
      <div><label class="form-label">Tempat Lahir</label><input class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"></div>
      <div><label class="form-label">Tanggal Lahir</label><input class="form-control" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($siswa->tanggal_lahir)->toDateString()) }}"></div>
      <div><label class="form-label">Kontak</label><input class="form-control" name="kontak" value="{{ old('kontak', $siswa->kontak) }}"></div>
      <div><label class="form-label">Foto</label><input class="form-control" type="file" name="photo_file" accept="image/*"></div>
      <div><label class="form-label">Status</label><select class="form-select" name="status_master">@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status_master', $siswa->status_master)===$status)>{{ str_replace('_', ' ', $status) }}</option>@endforeach</select></div>
      <div><label class="form-label">Tanggal Efektif Status</label><input class="form-control" type="date" name="status_effective_date" value="{{ old('status_effective_date', optional($siswa->status_effective_date)->toDateString()) }}"></div>
      <div><label class="form-label">Alasan Status</label><input class="form-control" name="status_reason" value="{{ old('status_reason', $siswa->status_reason) }}"></div>
      <div><label class="form-label">Nama Ayah</label><input class="form-control" name="nama_ayah" value="{{ old('nama_ayah', $siswa->nama_ayah) }}"></div>
      <div><label class="form-label">Pekerjaan Ayah</label><input class="form-control" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $siswa->pekerjaan_ayah) }}"></div>
      <div><label class="form-label">Kontak Ayah</label><input class="form-control" name="kontak_ayah" value="{{ old('kontak_ayah', $siswa->kontak_ayah) }}"></div>
      <div><label class="form-label">Nama Ibu</label><input class="form-control" name="nama_ibu" value="{{ old('nama_ibu', $siswa->nama_ibu) }}"></div>
      <div><label class="form-label">Pekerjaan Ibu</label><input class="form-control" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $siswa->pekerjaan_ibu) }}"></div>
      <div><label class="form-label">Kontak Ibu</label><input class="form-control" name="kontak_ibu" value="{{ old('kontak_ibu', $siswa->kontak_ibu) }}"></div>
      <div><label class="form-label">Nama Wali</label><input class="form-control" name="nama_wali_murid" value="{{ old('nama_wali_murid', $siswa->nama_wali_murid) }}"></div>
      <div><label class="form-label">Kontak Wali</label><input class="form-control" name="kontak_wali" value="{{ old('kontak_wali', $siswa->kontak_wali) }}"></div>
      <div style="grid-column:1/-1"><label class="form-label">Alamat Siswa</label><textarea class="form-control" name="alamat" rows="3">{{ old('alamat', $siswa->alamat) }}</textarea></div>
      <div><label class="form-label">Alamat Orang Tua</label><input class="form-control" name="alamat_orangtua" value="{{ old('alamat_orangtua', $siswa->alamat_orangtua) }}"></div>
      <div><label class="form-label">Alamat Wali</label><input class="form-control" name="alamat_wali" value="{{ old('alamat_wali', $siswa->alamat_wali) }}"></div>
    </div>
    <div class="card-footer"><button class="btn btn-primary" type="submit"><i class="bx bx-save me-1"></i> Simpan</button></div>
  </form>
@endsection
