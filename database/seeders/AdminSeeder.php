<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Petugas;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'Username'    => 'admin',
            'Password'    => Hash::make('admin123'),
            'Email'       => 'admin@perpustakaan.com',
            'NamaLengkap' => 'Administrator',
        ]);

        Petugas::create([
            'Username'    => 'petugas',
            'Password'    => Hash::make('petugas123'),
            'Email'       => 'petugas@perpustakaan.com',
            'NamaLengkap' => 'Petugas Perpustakaan',
            'NoTelp'      => '08123456789',
        ]);
    }
}