@extends('layouts.user')

@section('title', "Profil Akun - INVENTARI'S")

@section('content')
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>Kelola Akun Pengguna</p>
						<h1>Profil Saya</h1>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container my-5">
		<div class="row justify-content-center gy-4">
			{{-- Informasi Profil (Nama & Email -> tabel users di db_inventaris) --}}
			<div class="col-lg-8">
				<div class="card shadow-sm border-0">
					<div class="card-header bg-white py-3">
						<h5 class="mb-0 fw-bold">Informasi Profil</h5>
						<small class="text-muted">Perbarui nama dan alamat email akun kamu.</small>
					</div>
					<div class="card-body p-4">
						@if (session('status') === 'profile-updated')
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								Profil berhasil diperbarui.
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>
						@endif

						<form method="post" action="{{ route('profile.update') }}">
							@csrf
							@method('patch')

							<div class="mb-3">
								<label for="name" class="form-label fw-semibold">Nama</label>
								<input id="name" name="name" type="text"
									class="form-control @error('name') is-invalid @enderror"
									value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
								@error('name')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="mb-3">
								<label for="email" class="form-label fw-semibold">Email</label>
								<input id="email" name="email" type="email"
									class="form-control @error('email') is-invalid @enderror"
									value="{{ old('email', $user->email) }}" required autocomplete="username">
								@error('email')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="d-flex align-items-center justify-content-between pt-2">
								<span class="badge text-bg-light border text-dark">
									Role: {{ $user->role ?? 'user' }}
								</span>
								<button type="submit" class="btn btn-warning text-dark fw-semibold px-4">
									Simpan Profil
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
						<h5 class="mb-0 fw-bold">Perbarui Password</h5>
						<small class="text-muted">Gunakan password yang kuat agar akun tetap aman.</small>
					</div>
					<div class="card-body p-4">
						@if (session('status') === 'password-updated')
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								Password berhasil diperbarui.
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>
						@endif

						<form method="post" action="{{ route('password.update') }}">
							@csrf
							@method('put')

							<div class="mb-3">
								<label for="update_password_current_password" class="form-label fw-semibold">Password Saat Ini</label>
								<input id="update_password_current_password" name="current_password" type="password"
									class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
									autocomplete="current-password">
								@error('current_password', 'updatePassword')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="mb-3">
								<label for="update_password_password" class="form-label fw-semibold">Password Baru</label>
								<input id="update_password_password" name="password" type="password"
									class="form-control @error('password', 'updatePassword') is-invalid @enderror"
									autocomplete="new-password">
								@error('password', 'updatePassword')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="mb-3">
								<label for="update_password_password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
								<input id="update_password_password_confirmation" name="password_confirmation" type="password"
									class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
									autocomplete="new-password">
								@error('password_confirmation', 'updatePassword')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="text-end pt-2">
								<button type="submit" class="btn btn-dark fw-semibold px-4">
									Simpan Password
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			{{-- Hapus Akun --}}
			<div class="col-lg-8">
				<div class="card shadow-sm border-0">
					<div class="card-header bg-white py-3">
						<h5 class="mb-0 fw-bold text-danger">Hapus Akun</h5>
						<small class="text-muted">Setelah akun dihapus, seluruh data akun akan hilang secara permanen.</small>
					</div>
					<div class="card-body p-4">
						<form method="post" action="{{ route('profile.destroy') }}">
							@csrf
							@method('delete')

							<div class="mb-3">
								<label for="delete_account_password" class="form-label fw-semibold">Masukkan Password untuk Konfirmasi</label>
								<input id="delete_account_password" name="password" type="password"
									class="form-control @error('password', 'userDeletion') is-invalid @enderror"
									placeholder="Password" required>
								@error('password', 'userDeletion')
									<div class="invalid-feedback">{{ $message }}</div>
								@enderror
							</div>

							<div class="text-end">
								<button type="submit" class="btn btn-danger fw-semibold px-4">
									Hapus Akun
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection