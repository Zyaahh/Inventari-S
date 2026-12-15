
@extends('layouts.admin')

@section('title', 'Data Pengajuan')
@section('page-title', 'Data Pengajuan Peminjaman')
@section('badge-text', 'Admin')

@section('content')
<div class="bg-white p-4 p-md-5 shadow-sm" style="border-radius: 18px;">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Daftar Pengajuan Peminjaman</h4>
        <p class="text-muted mb-0">Kelola pengajuan peminjaman barang.</p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">

            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengajuans as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>
                            <div class="fw-semibold">
                                {{ $item->nama_peminjam }}
                            </div>
                            <div class="text-muted small">
                                {{ $item->user?->email ?? 'Akun lama / tidak diketahui' }}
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
                                <span class="text-muted">Barang tidak ditemukan</span>
                            @endif
                        </td>

                        <td class="text-center">{{ $item->jumlah }}</td>

                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                        </td>

                        <td class="text-center">
                            @if ($item->tanggal_kembali)
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                            @else
                                <span class="text-muted">Belum dikembalikan</span>
                            @endif
                        </td>

                        <td>{{ $item->keperluan }}</td>

                        <td class="text-center">
                            @if ($item->status === 'Menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($item->status === 'Disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif ($item->status === 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @elseif ($item->status === 'Menunggu Konfirmasi Pengembalian')
                                <span class="badge bg-info text-dark">Menunggu Konfirmasi Pengembalian</span>
                            @elseif ($item->status === 'Sudah Dikembalikan')
                                <span class="badge bg-secondary">Sudah Dikembalikan</span>
                            @else
                                <span class="badge bg-light text-dark">{{ $item->status }}</span>
                            @endif
                        </td>
                         
                      <td class="text-center">
                          @if ($item->status === 'Menunggu')

                              <div class="d-flex justify-content-center gap-2">
                                  <form action="{{ route('admin.peminjaman.setujui', $item->id) }}" method="POST">
                                      @csrf
                                      <button type="submit" class="btn btn-sm btn-success">
                                          Setujui
                                      </button>
                                  </form>

                                  <form action="{{ route('admin.peminjaman.tolak', $item->id) }}" method="POST">
                                      @csrf
                                      <button type="submit" class="btn btn-sm btn-danger">
                                          Tolak
                                      </button>
                                  </form>
                              </div>

                          @elseif ($item->status === 'Menunggu Konfirmasi Pengembalian')

                              <form action="{{ route('admin.peminjaman.konfirmasi-pengembalian', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin barang sudah dikembalikan?')">
                                  @csrf
                                  <button type="submit" class="btn btn-sm btn-success">
                                      Konfirmasi Pengembalian
                                  </button>
                              </form>

                          @elseif ($item->status === 'Sudah Dikembalikan')

                              <span class="badge bg-success">Sudah Dikembalikan</span>

                          @else

                              <span class="text-muted">-</span>

                          @endif
                      </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data pengajuan peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
