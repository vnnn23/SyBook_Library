<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (!\App\Models\User::where('email', 'admin@example.com')->exists()) {
            \App\Models\User::create([
                'nama' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        if (!\App\Models\User::where('email', 'petugas@example.com')->exists()) {
            \App\Models\User::create([
                'nama' => 'Petugas',
                'email' => 'petugas@example.com',
                'password' => bcrypt('password'),
                'role' => 'petugas',
            ]);
        }

        \App\Models\KategoriBuku::create([
            'nama_kategori' => 'Fiksi',
        ]);

        \App\Models\KategoriBuku::create([
            'nama_kategori' => 'Non-Fiksi',
        ]);

        \App\Models\KategoriBuku::create([
            'nama_kategori' => 'Pendidikan',
        ]);

        \App\Models\KategoriBuku::create([
            'nama_kategori' => 'Biografi',
        ]);

        \App\Models\KategoriBuku::create([
            'nama_kategori' => 'Anak-Anak',
        ]);
    }
}
