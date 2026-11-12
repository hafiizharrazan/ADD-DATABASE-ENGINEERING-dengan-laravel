<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ProgramStudi>
 */
class ProgramStudiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode'    => strtoupper(fake()->unique()->lexify('???')),
            'nama'    => 'Program Studi ' . fake()->words(2, true),
            'jenjang' => 'S1',
            'aktif'   => true,
        ];
    }
}