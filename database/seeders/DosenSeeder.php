<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Dosen::insert([
            [
                'kd_dosen'   => '000001',
                'nama_dosen' => 'Eko Purwanto, M.Kom',
                'alamat'     => 'Sukoharjo',
            ],
            [
                'kd_dosen'   => '000002',
                'nama_dosen' => 'Faulinda Ely Nastiti, M.Eng',
                'alamat'     => 'Sukoharjo',
            ],
            [
                'kd_dosen'   => '000003',
                'nama_dosen' => 'Joni Maulindar, M.Kom',
                'alamat'     => 'Surakarta',
            ],
            [
                'kd_dosen'   => '000004',
                'nama_dosen' => 'Sumarlinda, M.Kom',
                'alamat'     => 'Yogyakarta',
            ],
        ]);
    }
}