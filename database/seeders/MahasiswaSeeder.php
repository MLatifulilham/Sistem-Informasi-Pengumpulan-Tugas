<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = Kelas::first();

        $mahasiswaData = [
            [
                'name' => 'Budi Setiawan',
                'email' => 'budi.setiawan@mhs.poliban.ac.id',
                'nim' => '2023010001',
                'no_hp' => '081234567811',
            ],
            [
                'name' => 'Rina Anggraini',
                'email' => 'rina.anggraini@mhs.poliban.ac.id',
                'nim' => '2023010002',
                'no_hp' => '081234567812',
            ],
            [
                'name' => 'Muhammad Ilham',
                'email' => 'muhammad.ilham@mhs.poliban.ac.id',
                'nim' => '2023010003',
                'no_hp' => '081234567813',
            ],
        ];

        foreach ($mahasiswaData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'no_hp' => $data['no_hp'],
                'kelas_id' => $kelas->id,
            ]);
        }
    }
}