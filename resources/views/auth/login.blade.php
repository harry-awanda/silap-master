<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login SILAP Master</title>
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}">
</head>
<body class="bg-light">
  <div class="container-xxl d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="card" style="width:420px;max-width:100%">
      <div class="card-body p-4">
        <h4 class="mb-1">SILAP Master</h4>
        <p class="text-muted mb-4">Masuk untuk mengelola biodata guru dan siswa.</p>
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}">
          @csrf
          <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
          <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
          <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
          <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
