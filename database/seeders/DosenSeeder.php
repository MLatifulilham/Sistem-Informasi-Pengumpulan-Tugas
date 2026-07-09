<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosenData = [
            [
                'name' => 'Ahmad Fauzi, S.Kom., M.T.',
                'email' => 'ahmad.fauzi@poliban.ac.id',
                'password' => 'password', // bisa diganti custom per dosen
                'nip_nidn' => '1122334455',
                'no_hp' => '081234567801',
            ],
            [
                'name' => 'Siti Rahmawati, S.T., M.Kom.',
                'email' => 'siti.rahmawati@poliban.ac.id',
                'password' => 'password', // bisa diganti custom per dosen
                'nip_nidn' => '1122334466',
                'no_hp' => '081234567802',
            ],
        ];

        foreach ($dosenData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'dosen',
            ]);

            Dosen::create([
                'user_id' => $user->id,
                'nip_nidn' => $data['nip_nidn'],
                'no_hp' => $data['no_hp'],
            ]);
        }
    }
}