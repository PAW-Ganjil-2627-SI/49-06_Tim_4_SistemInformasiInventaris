<?php

namespace Database\Seeders;

use App\Models\Rak;
use Illuminate\Database\Seeder;

class RakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $raks = [
            ['kode_rak' => 'RK-A01', 'zona' => 'A', 'status' => 'Tersedia'],
            ['kode_rak' => 'RK-A02', 'zona' => 'A', 'status' => 'Terisi'],
            ['kode_rak' => 'RK-B01', 'zona' => 'B', 'status' => 'Tersedia'],
            ['kode_rak' => 'RK-B02', 'zona' => 'B', 'status' => 'Terisi'],
            ['kode_rak' => 'RK-C01', 'zona' => 'C', 'status' => 'Tersedia'],
        ];

        foreach ($raks as $rak) {
            Rak::updateOrCreate(
                ['kode_rak' => $rak['kode_rak']],
                $rak
            );
        }
    }
}
