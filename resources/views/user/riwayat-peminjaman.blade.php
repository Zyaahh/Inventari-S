@extends('layouts.user')

@section('title', "Riwayat Peminjaman - INVENTARI'S")

@section('content')
  <div class="breadcrumb-section breadcrumb-bg" style="padding: 85px 0;">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2 text-center">
          <div class="breadcrumb-text">
            <h1>Riwayat Peminjaman</h1>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="cart-section mt-5 mb-5">
    <div class="container">
      <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('user.peminjaman.create') }}" class="boxed-btn">+ Ajukan Peminjaman</a>
      </div>

      @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
      @endif

      @if (session('error'))
        <div class="alert alert-danger mt-3 mb-3">{{ session('error') }}</div>
      @endif

      <div class="cart-table-wrap">
        <table class="cart-table">
          <thead class="cart-table-head">
            <tr class="table-head-row">
              <th>No</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Jumlah</th>
              <th>Status</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($riwayatPeminjaman as $item)
              <tr class="table-body-row">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ ucfirst($item->status ?? 'Terkirim') }}</td>
                <td>{{ optional($item->created_at)->format('d-m-Y H:i') }}</td>
              </tr>
            @empty
              <tr class="table-body-row">
                <td colspan="6" class="text-center py-4">Belum ada riwayat peminjaman.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection