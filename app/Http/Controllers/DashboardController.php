<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        $barangTersedia = Barang::sum('stok');
        $barangSedangDipinjam = Pengajuan::sum('jumlah');
        $totalBarang = $barangTersedia + $barangSedangDipinjam;

        // Ringkasan data barang terbaru untuk ditampilkan di dashboard
        $barangTerbaru = Barang::latest()->take(3)->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'barangTersedia',
            'barangSedangDipinjam',
            'barangTerbaru'
        ));
    }
}