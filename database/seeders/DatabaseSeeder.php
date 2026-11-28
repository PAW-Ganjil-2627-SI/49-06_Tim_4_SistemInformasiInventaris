<?php

namespace Database\Seeders;

use App\Models\User;
<<<<<<< HEAD
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
=======
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
<<<<<<< HEAD
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
=======
        User::updateOrCreate(
            ['username' => 'radit'],
            [
                'password' => Hash::make('radit123'),
                'role' => 'admin',
            ]
        );
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
    }
}
