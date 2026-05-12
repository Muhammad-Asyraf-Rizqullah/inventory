<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotolKu | Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; color: #2d3436; }
        .navbar { background: rgba(255, 255, 255, 0.9) !important; backdrop-filter: blur(10px); border-bottom: 1px solid #e1e8ed; }
        .btn-custom { border-radius: 10px; padding: 8px 20px; font-weight: 600; transition: all 0.3s ease; border: none; }
        .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 16px; transition: all 0.3s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="/">📦 BOTOLKU</a>
        <div class="d-flex align-items-center">
            <a href="/" class="nav-link me-3 fw-semibold">Beranda</a>
            @if(session('is_owner'))
                <a href="{{ route('barangs.index') }}" class="btn btn-custom btn-primary me-2 text-white">Owner Panel</a>
                <form action="{{ route('owner.logout') }}" method="POST" class="d-inline"> @csrf <button class="btn btn-custom btn-outline-danger">Logout</button></form>
            @else
                <button class="btn btn-custom btn-dark" data-bs-toggle="modal" data-bs-target="#loginModal">Owner Login</button>
            @endif
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success')) <div class="alert alert-success border-0 shadow-sm rounded-4">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger border-0 shadow-sm rounded-4">{{ session('error') }}</div> @endif
    @yield('content')
</div>

<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Akses Owner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('owner.login') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted small">Masukkan password untuk mengelola stok barang.</p>
                    <input type="password" name="password" class="form-control rounded-3" placeholder="Password" required>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-custom btn-primary w-100 text-white">Buka Panel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>