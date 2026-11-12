<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class KelasKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = Dosen::all();

        foreach (MataKuliah::all() as $mk) {
            foreach (['A', 'B'] as $namaKelas) {
                KelasKuliah::factory()
                    ->for($mk)
                    ->for($dosens->random())
                    ->create(['nama_kelas' => $namaKelas]);
            }
        }
    }
}