<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'SILAP Master' }}</title>
  <style>
    body{margin:0;font-family:Inter,Arial,sans-serif;background:#f5f5f9;color:#384551}.layout{display:grid;grid-template-columns:260px 1fr;min-height:100vh}.aside{background:#fff;border-right:1px solid #e6e6ef;padding:24px}.brand{font-weight:700;font-size:20px;margin-bottom:24px}.nav a{display:block;color:#566a7f;text-decoration:none;padding:10px 12px;border-radius:8px;margin-bottom:6px}.nav a.active,.nav a:hover{background:#eef2ff;color:#4f46e5}.main{padding:28px}.top{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}.card{background:#fff;border:1px solid #e6e6ef;border-radius:8px;box-shadow:0 2px 6px rgba(67,89,113,.08);padding:20px}.btn{display:inline-flex;align-items:center;border:0;border-radius:6px;padding:9px 12px;text-decoration:none;background:#696cff;color:#fff;cursor:pointer}.btn.secondary{background:#8592a3}.btn.danger{background:#ff3e1d}.table{width:100%;border-collapse:collapse}.table th,.table td{border-bottom:1px solid #eceef1;padding:12px;text-align:left}.badge{display:inline-block;border-radius:999px;background:#eef2ff;color:#4f46e5;padding:4px 9px;font-size:12px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.field label{display:block;font-size:13px;color:#697a8d;margin-bottom:6px}.field input,.field select,.field textarea{width:100%;box-sizing:border-box;border:1px solid #d9dee3;border-radius:6px;padding:9px}.actions{display:flex;gap:8px}.alert{background:#e8fadf;color:#2b7a0b;border-radius:8px;padding:10px 12px;margin-bottom:16px}@media(max-width:800px){.layout{grid-template-columns:1fr}.aside{border-right:0;border-bottom:1px solid #e6e6ef}.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="layout">
    <aside class="aside">
      <div class="brand">SILAP Master</div>
      <nav class="nav">
        <a class="{{ request()->routeIs('guru.*') ? 'active' : '' }}" href="{{ route('guru.index') }}">Data Guru</a>
        <a class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Data Siswa</a>
      </nav>
    </aside>
    <main class="main">
      @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
      @yield('content')
    </main>
  </div>
</body>
</html>
