<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DonaturFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'nominal' => $this->faker->numberBetween(50000, 500000),
            'tanggal' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'aktif' => $this->faker->boolean(70), // 70% aktif
        ];
    }
}
