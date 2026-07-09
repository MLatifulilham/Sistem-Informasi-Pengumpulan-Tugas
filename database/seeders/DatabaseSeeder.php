<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            TahunAkademikSeeder::class,
            ProgramStudiSeeder::class,
            MataKuliahSeeder::class,
            KelasSeeder::class,
            DosenSeeder::class,
            MahasiswaSeeder::class,
        ]);
    }
}