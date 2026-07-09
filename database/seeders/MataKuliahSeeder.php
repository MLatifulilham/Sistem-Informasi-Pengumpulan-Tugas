<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_mk' => 'Pemrograman Web', 'kode_mk' => 'MK001', 'sks' => 3],
            ['nama_mk' => 'Basis Data', 'kode_mk' => 'MK002', 'sks' => 3],
            ['nama_mk' => 'Rekayasa Perangkat Lunak', 'kode_mk' => 'MK003', 'sks' => 3],
        ];

        foreach ($data as $row) {
            MataKuliah::create($row);
        }
    }
}