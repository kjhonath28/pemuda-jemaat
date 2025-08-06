<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Jemaat',
            'email' => 'admin@jemaat.test',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Ketua',
            'email' => 'ketua@jemaat.test',
            'password' => Hash::make('password'),
            'role' => 'ketua'
        ]);

        User::create([
            'name' => 'Pengurus A',
            'email' => 'pengurus@jemaat.test',
            'password' => Hash::make('password'),
            'role' => 'pengurus'
        ]);

        User::create([
            'name' => 'Pemuda',
            'email' => 'pemuda@jemaat.test',
            'password' => Hash::make('password'),
            'role' => 'pemuda'
        ]);
    }
}
