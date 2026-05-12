@extends('layout')

@section('content')
<div class="text-center py-4">
    <h1 class="display-5 fw-bold mb-2">Katalog <span class="text-primary">Botol</span></h1>
    <p class="text-muted">Pilih botol favoritmu dan pinjam sekarang.</p>
</div>

<div class="row g-4 mt-2">
    @foreach($barangs as $b)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 p-3 border-0 shadow-sm">
            <div class="mx-auto my-3" style="width: 80px; height: 80px; background: {{ $b->warna }}; border-radius: 50%; border: 6px solid #f8f9fa; box-shadow: 0 10px 20px rgba(0,0,0,0.05);"></div>
            <div class="card-body p-0 text-center">
                <h5 class="fw-bold mb-1">{{ $b->nama_barang }}</h5>
                <p class="badge bg-light text-dark mb-3 border">Ukuran: {{ $b->ukuran }}</p>
                
                <div class="mb-4">
                    <h6 class="text-muted small mb-1">Stok Tersedia</h6>
                    <h4 class="fw-bold {{ $b->stok > 0 ? 'text-success' : 'text-danger' }}">{{ $b->stok }} <span class="fs-6 fw-normal">Pcs</span></h4>
                </div>

                <form action="{{ route('barangs.pinjam', $b->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-custom {{ $b->stok > 0 ? 'btn-primary text-white' : 'btn-secondary' }} w-100" {{ $b->stok > 0 ? '' : 'disabled' }}>
                        {{ $b->stok > 0 ? 'Pinjam Sekarang' : 'Stok Habis' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection