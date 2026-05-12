<h1>Edit Botol Minum</h1>

<form action="{{ route('barangs.update', $barang->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Barang</label><br>
    <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}"><br><br>

    <label>Ukuran</label><br>
    <select name="ukuran">
        <option value="Kecil" {{ $barang->ukuran == 'Kecil' ? 'selected' : '' }}>Kecil</option>
        <option value="Sedang" {{ $barang->ukuran == 'Sedang' ? 'selected' : '' }}>Sedang</option>
        <option value="Besar" {{ $barang->ukuran == 'Besar' ? 'selected' : '' }}>Besar</option>
    </select><br><br>

    <label>Warna</label><br>
    <select name="warna">
        <option value="Hitam" {{ $barang->warna == 'Hitam' ? 'selected' : '' }}>Hitam</option>
        <option value="Putih" {{ $barang->warna == 'Putih' ? 'selected' : '' }}>Putih</option>
    </select><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" value="{{ $barang->stok }}"><br><br>

    <button type="submit">Update</button>
</form>

<br> 
<a href="{{ route('barangs.index') }}">Kembali</a>
