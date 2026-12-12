<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 - Akses Ditolak | INVENTARI'S</title>
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
</head>

<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
  <div class="text-center p-4" style="max-width: 460px;">
    <div class="display-3 fw-bold text-danger mb-2">403</div>
    <h1 class="h4 fw-semibold mb-2">Akses Ditolak</h1>
    <p class="text-muted mb-4">
      {{ $exception->getMessage() ?: 'Halaman ini khusus untuk admin.' }}
    </p>
    <a href="{{ route('user.home') }}" class="btn btn-primary px-4">
      Kembali ke Halaman User
    </a>
  </div>
</body>

</html>