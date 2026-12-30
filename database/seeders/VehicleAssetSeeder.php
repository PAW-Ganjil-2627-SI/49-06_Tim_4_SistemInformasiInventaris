<?php

namespace Database\Seeders;

use App\Models\VehicleAsset;
use Illuminate\Database\Seeder;

class VehicleAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'Nomor_Seri' => 'FLT-2026-001',
                'Jenis_Kendaraan' => 'Forklift Elektrik',
                'Kondisi' => 'Baik',
                'Tanggal_Akhir_Perawatan' => '2026-11-15',
            ],
            [
                'Nomor_Seri' => 'FLT-2026-002',
                'Jenis_Kendaraan' => 'Forklift Diesel',
                'Kondisi' => 'Perlu Servis',
                'Tanggal_Akhir_Perawatan' => '2026-09-20',
            ],
            [
                'Nomor_Seri' => 'TRK-2026-001',
                'Jenis_Kendaraan' => 'Truk Box Engkel',
                'Kondisi' => 'Baik',
                'Tanggal_Akhir_Perawatan' => '2026-12-01',
            ],
            [
                'Nomor_Seri' => 'PLM-2026-001',
                'Jenis_Kendaraan' => 'Hand Pallet',
                'Kondisi' => 'Baik',
                'Tanggal_Akhir_Perawatan' => '2026-10-10',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            VehicleAsset::updateOrCreate(
                ['Nomor_Seri' => $vehicle['Nomor_Seri']],
                $vehicle
            );
        }
    }
}
