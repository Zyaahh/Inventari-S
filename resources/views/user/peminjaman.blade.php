@extends('layouts.user')

@section('title', "Form Peminjaman - INVENTARI'S")

@section('content')
  <div class="breadcrumb-section breadcrumb-bg" style="padding: 85px 0;">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2 text-center">
          <div class="breadcrumb-text">
            <h1>Form Peminjaman Barang</h1>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container mt-5 mb-5">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <form action="{{ route('user.peminjaman.store') }}" method="POST">
              @csrf

                @if (session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                  <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                  <div class="alert alert-danger">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

              <div class="mb-3">
                <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                <input type="text"
                       name="nama_peminjam"
                       id="nama_peminjam"
                       value="{{ old('nama_peminjam') }}"
                       class="form-control @error('nama_peminjam') is-invalid @enderror"
                       placeholder="Masukkan nama peminjam"
                       required>
              </div>

              <div class="mb-3">
                <label for="barang_id" class="form-label">Pilih Barang</label>
                <select name="barang_id"
                        id="barang_id"
                        class="form-control @error('barang_id') is-invalid @enderror"
                        required>
                  <option value="">-- Pilih Barang --</option>
                  @foreach ($barangs as $barang)
                    <option value="{{ $barang->id }}"
                            @selected(($selectedBarangId ?? old('barang_id')) == $barang->id)
                            @disabled($barang->stok < 1)>
                      {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="jumlah" class="form-label">Jumlah Pinjam</label>
                  <input type="number"
                         name="jumlah"
                         id="jumlah"
                         min="1"
                         value="{{ old('jumlah', 1) }}"
                         class="form-control @error('jumlah') is-invalid @enderror"
                         required>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                  <input type="date"
                         name="tanggal_pinjam"
                         id="tanggal_pinjam"
                         value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                         class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                         required>
                </div>
              </div>

              <div class="mb-3">
                <label for="keperluan" class="form-label">Keperluan</label>
                <textarea name="keperluan"
                          id="keperluan"
                          rows="3"
                          class="form-control @error('keperluan') is-invalid @enderror"
                          placeholder="Tuliskan keperluan peminjaman barang"
                          required>{{ old('keperluan') }}</textarea>
              </div>

              <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-outline-success rounded-pill px-4 py-2">Submit</button>
                <a href="{{ route('user.katalog-barang') }}" class="btn btn-outline-warning rounded-pill px-4 py-2">Kembali</a>

              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection