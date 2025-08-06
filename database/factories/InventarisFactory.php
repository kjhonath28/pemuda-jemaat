<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InventarisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_barang' => $this->faker->word(),
            'jumlah' => $this->faker->numberBetween(1, 20),
            'kondisi' => $this->faker->randomElement(['Baik', 'Rusak', 'Hilang']),
            'lokasi' => $this->faker->city(),
        ];
    }
}
