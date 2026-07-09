<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAkademik = TahunAkademik::first();
        $prodiTI = ProgramStudi::where('kode_prodi', 'TI')->first();

        Kelas::create([
            'nama_kelas' => 'TI-3A',
            'tahun_akademik_id' => $tahunAkademik->id,
            'program_studi_id' => $prodiTI->id,
        ]);

        Kelas::create([
            'nama_kelas' => 'TI-3B',
            'tahun_akademik_id' => $tahunAkademik->id,
            'program_studi_id' => $prodiTI->id,
        ]);
    }
}