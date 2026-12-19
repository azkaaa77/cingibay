<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun pengelola utama Warung Seblak Cingibay
        User::updateOrCreate(
            ['email' => 'admin@cingibay.test'],
            [
                'nama' => 'Pallih Waldan',
                'no_wa' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
