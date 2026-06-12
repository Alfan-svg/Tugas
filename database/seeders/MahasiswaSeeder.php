<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::insert([
            [
                'nim' => '100101001',
                'nama' => 'wahyudi',
                'alamat' => 'surakarta',
                'KD_PRODI' => '01',
            ],
            [
                'nim' => '100101002',
                'nama' => 'sriyanto',
                'alamat' => 'klaten',
                'KD_PRODI' => '01',
            ],
            [
                'nim' => '100202001',
                'nama' => 'rustanto',
                'alamat' => 'sukoharjo',
                'KD_PRODI' => '02',
            ],
            [
                'nim' => '100103001',
                'nama' => 'mariyatun',
                'alamat' => 'wonogiri',
                'KD_PRODI' => '03',
            ],
            [
                'nim' => '100202002',
                'nama' => 'sri handayani',
                'alamat' => 'sragen',
                'KD_PRODI' => '02',
            ],
            [
                'nim' => '100204001',
                'nama' => 'handayani',
                'alamat' => 'klaten',
                'KD_PRODI' => '04',
            ],
            [
                'nim' => '100204002',
                'nama' => 'sri mariyatun',
                'alamat' => 'surakarta',
                'KD_PRODI' => '04',
            ],
            [
                'nim' => '100103002',
                'nama' => 'eko wahyudi',
                'alamat' => 'surakarta',
                'KD_PRODI' => '03',
            ],
        ]);
    }
}