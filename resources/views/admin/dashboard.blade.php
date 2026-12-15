
@extends('layouts.admin')

@section('title', 'Dashboard - INVENTARI\'S')
@section('page-title', 'Dashboard')

@section('content')

    {{-- KARTU STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Stok Barang</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalBarang }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Menunggu Persetujuan</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $barangMenungguPersetujuan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Sedang Dipinjam</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $barangSedangDipinjam }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Barang Tersedia</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $barangTersedia }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- DATA PENGAJUAN TERBARU --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">
                Ringkasan Daftar Pengajuan Peminjaman
            </h6>

            <a href="{{ route('admin.peminjaman.index') }}"
               class="btn btn-sm btn-primary">
                Lihat Daftar
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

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
                        @forelse ($pengajuanTerbaru as $item)

                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->nama_peminjam }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $item->user?->email ?? 'Akun tidak diketahui' }}
                                    </div>
                                </td>

                                <td>
                                    @if ($item->barang)
                                        <div class="fw-semibold">
                                            {{ $item->barang->nama_barang }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $item->barang->kode_barang }}
                                        </div>
                                    @else
                                        <span class="text-muted">
                                            Barang tidak ditemukan
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ $item->jumlah }}
                                </td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $item->keperluan }}
                                </td>

                                <td class="text-center">
                                    @if ($item->status === 'Menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($item->status === 'Disetujui')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @elseif ($item->status === 'Ditolak')
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @elseif ($item->status === 'Menunggu Konfirmasi Pengembalian')
                                        <span class="badge bg-info text-dark">
                                            Menunggu Konfirmasi Pengembalian
                                        </span>
                                    @elseif ($item->status === 'Sudah Dikembalikan')
                                        <span class="badge bg-secondary">
                                            Sudah Dikembalikan
                                        </span>
                                    @else
                                        <span class="badge bg-light text-dark">
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data pengajuan peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
