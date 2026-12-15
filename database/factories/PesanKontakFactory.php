<?php

namespace Database\Factories;

use App\Models\PesanKontak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PesanKontak>
 */
class PesanKontakFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->safeEmail(),
            'subjek' => fake()->sentence(3),
            'pesan' => fake()->paragraph(),
        ];
    }
}
