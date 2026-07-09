<?php

namespace Database\Seeders;

use App\Models\TahunAkademik;
use Illuminate\Database\Seeder;

class TahunAkademikSeeder extends Seeder
{
    public function run(): void
    {
        TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'Ganjil',
            'status_aktif' => true,
        ]);
    }
}