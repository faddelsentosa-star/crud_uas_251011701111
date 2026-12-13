<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun admin default sesuai spesifikasi UAS.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'faddelsentosa@gmail.com'],
            [
                'name' => 'Muhammad Fadel Sentosa',
                'username' => 'fadel',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
