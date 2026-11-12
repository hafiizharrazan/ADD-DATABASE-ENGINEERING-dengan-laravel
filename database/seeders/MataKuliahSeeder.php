<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['IF101', 'Algoritma dan Pemrograman', 3, 1],
            ['IF102', 'Pemrograman Java', 3, 2],
            ['IF103', 'Jaringan Komputer', 3, 3],
            ['IF104', 'Arsitektur Komputer', 3, 2],
            ['IF105', 'Basis Data', 3, 3],
            ['IF106', 'Pemrograman Web', 3, 4],
            ['IF107', 'Struktur Data', 3, 3],
            ['IF108', 'Sistem Operasi', 3, 4],
            ['IF109', 'Rekayasa Perangkat Lunak', 3, 5],
            ['IF110', 'Pemrograman Web Lanjut', 3, 5],
        ];

        foreach ($data as [$kode, $nama, $sks, $semester]) {
            MataKuliah::create([
                'kode'                 => $kode,
                'nama'                 => $nama,
                'sks'                  => $sks,
                'semester_rekomendasi' => $semester,
                'aktif'                => true,
            ]);
        }
    }
}