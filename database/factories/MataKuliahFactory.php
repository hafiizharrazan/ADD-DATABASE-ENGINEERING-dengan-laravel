<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MataKuliah>
 */
class MataKuliahFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode'                 => 'MK' . fake()->unique()->numerify('####'),
            'nama'                 => fake()->words(3, true),
            'sks'                  => fake()->numberBetween(2, 4),
            'semester_rekomendasi' => fake()->numberBetween(1, 8),
            'aktif'                => true,
        ];
    }
}