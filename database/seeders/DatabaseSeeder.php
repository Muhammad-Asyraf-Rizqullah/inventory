<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,     // Buat akun admin
            KategoriSeeder::class, // Buat kategori dulu
            BarangSeeder::class,   // Baru buat barangnya
        ]);
    }
}