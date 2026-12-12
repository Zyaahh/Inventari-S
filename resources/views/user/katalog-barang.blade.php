@extends('layouts.user')

@section('title', "Katalog Barang - INVENTARI'S")

@section('content')
  <div class="breadcrumb-section breadcrumb-bg" style="padding: 85px 0;">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2 text-center">
          <div class="breadcrumb-text">

            <h1>Katalog Barang</h1>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="product-section mt-5 mb-5">
    <div class="container py-4 py-md-5">
     <div class="row g-4">
        @forelse ($barangs as $barang)
          <div class="col-lg-4 col-md-6 text-center mb-4 d-flex">
            <div class="single-product-item w-100 d-flex flex-column justify-content-between">
              <div>
                <div class="product-image d-flex align-items-center justify-content-center bg-light rounded"
                     style="height: 250px; width: 100%; overflow: hidden;">
                  @if ($barang->gambar)
                    <img src="{{ asset('storage/' . $barang->gambar) }}"
                         alt="{{ $barang->nama_barang }}"
                         style="width: 100%; height: 100%;">
                  @else
                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted border rounded">
                      <i class="fas fa-box-open fa-2x mb-2"></i>
                      <span class="small">Belum ada foto</span>
                    </div>
                  @endif
                </div>
                <h3 class="mt-3">{{ $barang->nama_barang }}</h3>
                <p class="product-price">
                  <span>{{ $barang->kode_barang }} | {{ $barang->kategori }}</span>
                  Stok: {{ $barang->stok }}
                </p>
              </div>

              <div class="mt-2">
                @if ($barang->stok > 0)
                  <a href="{{ route('user.peminjaman.create', ['barang_id' => $barang->id]) }}" class="cart-btn">
                    Pinjam
                  </a>
                @else
                  <span class="badge bg-warning p-2">Sedang Dipinjam</span>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center text-muted">Data barang tidak ditemukan.</div>
        @endforelse
      </div>
    </div>
  </div>
@endsection