<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    
    public function index()
    {
        // Total stok yang tersedia
        $barangTersedia = Barang::sum('stok');

        // Barang yang sedang dipinjam
        $barangSedangDipinjam = Pengajuan::whereIn('status', [
            'Disetujui',
            'Menunggu Konfirmasi Pengembalian',
        ])->sum('jumlah');

        // Pengajuan yang menunggu persetujuan
        $barangMenungguPersetujuan = Pengajuan::where(
            'status',
            'Menunggu'
        )->sum('jumlah');

        // Total keseluruhan barang
        $totalBarang = $barangTersedia + $barangSedangDipinjam;

        // Barang terbaru
        $pengajuanTerbaru = Pengajuan::with(['user', 'barang'])
        ->latest()
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'barangTersedia',
            'barangSedangDipinjam',
            'barangMenungguPersetujuan',
            'pengajuanTerbaru'
        ));
    }

}