<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_perusahaan' => 'PT Sumber Makmur',
                'alamat' => 'Bandung',
                'pic' => 'Andi',
                'kontak' => '081234567890',
                'status' => 'Aktif',
            ],
            [
                'nama_perusahaan' => 'CV Jaya Abadi',
                'alamat' => 'Jakarta',
                'pic' => 'Budi',
                'kontak' => '082345678901',
                'status' => 'Aktif',
            ],
            [
                'nama_perusahaan' => 'PT Mitra Sejahtera',
                'alamat' => 'Bekasi',
                'pic' => 'Citra',
                'kontak' => '083456789012',
                'status' => 'Nonaktif',
            ],
        ];

        foreach ($data as $vendor) {
            Vendor::create($vendor);
        }
    }
}
