<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'name' => 'Petugas Perpustakaan',
        'email' => 'petugas@gmail.com',
        'password' => Hash::make('petugas123'),
        'role' => 'petugas',
    ]);
    }
}
