<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

// Pertemuan 5
class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '251011700555',
            'nama' => 'Muhammad Gholib',
            'jurusan' => 'Sistem Informasi'
        ]);

        Mahasiswa::create([
            'nim' => '251011700572',
            'nama' => 'Refael Gomgom Sibarani',
            'jurusan' => 'Sistem Informasi'
        ]);

        Mahasiswa::create([
            'nim' => '251011700534',
            'nama' => 'Aldo Feriansyah',
            'jurusan' => 'Sistem Informasi'
        ]);
    }
}