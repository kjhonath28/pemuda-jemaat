<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PemudaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'alamat' => $this->faker->address(),
            'tanggal_lahir' => $this->faker->date(),
        ];
    }
}
