<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Pengajuan;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $barang = Barang::first();

        if (! $barang) {
            return;
        }

        Pengajuan::updateOrCreate(
            [
                'barang_id'      => $barang->id,
                'nama_peminjam'  => 'Tiara Ramziyah Athallah',
                'tanggal_pinjam' => '2026-12-12',
            ],
            [
                'jumlah'    => 1,
                'keperluan' => 'Dokumentasi Kegiatan',
                'status'    => 'Terkirim',
            ]
        );
    }
}