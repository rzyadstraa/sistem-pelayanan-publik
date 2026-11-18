<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi
        User::query()->delete();

        // Buat Akun Admin
        User::create([
            'username' => 'admin',
            'nik' => '1234567890123456', // <-- NIK UNTUK ADMIN
            'password' => Hash::make('admin123'),
            'role' => 'ADMIN',
        ]);

    }
}