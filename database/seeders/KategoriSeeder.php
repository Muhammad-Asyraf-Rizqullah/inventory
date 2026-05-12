<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Plastik', 'deskripsi' => 'Botol ringan untuk olahraga'],
            ['nama_kategori' => 'Stainless Steel', 'deskripsi' => 'Tahan panas dan dingin'],
            ['nama_kategori' => 'Kaca', 'deskripsi' => 'Material premium dan aesthetic'],
        ];

        foreach ($kategoris as $k) {
            // Gunakan DB table jika kamu belum buat Model Kategori
            DB::table('kategoris')->insert($k);
        }
    }
}