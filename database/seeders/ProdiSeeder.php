<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prodi;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        Prodi::insert([
            [
                'KD_PRODI' => '01',
                'NAMA_PRODI' => 'sistem informasi',
                'KD_DOSEN' => '000001',
            ],
            [
                'KD_PRODI' => '02',
                'NAMA_PRODI' => 'manajemen informatika',
                'KD_DOSEN' => '000002',
            ],
            [
                'KD_PRODI' => '03',
                'NAMA_PRODI' => 'teknik informatika',
                'KD_DOSEN' => '000003',
            ],
            [
                'KD_PRODI' => '04',
                'NAMA_PRODI' => 'teknik komputer',
                'KD_DOSEN' => '000004',
            ],
        ]);
    }
}
            