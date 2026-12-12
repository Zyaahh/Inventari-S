<div class="sidebar-wrapper" id="sidebar">
  <!-- Brand Logo / Identity -->
  <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
    <span>INVENTARI'S</span>
  </a>

  <!-- Navigation Menu -->
  <div class="flex-grow-1 overflow-y-auto">
    <!-- Group: Menu -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Menu</div>

      <!-- dashboard -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.dashboard') }}"
            class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            id="menu-overview" title="Dashboard">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
          </a>
        </li>
      </ul>

      <!-- pendataan barang -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.barang.index') }}"
            class="sidebar-menu-link {{ request()->routeIs('barang.*') ? 'active' : '' }}"
            id="menu-barang" title="Pendataan Barang">
            <i class="bi bi-box-seam"></i>
            <span>Pendataan Barang</span>
          </a>
        </li>
      </ul>

      <!-- daftar peminjaman -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.peminjaman.index') }}"
            class="sidebar-menu-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}"
            id="menu-peminjaman" title="Daftar Pengajuan">
            <i class="bi bi-send-check-fill"></i>
            <span>Daftar Pengajuan</span>
          </a>
        </li>
      </ul>

      <!-- Profil -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.profile') }}"
            class="sidebar-menu-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}"
            id="menu-profile" title="Profil">
            <i class="bi bi-person"></i>
            <span>Profil</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>