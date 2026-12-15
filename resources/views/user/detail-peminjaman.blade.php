@extends('layouts.user')

@section('title', "Detail Peminjaman - INVENTARI'S")

@section('content')
<div class="breadcrumb-section breadcrumb-bg" style="padding: 85px 0;">
    <div class="container text-center">
        <h1>Detail Peminjaman</h1>
        <p>Informasi lengkap pengajuan peminjaman barang.</p>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="mb-4">Informasi Peminjaman</h4>

            <table class="table table-bordered">
                <tr>
                    <th width="35%">Nama Peminjam</th>
                    <td>{{ $pengajuan->nama_peminjam }}</td>
                </tr>
                <tr>
                    <th>Kode Barang</th>
                    <td>{{ $pengajuan->barang->kode_barang ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $pengajuan->barang->nama_barang ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>{{ $pengajuan->jumlah }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td>
                        {{ $pengajuan->tanggal_pinjam
                            ? $pengajuan->tanggal_pinjam->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Kembali</th>
                    <td>
                        {{ $pengajuan->tanggal_kembali
                            ? $pengajuan->tanggal_kembali->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>
                <tr>
                    <th>Keperluan</th>
                    <td>{{ $pengajuan->keperluan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-success">
                            {{ $pengajuan->status }}
                        </span>
                    </td>
                </tr>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('user.peminjaman.riwayat') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <form action="{{ route('user.peminjaman.selesai', $pengajuan->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin peminjaman ini sudah selesai?')">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        Selesai
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection