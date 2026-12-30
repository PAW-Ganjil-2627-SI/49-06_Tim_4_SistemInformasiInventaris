<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Scanner Barcode Wireless',
                'kategori' => 'Elektronik',
                'satuan' => 'Unit',
                'spesifikasi' => '2D Wireless USB, jangkauan 10m',
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Switch Managed 24 Port',
                'kategori' => 'Jaringan',
                'satuan' => 'Unit',
                'spesifikasi' => 'Gigabit Ethernet Rackmount',
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Kabel UTP Cat6',
                'kategori' => 'Jaringan',
                'satuan' => 'Meter',
                'spesifikasi' => 'Outdoor shielded warna abu-abu',
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Helm Safety Proyek',
                'kategori' => 'Peralatan',
                'satuan' => 'Pcs',
                'spesifikasi' => 'Standar SNI warna kuning',
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Lakban Bening Packing',
                'kategori' => 'Peralatan',
                'satuan' => 'Box',
                'spesifikasi' => '48mm x 90 yard, isi 6 roll per box',
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(
                ['kode_barang' => $barang['kode_barang']],
                $barang
            );
        }
    }
}
