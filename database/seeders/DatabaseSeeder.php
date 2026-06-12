<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->where('email', 'eko@example.com')->delete();

        User::create([
            'name' => 'Eko Purwanto',
            'email' => 'eko@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->call([
            DosenSeeder::class,
            ProdiSeeder::class,
            MahasiswaSeeder::class,
        ]);
    }
}
               