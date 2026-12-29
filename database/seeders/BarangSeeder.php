<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Laptop Lenovo',
                'kategori' => 'Elektronik',
                'satuan' => 'Unit',
                'spesifikasi' => 'Laptop untuk operasional kantor',
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Mouse Logitech',
                'kategori' => 'Aksesoris',
                'satuan' => 'Unit',
                'spesifikasi' => 'Mouse wireless',
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Keyboard Logitech',
                'kategori' => 'Aksesoris',
                'satuan' => 'Unit',
                'spesifikasi' => 'Keyboard USB',
            ],
        ];

        foreach ($data as $barang) {
            Barang::create($barang);
        }
    }
}
