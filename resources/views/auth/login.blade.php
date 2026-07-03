@extends('auth.master')
@section('content')
<div class="card">
  <div class="card-body">
    <div class="app-brand justify-content-center mb-3">
      <a href="#" class="app-brand-link gap-2">
        <span class="app-brand-text demo text-uppercase fw-bolder">SILAP Master</span>
      </a>
    </div>
    <h4 class="mb-2">Data Master Guru dan Siswa</h4>
    <p class="mb-4 text-muted">Masuk untuk mengelola biodata dan lifecycle master.</p>

    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form class="mb-3" action="{{ route('login.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email"
          placeholder="admin@silap-master.local" value="{{ old('email') }}" autofocus required />
      </div>
      <div class="mb-3 form-password-toggle">
        <div class="d-flex justify-content-between">
          <label class="form-label" for="password">Password</label>
        </div>
        <div class="input-group input-group-merge">
          <input type="password" id="password" class="form-control" name="password"
            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
          <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
        </div>
      </div>
      <div class="mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember">Remember me</label>
        </div>
      </div>
      <div class="mb-3">
        <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
      </div>
    </form>
  </div>
</div>
@endsection
