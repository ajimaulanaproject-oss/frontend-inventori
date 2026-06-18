<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventori Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="/dashboard">SITARIS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ps-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard') ? 'fw-bold text-white' : '' }}" href="/dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('kategori*') ? 'fw-bold text-white' : '' }}" href="/kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('barang') || Request::is('barang/*') ? 'fw-bold text-white' : '' }}" href="/barang">Data Barang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('supplier*') ? 'fw-bold text-white' : '' }}" href="/supplier">Supplier</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('keuangan*') ? 'fw-bold text-white' : '' }}" href="/keuangan">Keuangan</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Request::is('barang-masuk*') || Request::is('barang-keluar*') ? 'fw-bold text-white' : '' }}" href="#" role="button" data-bs-toggle="dropdown">Transaksi</a>
                        <ul class="dropdown-menu rounded-0 border mt-0">
                            <li><a class="dropdown-item py-2 {{ Request::is('barang-masuk*') ? 'fw-bold bg-light' : '' }}" href="/barang-masuk">Barang Masuk</a></li>
                            <li><a class="dropdown-item py-2 {{ Request::is('barang-keluar*') ? 'fw-bold bg-light' : '' }}" href="/barang-keluar">Barang Keluar</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item d-flex align-items-center">
                        <span class="text-light me-4 fw-medium">{{ session('user_name') ?? 'Admin SITARIS' }}</span>
                        <a href="/logout" class="btn btn-sm btn-outline-light rounded-1 px-4">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>