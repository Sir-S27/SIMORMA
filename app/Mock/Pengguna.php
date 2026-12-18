<?php

namespace App\Mock;

/** Akun contoh untuk tahap tanpa database. Dibuang saat login memakai Auth::attempt. */
class Pengguna
{
    public const KATA_SANDI = 'password';

    public static function semua(): array
    {
        return [
            'ormawa@kampus.ac.id' => ['nama' => 'Nadia Putri', 'role' => 'ormawa', 'lembaga' => 'HIMA Informatika'],
            'bem@kampus.ac.id' => ['nama' => 'Bima Pratama', 'role' => 'bem', 'lembaga' => 'BEM Universitas'],
            'dpm@kampus.ac.id' => ['nama' => 'Alya Rahmawati', 'role' => 'dpm', 'lembaga' => 'DPM Universitas'],
            'pembina@kampus.ac.id' => ['nama' => 'Dr. Rina Kusuma', 'role' => 'pembina', 'lembaga' => 'Dosen Pembina'],
            'admin@kampus.ac.id' => ['nama' => 'Admin SIMORMAWA', 'role' => 'admin', 'lembaga' => 'Administrator'],
        ];
    }
}
