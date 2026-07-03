@extends('layouts.app')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="mb-0">Dashboard</h4></div>
  <div class="row g-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Total Guru</small><h3>{{ $guruTotal }}</h3><span class="badge bg-label-primary">Aktif {{ $guruAktif }}</span> <span class="badge bg-label-secondary">Nonaktif {{ $guruNonaktif }}</span></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Total Siswa</small><h3>{{ $siswaTotal }}</h3><span class="badge bg-label-primary">Aktif {{ $siswaAktif }}</span> <span class="badge bg-label-secondary">Nonaktif {{ $siswaNonaktif }}</span></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">API</small><h5 class="mb-2">/api/v1</h5><span class="badge bg-label-success">Bearer Token</span></div></div></div>
  </div>
@endsection
