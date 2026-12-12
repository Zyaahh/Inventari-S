@extends('layouts.admin')

@php($isEdit = isset($barang) && $barang->exists)

@section('title', ($isEdit ? 'Edit Barang' : 'Tambah Barang') . ' - INVENTARI\'S')
@section('page-title', $isEdit ? 'Edit Data Barang' : 'Tambah Data Barang')

@section('content')
<div class="card shadow-sm">
  <div class="card-header bg-white py-3">
    <h6 class="mb-0 fw-semibold">{{ $isEdit ? 'Form Edit Barang' : 'Form Tambah Barang' }}</h6>
  </div>
  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Periksa kembali inputan kamu:</strong>
        <ul class="mb-0 mt-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    @endif

    <form action="{{ $isEdit ? route('admin.barang.update', $barang) : route('admin.barang.store') }}"
          method="POST"
          enctype="multipart/form-data">
      @csrf
      @if ($isEdit)
        @method('PUT')
      @endif

      <div class="mb-3">
        <label for="kode_barang" class="form-label fw-semibold">Kode Barang</label>
        <input type="text"
               id="kode_barang"
               name="kode_barang"
               class="form-control @error('kode_barang') is-invalid @enderror"
               value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
               placeholder="Contoh: INV-008"
               {{ $isEdit ? 'disabled' : 'required' }}>
        @if ($isEdit)
          <div class="form-text">Kode barang bersifat tetap dan tidak dapat diubah.</div>
        @endif
        @error('kode_barang')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
        <input type="text"
               id="nama_barang"
               name="nama_barang"
               class="form-control @error('nama_barang') is-invalid @enderror"
               value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
               placeholder="Contoh: Printer Laserjet"
               required>
        @error('nama_barang')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="kategori" class="form-label fw-semibold">Kategori</label>
        <input type="text"
               id="kategori"
               name="kategori"
               class="form-control @error('kategori') is-invalid @enderror"
               value="{{ old('kategori', $barang->kategori ?? '') }}"
               placeholder="Contoh: Elektronik"
               required>
        @error('kategori')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="stok" class="form-label fw-semibold">Stok</label>
        <input type="number"
               min="0"
               id="stok"
               name="stok"
               class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $barang->stok ?? 0) }}"
               required>
        @error('stok')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label for="gambar" class="form-label fw-semibold">Gambar Barang (Opsional, maks. 2 MB)</label>
        @if ($isEdit && !empty($barang->gambar))
          <div class="mb-2">
            <img src="{{ asset('storage/' . $barang->gambar) }}"
                 alt="{{ $barang->nama_barang }}"
                 class="rounded border object-fit-cover"
                 style="width: 90px; height: 90px;">
            <div class="form-text">Gambar saat ini. Pilih file baru jika ingin mengganti.</div>
          </div>
        @endif
        <input type="file"
               id="gambar"
               name="gambar"
               accept=".jpg,.jpeg,.png,.webp"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex gap-2">
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary btn-sm">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="submit" class="btn btn-primary btn-sm">
          <i class="bi bi-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' }}
        </button>
      </div>
    </form>
  </div>
</div>
@endsection