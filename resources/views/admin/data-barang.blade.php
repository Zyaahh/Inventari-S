@extends('layouts.admin')

@section('title', 'Data Barang - INVENTARI\'S')
@section('page-title', 'Data Inventaris Barang')

@section('content')
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="{{ route('admin.barang.index') }}" method="GET" class="d-flex gap-2">
      <input type="text"
             name="q"
             value="{{ $q ?? request('q') }}"
             class="form-control form-control-sm"
             style="width: 260px;"
             placeholder="Cari kode, nama, atau kategori...">
      <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-search"></i> Cari
      </button>
      @if (!empty($q ?? request('q')))
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary btn-sm">
          Reset
        </a>
      @endif
    </form>

    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg"></i> Tambah Barang
    </a>
  </div>

  <div class="card shadow-sm">
    <div class="card-header bg-white py-3">
      <h6 class="mb-0 fw-semibold">Daftar Inventaris Barang</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="text-center" style="width: 60px;">No</th>
              <th class="text-center" style="width: 85px;">Gambar</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th class="text-center" style="width: 90px;">Stok</th>
              <th class="text-center" style="width: 120px;">Status</th>
              <th class="text-center" style="width: 170px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($barangs as $item)
              <tr>
                <td class="text-center">{{ $barangs->firstItem() + $loop->index }}</td>
                <td class="text-center">
                  @if ($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}"
                         alt="{{ $item->nama_barang }}"
                         class="rounded object-fit-cover"
                         style="width: 48px; height: 48px;">
                  @else
                    <span class="text-muted small">-</span>
                  @endif
                </td>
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
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <a href="{{ route('admin.barang.edit', $item) }}" class="btn btn-secondary btn-sm">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.barang.destroy', $item) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus barang {{ $item->nama_barang }}?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-4 text-muted">
                  @if (!empty($q ?? request('q')))
                    Tidak ada barang yang cocok dengan kata kunci "{{ $q ?? request('q') }}".
                  @else
                    Belum ada data barang.
                  @endif
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($barangs->hasPages())
        <div class="mt-3 d-flex justify-content-end">
          {{ $barangs->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection