<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'email' => 'radit@example.com',
                'name' => 'radit',
                'password' => Hash::make('radit123'),
                'role' => 'admin',
            ],
            [
                'email' => 'petugas@example.com',
                'name' => 'Petugas Gudang',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
