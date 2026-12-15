<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', "INVENTARI'S")</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('user/assets/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/assets/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/assets/css/meanmenu.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/assets/css/main.css') }}">
  <link rel="stylesheet" href="{{ asset('user/assets/css/responsive.css') }}">
</head>
<body>
  <div class="top-header-area" id="sticker">
    <div class="container-fluid px-lg-5">
      <div class="row align-items-center g-2">
        {{-- Kiri: Brand --}}
        <div class="col-6 col-lg-3 text-start">
          <div class="site-logo">
            <a href="{{ route('user.home') }}" class="text-decoration-none">
               <img src="{{ asset('user/assets/img/gambar.png') }}" alt="Logo INVENTARI'S" class="logo-inventaris">
            </a>
          </div>
        </div>

        {{-- Kanan: Profile & Logout di pojok kanan (urutan col-lg-3 order-lg-3 agar tetap di kanan) --}}
        <div class="col-6 col-lg-3 order-lg-3 d-flex justify-content-end">
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
              <a href="{{ route('profile.edit') }}"
                 class="btn btn-sm btn-outline-light px-3 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                Profile
              </a>

              <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold px-3">
                  Logout
                </button>
              </form>
            </div>
        </div>

        {{-- Tengah: Home, Katalog Barang, Riwayat --}}
        <div class="col-12 col-lg-6 order-lg-2 text-center">
          <nav class="main-menu d-inline-block">
            <ul class="mb-0 d-flex justify-content-center align-items-center gap-2">
              <li class="{{ request()->routeIs('user.home') ? 'current-list-item' : '' }}">
                <a href="{{ route('user.home') }}">Home</a>
              </li>
              <li class="{{ request()->routeIs('user.katalog-barang') ? 'current-list-item' : '' }}">
                <a href="{{ route('user.katalog-barang') }}">Katalog Barang</a>
              </li>
              <li class="{{ request()->routeIs('user.peminjaman.riwayat') ? 'current-list-item' : '' }}">
                <a href="{{ route('user.peminjaman.riwayat') }}">Riwayat</a>
              </li>
            </ul>
          </nav>
          <div class="mobile-menu"></div>
        </div>
      </div>
    </div>
  </div>

  @yield('content')

  <div class="footer-area mt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 col-md-6">
          <div class="footer-box about-widget">
            <h2 class="widget-title">INVENTARI'S</h2>
            <p>Sistem informasi pendataan dan peminjaman barang inventaris berbasis Laravel.</p>
          </div>
        </div>
        <div class="col-lg-6 col-md-6">
          <div class="footer-box pages">
            <h2 class="widget-title">Halaman</h2>
            <ul>
              <li><a href="{{ route('user.home') }}">Home</a></li>
              <li><a href="{{ route('user.katalog-barang') }}">Katalog Barang</a></li>
              <li><a href="{{ route('user.peminjaman.riwayat') }}">Riwayat Peminjaman</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('user/assets/js/jquery-1.11.3.min.js') }}"></script>
  <script src="{{ asset('user/assets/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('user/assets/js/jquery.meanmenu.min.js') }}"></script>
  <script src="{{ asset('user/assets/js/sticker.js') }}"></script>
  <script src="{{ asset('user/assets/js/main.js') }}"></script>
</body>
</html>