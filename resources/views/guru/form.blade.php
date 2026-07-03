@extends('layouts.app')
@section('content')
  <div class="top">
    <h1>{{ $title }}</h1>
    <a class="btn secondary" href="{{ route('guru.index') }}">Kembali</a>
  </div>
  <form class="card" method="POST" action="{{ $guru->exists ? route('guru.update', $guru) : route('guru.store') }}">
    @csrf
    @if($guru->exists) @method('PUT') @endif
    <div class="grid">
      <div class="field"><label>NIP</label><input name="nip" value="{{ old('nip', $guru->nip) }}" required></div>
      <div class="field"><label>Nama Lengkap</label><input name="nama_lengkap" value="{{ old('nama_lengkap', $guru->nama_lengkap) }}" required></div>
      <div class="field"><label>Tempat Lahir</label><input name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"></div>
      <div class="field"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($guru->tanggal_lahir)->toDateString()) }}"></div>
      <div class="field"><label>Jenis Kelamin</label><select name="jenis_kelamin"><option value="">-</option><option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin)==='L')>L</option><option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin)==='P')>P</option></select></div>
      <div class="field"><label>Kontak</label><input name="kontak" value="{{ old('kontak', $guru->kontak) }}"></div>
      <div class="field"><label>Status</label><select name="status_master">@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status_master', $guru->status_master)===$status)>{{ str_replace('_', ' ', $status) }}</option>@endforeach</select></div>
      <div class="field"><label>Tanggal Efektif Status</label><input type="date" name="status_effective_date" value="{{ old('status_effective_date', optional($guru->status_effective_date)->toDateString()) }}"></div>
      <div class="field"><label>URL Foto</label><input name="photo" value="{{ old('photo', $guru->photo) }}"></div>
      <div class="field"><label>Alasan Status</label><input name="status_reason" value="{{ old('status_reason', $guru->status_reason) }}"></div>
      <div class="field" style="grid-column:1/-1"><label>Alamat</label><textarea name="alamat">{{ old('alamat', $guru->alamat) }}</textarea></div>
    </div>
    <p><button class="btn" type="submit">Simpan</button></p>
  </form>
@endsection
