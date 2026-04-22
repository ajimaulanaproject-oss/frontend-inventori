@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-success">Halo, {{ session('user_name') }}! 👋</h3>
    <p class="text-muted">Selamat datang di Dashboard Sistem Informasi Inventaris (SITARIS).</p>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm rounded-4 text-center py-4 h-100">
            <div class="card-body">
                <h1 class="display-4 fw-bold text-primary">{{ $totalBarang }}</h1>
                <p class="text-muted mb-0 fs-5">Total Jenis Barang</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm rounded-4 text-center py-4 h-100">
            <div class="card-body">
                <h1 class="display-4 fw-bold text-success">{{ $totalKategori }}</h1>
                <p class="text-muted mb-0 fs-5">Total Kategori</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="fw-bold">Barang Tersedia</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless table-hover">
            <thead class="text-muted border-bottom">
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach (array_slice($barang, 0, 5) as $item) <tr>
                    <td class="fw-bold">{{ $item['nama_barang'] }}</td>
                    <td><span class="badge bg-success rounded-pill">{{ $item['stok'] }}</span></td>
                    <td class="text-muted">{{ $item['satuan'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection