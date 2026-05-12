<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $botols = [
            [
                'nama_barang' => 'Tumbler Stainless Steel',
                'ukuran' => 'Besar',
                'warna' => '#2c3e50',
                'stok' => 15
            ],
            [
                'nama_barang' => 'Botol Sport Plastik',
                'ukuran' => 'Sedang',
                'warna' => '#e74c3c',
                'stok' => 20
            ],
            [
                'nama_barang' => 'Mini Pocket Bottle',
                'ukuran' => 'Kecil',
                'warna' => '#f1c40f',
                'stok' => 10
            ],
        ];

        foreach ($botols as $b) {
            Barang::create($b);
        }
    }
}