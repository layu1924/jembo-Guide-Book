<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Tambahkan ini
use Illuminate\Support\Facades\Hash; // Tambahkan ini

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Poin 3: Buat Akun Admin
        User::firstOrCreate(
            ['email' => 'IT@jembo.com'], // Kunci untuk cek duplikat
            [
                'name' => 'IT Jembo',
                'password' => Hash::make('it123'),
                'role' => 'admin',
                'email_verified_at' => now(), // Langsung verifikasi email
            ]
        );

        // Poin 3: Buat Akun Reader
        User::firstOrCreate(
            ['email' => 'reader@jembo.com'], // Kunci untuk cek duplikat
            [
                'name' => 'Reader Jembo',
                'password' => Hash::make('reader123'),
                'role' => 'reader',
                'email_verified_at' => now(), // Langsung verifikasi email
            ]
        );
    }
}