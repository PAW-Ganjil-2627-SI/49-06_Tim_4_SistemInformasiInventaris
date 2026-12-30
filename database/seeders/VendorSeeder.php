<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            [
                'nama_perusahaan' => 'PT Nusantara Logistik Mandiri',
                'alamat' => 'Jl. Soekarno-Hatta No. 120, Bandung',
                'pic' => 'Budi Santoso',
                'kontak' => '081234567890',
                'status' => 'Aktif',
            ],
            [
                'nama_perusahaan' => 'CV Sinar Teknologi Abadi',
                'alamat' => 'Jl. Buah Batu No. 45, Bandung',
                'pic' => 'Siti Rahmawati',
                'kontak' => '082198765432',
                'status' => 'Aktif',
            ],
            [
                'nama_perusahaan' => 'PT Prima Peralatan Industri',
                'alamat' => 'Jl. Raya Bekasi Km. 22, Jakarta Timur',
                'pic' => 'Andi Wijaya',
                'kontak' => '081355667788',
                'status' => 'Aktif',
            ],
            [
                'nama_perusahaan' => 'CV Karya Jaya Sejahtera',
                'alamat' => 'Jl. Diponegoro No. 88, Surabaya',
                'pic' => 'Dewi Lestari',
                'kontak' => '085611223344',
                'status' => 'Nonaktif',
            ],
        ];

        foreach ($vendors as $vendor) {
            Vendor::updateOrCreate(
                ['nama_perusahaan' => $vendor['nama_perusahaan']],
                $vendor
            );
        }
    }
}
