@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white p-3">
                <h4 class="mb-0 fw-bold">Tambah Botol Baru</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('barangs.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Botol Minum Tumbler" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ukuran</label>
                            <select name="ukuran" class="form-select">
                                <option value="Kecil">Kecil</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Besar">Besar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Warna</label>
                            <select name="warna" class="form-select">
                                <option value="Hitam">Hitam</option>
                                <option value="Putih">Putih</option>
                                <option value="Biru">Biru</option>
                                <option value="Merah">Merah</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" min="0" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-pro">Simpan Data</button>
                        <a href="{{ route('barangs.index') }}" class="btn btn-light btn-pro border">Kembali ke List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection