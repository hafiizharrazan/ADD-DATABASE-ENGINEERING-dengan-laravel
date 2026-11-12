<?php

namespace Database\Factories;

use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\KelasKuliah>
 */
class KelasKuliahFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mata_kuliah_id' => MataKuliah::factory(),
            'dosen_id'       => Dosen::factory(),
            'nama_kelas'     => fake()->randomElement(['A', 'B', 'C']),
            'tahun_akademik' => '2026/2027',
            'semester'       => 'ganjil',
            'kapasitas'      => 30,
        ];
    }
}