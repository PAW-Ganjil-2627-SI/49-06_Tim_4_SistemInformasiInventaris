<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleAsset;

class VehicleAssetSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'Nomor_Seri' => 'VH001',
                'Jenis_Kendaraan' => 'Mobil Operasional',
                'Kondisi' => 'Baik',
                'Tanggal_Akhir_Perawatan' => '2027-01-15',
            ],
            [
                'Nomor_Seri' => 'VH002',
                'Jenis_Kendaraan' => 'Motor Operasional',
                'Kondisi' => 'Baik',
                'Tanggal_Akhir_Perawatan' => '2027-02-15',
            ],
            [
                'Nomor_Seri' => 'VH003',
                'Jenis_Kendaraan' => 'Mobil Angkutan',
                'Kondisi' => 'Perlu Perawatan',
                'Tanggal_Akhir_Perawatan' => '2027-03-15',
            ],
        ];

        foreach ($data as $vehicle) {
            VehicleAsset::create($vehicle);
        }
    }
}
