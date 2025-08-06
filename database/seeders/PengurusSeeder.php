<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengurus;


class PengurusSeeder extends Seeder
{
    public function run(): void
    {
        Pengurus::factory()->count(100)->create();
    }
}
