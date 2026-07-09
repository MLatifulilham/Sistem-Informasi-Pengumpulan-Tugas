<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_prodi' => 'Teknologi Informasi', 'kode_prodi' => 'TI'],
            ['nama_prodi' => 'Teknik Informatika', 'kode_prodi' => 'TIF'],
            ['nama_prodi' => 'Manajemen Informatika', 'kode_prodi' => 'MI'],
        ];

        foreach ($data as $row) {
            ProgramStudi::create($row);
        }
    }
}