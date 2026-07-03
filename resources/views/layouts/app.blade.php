<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'SILAP Master' }}</title>
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}">
  <style>
    body{background:#f5f5f9}.layout-menu{width:260px}.content-wrapper{min-height:100vh}.master-shell{display:flex;min-height:100vh}.master-menu{width:260px;background:#fff;border-right:1px solid #e7e7ef;padding:1.25rem}.master-main{flex:1;padding:1.5rem}.menu-link{display:flex;align-items:center;gap:.65rem;color:#566a7f;text-decoration:none;border-radius:.375rem;padding:.7rem .9rem;margin:.2rem 0}.menu-link.active,.menu-link:hover{background:#f0f2ff;color:#696cff}.table td,.table th{vertical-align:middle}.toolbar{display:flex;gap:.75rem;flex-wrap:wrap;align-items:center}.toolbar form{display:flex;gap:.5rem;flex-wrap:wrap;align-items:center}.avatar-preview{width:46px;height:46px;border-radius:50%;object-fit:cover;background:#eceef1}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}@media(max-width:900px){.master-shell{display:block}.master-menu{width:auto}.form-grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="master-shell">
    <aside class="master-menu">
      <div class="app-brand mb-4">
        <span class="app-brand-text fw-bold fs-4">SILAP Master</span>
      </div>
      <nav>
        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bx bx-home"></i> Dashboard</a>
        <a class="menu-link {{ request()->routeIs('guru.*') ? 'active' : '' }}" href="{{ route('guru.index') }}"><i class="bx bx-id-card"></i> Data Guru</a>
        <a class="menu-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}"><i class="bx bx-user"></i> Data Siswa</a>
      </nav>
      <form class="mt-4" method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary w-100" type="submit"><i class="bx bx-log-out me-1"></i> Logout</button></form>
    </aside>
    <main class="master-main">
      @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="alert alert-danger"><strong>Periksa input:</strong> {{ $errors->first() }}</div>@endif
      @yield('content')
    </main>
  </div>
</body>
</html>
