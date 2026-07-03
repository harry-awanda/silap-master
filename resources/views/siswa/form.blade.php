@extends('layouts.app')
@section('content')
  <div class="top">
    <h1>{{ $title }}</h1>
    <a class="btn secondary" href="{{ route('siswa.index') }}">Kembali</a>
  </div>
  <form class="card" method="POST" action="{{ $siswa->exists ? route('siswa.update', $siswa) : route('siswa.store') }}">
    @csrf
    @if($siswa->exists) @method('PUT') @endif
    <div class="grid">
      <div class="field"><label>NIS</label><input name="nis" value="{{ old('nis', $siswa->nis) }}" required></div>
      <div class="field"><label>Nama Lengkap</label><input name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required></div>
      <div class="field"><label>Jenis Kelamin</label><select name="jenis_kelamin"><option value="">-</option><option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin)==='L')>L</option><option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin)==='P')>P</option></select></div>
      <div class="field"><label>Agama</label><input name="agama" value="{{ old('agama', $siswa->agama) }}"></div>
      <div class="field"><label>Tempat Lahir</label><input name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"></div>
      <div class="field"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($siswa->tanggal_lahir)->toDateString()) }}"></div>
      <div class="field"><label>Kontak</label><input name="kontak" value="{{ old('kontak', $siswa->kontak) }}"></div>
      <div class="field"><label>URL Foto</label><input name="photo" value="{{ old('photo', $siswa->photo) }}"></div>
      <div class="field"><label>Status</label><select name="status_master">@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status_master', $siswa->status_master)===$status)>{{ str_replace('_', ' ', $status) }}</option>@endforeach</select></div>
      <div class="field"><label>Tanggal Efektif Status</label><input type="date" name="status_effective_date" value="{{ old('status_effective_date', optional($siswa->status_effective_date)->toDateString()) }}"></div>
      <div class="field"><label>Alasan Status</label><input name="status_reason" value="{{ old('status_reason', $siswa->status_reason) }}"></div>
      <div class="field"><label>Nama Ayah</label><input name="nama_ayah" value="{{ old('nama_ayah', $siswa->nama_ayah) }}"></div>
      <div class="field"><label>Pekerjaan Ayah</label><input name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $siswa->pekerjaan_ayah) }}"></div>
      <div class="field"><label>Kontak Ayah</label><input name="kontak_ayah" value="{{ old('kontak_ayah', $siswa->kontak_ayah) }}"></div>
      <div class="field"><label>Nama Ibu</label><input name="nama_ibu" value="{{ old('nama_ibu', $siswa->nama_ibu) }}"></div>
      <div class="field"><label>Pekerjaan Ibu</label><input name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $siswa->pekerjaan_ibu) }}"></div>
      <div class="field"><label>Kontak Ibu</label><input name="kontak_ibu" value="{{ old('kontak_ibu', $siswa->kontak_ibu) }}"></div>
      <div class="field"><label>Nama Wali Murid</label><input name="nama_wali_murid" value="{{ old('nama_wali_murid', $siswa->nama_wali_murid) }}"></div>
      <div class="field"><label>Kontak Wali</label><input name="kontak_wali" value="{{ old('kontak_wali', $siswa->kontak_wali) }}"></div>
      <div class="field" style="grid-column:1/-1"><label>Alamat</label><textarea name="alamat">{{ old('alamat', $siswa->alamat) }}</textarea></div>
      <div class="field"><label>Alamat Orang Tua</label><input name="alamat_orangtua" value="{{ old('alamat_orangtua', $siswa->alamat_orangtua) }}"></div>
      <div class="field"><label>Alamat Wali</label><input name="alamat_wali" value="{{ old('alamat_wali', $siswa->alamat_wali) }}"></div>
    </div>
    <p><button class="btn" type="submit">Simpan</button></p>
  </form>
@endsection
