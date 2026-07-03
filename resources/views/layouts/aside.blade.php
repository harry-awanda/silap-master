<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo"></span>
      <span class="app-brand-text demo menu-text fw-bold ms-2">SILAP Master</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto" aria-label="Toggle sidebar">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  @php
    $rs = fn(...$names) => request()->routeIs(...$names);
  @endphp

  <ul class="menu-inner py-1">
    <li class="menu-item {{ $rs('dashboard') ? 'active' : '' }}">
      <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Dashboard</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Data Master</span>
    </li>

    <li class="menu-item {{ $rs('guru.*') ? 'active' : '' }}">
      <a href="{{ route('guru.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-id-card"></i>
        <div class="text-truncate">Guru</div>
      </a>
    </li>

    <li class="menu-item {{ $rs('siswa.*') ? 'active' : '' }}">
      <a href="{{ route('siswa.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-user"></i>
        <div class="text-truncate">Siswa</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Integrasi</span>
    </li>

    <li class="menu-item">
      <a href="{{ url('/api/v1/health') }}" class="menu-link" target="_blank" rel="noopener">
        <i class="menu-icon tf-icons bx bx-rss"></i>
        <div class="text-truncate">API Health</div>
      </a>
    </li>
  </ul>
</aside>
<!-- / Menu -->
