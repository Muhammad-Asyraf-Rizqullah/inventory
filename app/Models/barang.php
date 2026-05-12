<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'ukuran',
        'warna',
        'stok'
    ];

    public function peminjamen()
{
    return $this->hasMany(Peminjaman::class);
}

}