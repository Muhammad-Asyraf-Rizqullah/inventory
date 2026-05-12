@extends('layout')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Data Barang</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('barangs.create') }}" class="btn btn-success">+ Tambah Botol</a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Nama</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangs as $b)
                <tr>
                    <td class="ps-4">{{ $b->nama_barang }}</td>
                    <td>{{ $b->ukuran }}</td>
                    <td>
                        <span style="display:inline-block; width:15px; height:15px; border-radius:50%; background:{{ $b->warna }}; border:1px solid #ddd;"></span>
                        {{ $b->warna }}
                    </td>
                    <td class="text-center">{{ $b->stok }}</td>
                    <td class="text-center">
                        <form action="{{ route('barangs.tambahStok', $b->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="jumlah" value="1">
                            <button type="submit" class="btn btn-sm btn-outline-primary">+1</button>
                        </form>
                        <a href="{{ route('barangs.edit', $b->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                        <form action="{{ route('barangs.destroy', $b->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection