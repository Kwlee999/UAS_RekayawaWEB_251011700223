<?php

namespace Database\Factories;

use App\Models\AplikasiMobile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AplikasiMobile>
 */
class AplikasiMobileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gambar' => null,
            'nama_aplikasi' => fake()->words(2, true),
            'developer' => fake()->company(),
            'versi' => fake()->numerify('#.#.#'),
            'deskripsi' => fake()->sentence(12),
        ];
    }
}
