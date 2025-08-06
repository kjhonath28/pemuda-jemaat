<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemuda;

class PemudaSeeder extends Seeder
{
    public function run(): void
    {
        Pemuda::factory()->count(100)->create();
    }
}
