<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    // POV ADMIN
    public function index()
{
    $pengajuans = Pengajuan::with('barang')->latest()->get();

    return view('admin.data-pengajuan', compact('pengajuans'));
}

// pov user
    public function homeUser()
    {
        $barangs = Barang::latest()->take(3)->get();

        return view('user.home', compact('barangs'));
    }

    public function katalogUser(Request $request)
    {
        $query = Barang::query()->orderBy('id', 'asc');;

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_barang', 'like', "%{$q}%")
                    ->orWhere('nama_barang', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        $barangs = $query->get();

        return view('user.katalog-barang', compact('barangs'));
    }

    public function createUser(Request $request)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $selectedBarangId = old('barang_id', $request->query('barang_id'));

        return view('user.peminjaman', compact('barangs', 'selectedBarangId'));
    }

  public function storeUser(Request $request)
{
    $data = $request->validate([
        'nama_peminjam'  => ['required', 'string', 'max:255'],
        'barang_id'      => ['required', 'exists:barang,id'],
        'jumlah'         => ['required', 'integer', 'min:1'],
        'tanggal_pinjam' => ['required', 'date'],
        'keperluan'      => ['required', 'string', 'max:500'],
    ]);

    try {
        DB::transaction(function () use ($data) {
            // 1. Ambil data barang yang dipilih user
            $barang = Barang::lockForUpdate()->findOrFail($data['barang_id']);

            // 2. Cek apakah stok cukup
            if ($data['jumlah'] > $barang->stok) {
                throw new \RuntimeException('Jumlah pinjam melebihi stok barang yang tersedia (' . $barang->stok . ').');
            }

            // 3. Simpan pengajuan ke tabel peminjaman
            Pengajuan::create([
                'barang_id'      => $barang->id,
                'nama_peminjam'  => $data['nama_peminjam'],
                'jumlah'         => $data['jumlah'],
                'tanggal_pinjam' => now(),
                'keperluan'      => $data['keperluan'],
                'status'         => 'Terkirim',
            ]);

            // 4. Kurangi kolom `stok` di tabel `barang` sebesar `jumlah` yang dipinjam
            $barang->decrement('stok', $data['jumlah']);
        });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('user.peminjaman.riwayat')
            ->with('success', 'Peminjaman Barang berhasil terkirim');
    }
    public function riwayatUser()
    {
        $riwayatPeminjaman = Pengajuan::with('barang')->latest()->get();

        return view('user.riwayat-peminjaman', compact('riwayatPeminjaman'));
    }
}