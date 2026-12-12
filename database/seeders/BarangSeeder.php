<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data awal terstruktur: variasi barang tersedia dan habis
        $barangAwal = [
            [
                'kode_barang' => 'INV-001',
                'nama_barang' => 'Proyektor Epson EB-X06',
                'kategori'    => 'Elektronik',
                'stok'        => 4,
            ],
            [
                'kode_barang' => 'INV-002',
                'nama_barang' => 'Kabel HDMI 5M',
                'kategori'    => 'Aksesoris',
                'stok'        => 0,
            ],
            [
                'kode_barang' => 'INV-003',
                'nama_barang' => 'Kamera DSLR Canon EOS 200D',
                'kategori'    => 'Multimedia',
                'stok'        => 3,
            ],
        ];

        foreach ($barangAwal as $item) {
            Barang::firstOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }

        // 2) Data tambahan untuk menguji paginasi (paginate(5))
        $barangTambahan = [
            [
                'kode_barang' => 'INV-004',
                'nama_barang' => 'Mic Wireless Clip-On',
                'kategori'    => 'Audio',
                'stok'        => 6,
            ],
            [
                'kode_barang' => 'INV-005',
                'nama_barang' => 'Tripod Kamera Heavy Duty',
                'kategori'    => 'Multimedia',
                'stok'        => 5,
            ],
            [
                'kode_barang' => 'INV-006',
                'nama_barang' => 'Speaker Portable Aktif',
                'kategori'    => 'Audio',
                'stok'        => 2,
            ],
            [
                'kode_barang' => 'INV-007',
                'nama_barang' => 'Extension Cable 10M',
                'kategori'    => 'Aksesoris',
                'stok'        => 8,
            ],
        ];

        foreach ($barangTambahan as $item) {
            Barang::firstOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }
    }
}