<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'TI', 'nama' => 'Teknik Informatika'],
            ['kode' => 'SI', 'nama' => 'Sistem Informasi'],
            ['kode' => 'TK', 'nama' => 'Teknik Komputer'],
        ];

        foreach ($data as $item) {
            ProgramStudi::create($item + ['jenjang' => 'S1', 'aktif' => true]);
        }
    }
}