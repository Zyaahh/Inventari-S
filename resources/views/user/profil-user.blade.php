@extends('layouts.user')

@section('title', "Profile User - INVENTARI'S")

@section('content')
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>Akun Pengguna INVENTARI'S</p>
						<h1>Profile User</h1>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container my-5">
		<div class="row justify-content-center gy-4">
			{{-- Update Nama & Email ke tabel users di db_inventaris --}}
			<div class="col-lg-8">
				<div class="card shadow-sm border-0">
					<div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
						<div>
							<h5 class="mb-0 fw-bold">Informasi Profil</h5>
							<small class="text-muted">Perbarui nama atau email akun yang tersimpan di database.</small>
						</div>
						<span class="badge text-bg-warning text-dark">
							Role: {{ optional($user)->role ?? 'user' }}
						</span>
					</div>
					<div class="card-body p-4">
						@if (session('status') === 'profile-updated')
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								Data profil berhasil diperbarui.
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>
						@endif

						<form method="POST" action="{{ route('profile.update') }}">
							@csrf
							@method('PATCH')

							<div class="mb-3">
								<label for="name" class="form-label fw-semibold">Nama Lengkap</label>
								<input id="name" name="name" type="text"
									class="form-control @error('name') is-invalid @enderror"
									value="{{ old('name', optional($user)->name) }}" required autofocus>
								@error('name')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="mb-3">
								<label for="email" class="form-label fw-semibold">Alamat Email</label>
								<input id="email" name="email" type="email"
									class="form-control @error('email') is-invalid @enderror"
									value="{{ old('email', optional($user)->email) }}" required>
								@error('email')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="d-flex justify-content-between align-items-center pt-2">
								<a href="{{ route('user.home') }}" class="btn btn-outline-secondary">
									Kembali ke Home
								</a>
								<button type="submit" class="btn btn-warning text-dark fw-semibold px-4">
									Simpan Perubahan
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			{{-- Ganti Password --}}
			<div class="col-lg-8">
				<div class="card shadow-sm border-0">
					<div class="card-header bg-white py-3">
						<h5 class="mb-0 fw-bold">Ganti Password</h5>
						<small class="text-muted">Perbarui password akun secara berkala.</small>
					</div>
					<div class="card-body p-4">
						@if (session('status') === 'password-updated')
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								Password berhasil diperbarui.
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>
						@endif

						<form method="POST" action="{{ route('profile.password.update') }}">
							@csrf
							@method('PUT')

							<div class="mb-3">
								<label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
								<input id="current_password" name="current_password" type="password"
									class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
									required>
								@error('current_password', 'updatePassword')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="mb-3">
								<label for="password" class="form-label fw-semibold">Password Baru</label>
								<input id="password" name="password" type="password"
									class="form-control @error('password', 'updatePassword') is-invalid @enderror"
									required>
								@error('password', 'updatePassword')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="mb-3">
								<label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
								<input id="password_confirmation" name="password_confirmation" type="password"
									class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
									required>
								@error('password_confirmation', 'updatePassword')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="text-end pt-2">
								<button type="submit" class="btn btn-dark fw-semibold px-4">
									Update Password
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			{{-- Logout langsung dari halaman profile --}}
			<div class="col-lg-8">
				<div class="card shadow-sm border-0">
					<div class="card-body p-4 d-flex justify-content-between align-items-center">
						<div>
							<h6 class="mb-1 fw-bold">Keluar dari Sesi</h6>
							<small class="text-muted">Akhiri sesi akun yang sedang aktif.</small>
						</div>
						<form method="POST" action="{{ route('logout') }}" class="m-0">
							@csrf
							<button type="submit" class="btn btn-danger fw-semibold px-4">
								Logout
							</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection