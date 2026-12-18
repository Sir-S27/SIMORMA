<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'nama_pengguna' => 'Admin SIMORMA',
                'email'         => 'admin@kampus.ac.id',
                'password_hash' => Hash::make('password123'),
                'peran'         => 'admin',
                'status_aktif'  => true,
            ],
            [
                'nama_pengguna' => 'Kemahasiswaan',
                'email'         => 'kemahasiswaan@kampus.ac.id',
                'password_hash' => Hash::make('password123'),
                'peran'         => 'kemahasiswaan',
                'status_aktif'  => true,
            ],
            [
                'nama_pengguna' => 'Dr. Rina Kusuma, M.Kom.',
                'email'         => 'rina@kampus.ac.id',
                'password_hash' => Hash::make('password123'),
                'peran'         => 'pembina',
                'status_aktif'  => true,
            ],
        ];

        foreach ($users as $user) {
            Pengguna::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}