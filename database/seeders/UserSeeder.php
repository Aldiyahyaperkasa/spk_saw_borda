<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // Tambahkan import ini

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Nonaktifkan pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. Kosongkan tabel user
        User::truncate();

        // 3. Aktifkan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // --- LANJUTKAN PEMBUATAN DATA ---

        // 1. Buat Data Admin
        User::create([
            'name' => 'Administrator SPK',
            'email' => 'admin@spk.com',
            'password' => Hash::make('password'), // Password: password
            'role' => 'admin',
        ]);

        // 2. Buat Data Penilai 1
        User::create([
            'name' => 'Pak Budi (Penilai 1)',
            'email' => 'budi@spk.com',
            'password' => Hash::make('password'),
            'role' => 'penilai',
        ]);

        // 3. Buat Data Penilai 2
        User::create([
            'name' => 'Ibu Siti (Penilai 2)',
            'email' => 'siti@spk.com',
            'password' => Hash::make('password'),
            'role' => 'penilai',
        ]);
    }
}