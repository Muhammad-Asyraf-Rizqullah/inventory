@extends('layouts.app')

@section('content')

<div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h4 class="mb-0">Data Botol Minum</h4>
        <a href="{{ route('barangs.create') }}" class="btn btn-light btn-sm">
            + Tambah Botol
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th>Stok</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                <tr>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ $barang->ukuran }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $barang->warna }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-success">
                            {{ $barang->stok }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('barangs.edit', $barang->id) }}" 
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <form action="{{ route('barangs.destroy', $barang->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-muted">
                        Belum ada data botol
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
