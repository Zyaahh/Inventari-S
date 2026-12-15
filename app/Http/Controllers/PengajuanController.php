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
        $pengajuans = Pengajuan::with('barang', 'user')
            ->latest()
            ->get();

        return view('admin.data-pengajuan', compact('pengajuans'));
    }

    // POV USER
    public function homeUser()
    {
        $barangs = Barang::latest()->take(3)->get();

        return view('user.home', compact('barangs'));
    }

    public function katalogUser(Request $request)
    {
        $query = Barang::query()->orderBy('id', 'asc');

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

        $selectedBarangId = old(
            'barang_id',
            $request->query('barang_id')
        );

        return view('user.peminjaman', compact(
            'barangs',
            'selectedBarangId'
        ));
    }

    // MENYIMPAN PENGAJUAN PEMINJAMAN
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
            DB::transaction(function () use ($data, $request) {

                $barang = Barang::lockForUpdate()
                    ->findOrFail($data['barang_id']);

                // Periksa ketersediaan stok
                if ($data['jumlah'] > $barang->stok) {
                    throw new \RuntimeException(
                        'Jumlah pinjam melebihi stok barang yang tersedia (' .
                        $barang->stok . ').'
                    );
                }

                // Simpan pengajuan
                Pengajuan::create([
                    'user_id'        => $request->user()->id,
                    'barang_id'      => $barang->id,
                    'nama_peminjam'  => $data['nama_peminjam'],
                    'jumlah'         => $data['jumlah'],
                    'tanggal_pinjam' => $data['tanggal_pinjam'],
                    'keperluan'      => $data['keperluan'],
                    'status'         => 'Menunggu',
                ]);

                // Pengurangan stok masih mengikuti mekanisme lama.
                // Akan kita pindahkan ke proses persetujuan Admin
                // pada tahap perbaikan berikutnya.
            });

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('user.peminjaman.riwayat')
            ->with('success', 'Peminjaman Barang berhasil terkirim');
    }

    // RIWAYAT PEMINJAMAN USER
    public function riwayatUser()
    {
        $riwayatPeminjaman = auth()->user()
            ->peminjaman()
            ->with('barang')
            ->latest()
            ->get();

        return view(
            'user.riwayat-peminjaman',
            compact('riwayatPeminjaman')
        );
    }

    // ADMIN MENYETUJUI PENGAJUAN
    public function setujui(Pengajuan $pengajuan)
    {
        try {
            DB::transaction(function () use ($pengajuan) {

                // Kunci data pengajuan agar tidak diproses bersamaan
                $pengajuan = Pengajuan::lockForUpdate()
                    ->findOrFail($pengajuan->id);

                if ($pengajuan->status !== 'Menunggu') {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah diproses sebelumnya.'
                    );
                }

                // Periksa stok barang
                $barang = Barang::lockForUpdate()
                    ->findOrFail($pengajuan->barang_id);

                if ($pengajuan->jumlah > $barang->stok) {
                    throw new \RuntimeException(
                        'Stok barang tidak mencukupi. Stok tersedia: ' .
                        $barang->stok
                    );
                }

                // Kurangi stok dan ubah status
                $barang->decrement('stok', $pengajuan->jumlah);

                $pengajuan->update([
                    'status' => 'Disetujui',
                ]);

                $pengajuan->detailPeminjaman()->firstOrCreate([]);
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Pengajuan berhasil disetujui.'
        );
    }

    // ADMIN MENOLAK PENGAJUAN
    public function tolak(Pengajuan $pengajuan)
    {
        if ($pengajuan->status !== 'Menunggu') {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses sebelumnya.'
            );
        }

        $pengajuan->update([
            'status' => 'Ditolak',
        ]);

        return back()->with(
            'success',
            'Pengajuan berhasil ditolak.'
        );
    }

    // MENAMPILKAN DETAIL PEMINJAMAN USER
    public function detailUser(Pengajuan $pengajuan)
    {
        // Pastikan pengajuan milik pengguna yang sedang login
        abort_unless(
            $pengajuan->user_id === auth()->id(),
            403
        );

        // Detail hanya bisa dibuka jika sudah disetujui
        abort_unless(
            $pengajuan->status === 'Disetujui',
            403
        );

        $pengajuan->load(['barang', 'detailPeminjaman']);

        return view('user.detail-peminjaman', compact('pengajuan'));
    }


    // USER MENYELESAIKAN PEMINJAMAN
    public function selesaiUser(Pengajuan $pengajuan)
    {
        abort_unless(
            $pengajuan->user_id === auth()->id(),
            403
        );

        if ($pengajuan->status !== 'Disetujui') {
            return back()->with(
                'error',
                'Peminjaman ini tidak dapat diselesaikan.'
            );
        }

        $pengajuan->update([
            'status' => 'Menunggu Konfirmasi Pengembalian',
        ]);

        return redirect()
            ->route('user.peminjaman.riwayat')
            ->with('success', 'Peminjaman berhasil diselesaikan. Menunggu konfirmasi Admin.');
    }

    // ADMIN MENGONFIRMASI PENGEMBALIAN BARANG
    public function konfirmasiPengembalian(Pengajuan $pengajuan)
    {
        try {
            DB::transaction(function () use ($pengajuan) {

                // Kunci data pengajuan
                $pengajuan = Pengajuan::lockForUpdate()
                    ->findOrFail($pengajuan->id);

                // Pastikan status sedang menunggu konfirmasi
                if ($pengajuan->status !== 'Menunggu Konfirmasi Pengembalian') {
                    throw new \RuntimeException(
                        'Pengembalian ini sudah diproses atau belum dapat dikonfirmasi.'
                    );
                }

                // Kunci data barang
                $barang = Barang::lockForUpdate()
                    ->findOrFail($pengajuan->barang_id);

                // Kembalikan stok sesuai jumlah peminjaman
                $barang->increment('stok', $pengajuan->jumlah);

                // Ubah status peminjaman
                $pengajuan->update([
                    'status' => 'Sudah Dikembalikan',
                    'tanggal_kembali' => now()->toDateString(),
                ]);
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Pengembalian barang berhasil dikonfirmasi dan stok telah diperbarui.'
        );
    }
}
