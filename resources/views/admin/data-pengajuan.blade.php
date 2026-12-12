@extends('layouts.admin')

@section('title', 'Data Pengajuan')
@section('page-title', 'Data Pengajuan Peminjaman')
@section('badge-text', 'Admin')

@section('content')
<div class="bg-white p-4 p-md-5 shadow-sm" style="border-radius: 18px;">
  <div class="d-flex justify-content-between align-items-start mb-4">
    <div>
      <h4 class="fw-bold mb-1">Daftar Pengajuan Peminjaman</h4>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
      <thead class="table-light text-center">
        <tr>
          <th style="width: 60px;">No</th>
          <th>Nama Peminjam</th>
          <th>Barang</th>
          <th>Jumlah</th>
          <th>Tanggal Pinjam</th>
          <th>Keperluan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pengajuans as $item)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_peminjam }}</td>
            <td>
              @if ($item->barang)
                <div class="fw-semibold">{{ $item->barang->nama_barang }}</div>
                <div class="text-muted small">{{ $item->barang->kode_barang }}</div>
              @else
                <span class="text-muted">Barang tidak ditemukan</span>
              @endif
            </td>
            <td>{{ $item->jumlah }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('Y-m-d') }}</td>
            <td>{{ $item->keperluan }}</td>
            <td>
              <span class="badge bg-info text-dark">Tercatat</span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-muted py-4">Belum ada data pengajuan peminjaman.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection