@extends('layouts.admin')

@section('title', 'Profil')
@section('page-title', 'Profil')
@section('badge-text', 'Admin')

@section('content')
<div class="row g-4">
  <div class="col-12 col-lg-4">
    <div class="card">
      <div class="d-flex align-items-center gap-3">
        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
             style="width: 56px; height: 56px; background-color: var(--brand-lime-translucent); color: var(--brand-forest-medium);">
          <i class="bi bi-person fs-2"></i>
        </div>
        <div class="min-w-0">
          <h5 class="mb-1 text-truncate">{{ $user->name ?? 'Admin' }}</h5>
          <p class="mb-1 small" style="color: var(--text-muted-green);">{{ $user->role ?? 'Administrator' }}</p>
          <p class="mb-0 small text-truncate">{{ $user->email ?? 'admin@inventaris.local' }}</p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Edit Profil</h5>
      </div>

      <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label fw-semibold">Nama</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror"
                 id="name" name="name" value="{{ old('name', $user->name ?? '') }}"
                 placeholder="Masukkan Nama">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror"
                 id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                 placeholder="Masukkan Email">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label for="role" class="form-label fw-semibold">Role</label>
          <input type="text" class="form-control bg-light"
                 id="role" value="{{ $user->role ?? 'Administrator' }}"
                 readonly disabled>
        </div>

        <div class="d-flex justify-content-end gap-2">
          <a href="{{ url('/admin/dashboard') }}" class="btn btn-light border">Kembali</a>
          <button type="submit" class="btn text-white fw-semibold"
                  style="background-color: var(--brand-forest-medium);">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection