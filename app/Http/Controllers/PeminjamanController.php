<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with('barang')->get();
        return view('peminjaman.index', compact('data'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok <= 0) {
            return back()->with('error', 'Stok habis!');
        }

        Peminjaman::create([
            'barang_id' => $barang->id,
            'nama_peminjam' => $request->nama_peminjam,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        $barang->decrement('stok');

        return redirect()->route('peminjaman.index');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'dipinjam') {
            $peminjaman->update([
                'status' => 'kembali',
                'tanggal_kembali' => now()
            ]);

            $peminjaman->barang->increment('stok');
        }

        return back();
    }
}
