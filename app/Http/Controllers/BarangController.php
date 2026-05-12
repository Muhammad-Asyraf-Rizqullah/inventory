<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('barangs.index', compact('barangs'));
    }

    public function create()
    {
        return view('barangs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required|integer|min:0'
        ]);

        Barang::create($request->all());

        return redirect()->route('barangs.index')
                         ->with('success', 'Botol berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        return view('barangs.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required|integer|min:0'
        ]);

        $barang->update($request->all());

        return redirect()->route('barangs.index')
                         ->with('success', 'Botol berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barangs.index')
                         ->with('success', 'Botol berhasil dihapus');
    }
    public function tambahStok(Request $request, $id)
{
    $barang = Barang::findOrFail($id);
    $barang->increment('stok', $request->jumlah);

    return back();
}

}
