<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donatur;

class DonaturSeeder extends Seeder
{
    public function run(): void
    {
        Donatur::factory()->count(20)->create();
    }
}
