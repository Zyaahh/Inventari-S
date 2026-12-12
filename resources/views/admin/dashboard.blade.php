@extends('layouts.admin')

@section('title', 'Dashboard - INVENTARI\'S')
@section('page-title', 'Dashboard')

@section('content')
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="text-muted small">Total Barang</div>
          <h3 class="fw-bold mb-0 mt-1">{{ $totalBarang }}</h3>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="text-muted small">Sedang Dipinjam</div>
          <h3 class="fw-bold mb-0 mt-1">{{ $barangSedangDipinjam }}</h3>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="text-muted small">Tersedia</div>
          <h3 class="fw-bold mb-0 mt-1">{{ $barangTersedia }}</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h6 class="mb-0 fw-semibold">Ringkasan Terbaru Barang</h6>
      <a href="{{ route('admin.barang.index') }}" class="btn btn-sm btn-primary">
        Lihat Data Barang
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width: 60px;">No</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th class="text-center" style="width: 90px;">Stok</th>
              <th class="text-center" style="width: 120px;">Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($barangTerbaru as $item)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="fw-semibold">{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori }}</td>
                <td class="text-center">{{ $item->stok }}</td>
                <td class="text-center">
                  @if ($item->stok > 0)
                    <span class="badge bg-success">Tersedia</span>
                  @else
                    <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-3">
                  Belum ada data barang di database.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection