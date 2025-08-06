<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\DataDummySeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PemudaSeeder::class,
            PengurusSeeder::class,
            InventarisSeeder::class,
            DonaturSeeder::class,
            JadwalSeeder::class,
            UserSeeder::class,
        ]);
    }
}
