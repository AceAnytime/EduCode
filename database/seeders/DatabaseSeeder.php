<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed Siswa
        User::create([
            'name' => 'Siswa 1',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $this->call(GuruSeeder::class);
        $this->call(MateriCppSeeder::class);
        $this->call(SoalCppSeeder::class);
    }
}
