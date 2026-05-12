<?php
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

// Halaman Pengunjung
Route::get('/', function () {
    $barangs = Barang::all();
    return view('welcome', compact('barangs'));
})->name('home');

// Proses Login Owner
Route::post('/login-owner', function (Request $request) {
    if ($request->password === 'admin123') { // Ganti password di sini
        session(['is_owner' => true]);
        return redirect()->route('barangs.index');
    }
    return back()->with('error', 'Password salah!');
})->name('owner.login');

// Proses Logout Owner
Route::post('/logout-owner', function () {
    session()->forget('is_owner');
    return redirect()->route('home');
})->name('owner.logout');

// Fitur Pinjam untuk Pengunjung
Route::post('/pinjam/{id}', function ($id) {
    $barang = Barang::findOrFail($id);
    if ($barang->stok > 0) {
        $barang->decrement('stok');
        return back()->with('success', 'Berhasil meminjam ' . $barang->nama_barang);
    }
    return back()->with('error', 'Maaf, stok habis!');
})->name('barangs.pinjam');

// Proteksi Owner Panel (Hanya bisa diakses jika sudah login)
Route::middleware(['web'])->group(function () {
    Route::get('/admin/panel', function() {
        if (!session('is_owner')) return redirect('/')->with('showLogin', true);
        $barangs = Barang::all();
        return view('barangs.index', compact('barangs'));
    })->name('barangs.index');

    Route::resource('barangs', BarangController::class)->except(['index']);
    Route::post('/barangs/{id}/tambah-stok', [BarangController::class, 'tambahStok'])->name('barangs.tambahStok');
});