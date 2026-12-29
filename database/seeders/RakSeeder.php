<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rak;

class RakSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_rak' => 'RAK001',
                'zona' => 'Zona A',
                'status' => 'Aktif',
            ],
            [
                'kode_rak' => 'RAK002',
                'zona' => 'Zona B',
                'status' => 'Aktif',
            ],
            [
                'kode_rak' => 'RAK003',
                'zona' => 'Zona C',
                'status' => 'Tidak Aktif',
            ],
        ];

        foreach ($data as $rak) {
            Rak::create($rak);
        }
    }
}
