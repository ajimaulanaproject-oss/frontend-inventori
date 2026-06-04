@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Dashboard</h3>
        <p class="text-muted mb-0 fs-6">Sistem Informasi Inventaris</p>
    </div>
    <div>
        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-4 py-2 rounded-pill fs-6 fw-medium">
            {{ date('d M Y') }}
        </span>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="card border rounded-3 bg-white h-100">
            <div class="card-body p-4">
                <p class="text-muted fw-bold tracking-wider text-uppercase mb-3" style="font-size: 0.75rem;">Total Barang</p>
                <div class="d-flex align-items-baseline gap-2">
                    <h1 class="fw-bolder text-dark mb-0" style="font-size: 2.5rem;">{{ $total_barang ?? 0 }}</h1>
                    <span class="text-muted fs-5">Item</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border rounded-3 bg-white h-100">
            <div class="card-body p-4">
                <p class="text-muted fw-bold tracking-wider text-uppercase mb-3" style="font-size: 0.75rem;">Jenis Kategori</p>
                <div class="d-flex align-items-baseline gap-2">
                    <h1 class="fw-bolder text-dark mb-0" style="font-size: 2.5rem;">{{ $total_kategori ?? 0 }}</h1>
                    <span class="text-muted fs-5">Kategori</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border rounded-3 bg-white mb-5">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-slate">Data Barang Tersedia</h6>
        <a href="/barang" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0">
                <thead class="border-bottom bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 40%;">Nama Barang</th>
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 30%;">Stok Saat Ini</th>
                        <th class="pe-4 py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 30%;">Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $item)
                    <tr class="border-bottom">
                        <td class="ps-4 py-3 fw-bold text-dark">{{ $item['nama_barang'] }}</td>
                        <td class="py-3">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fs-6">{{ $item['stok'] }}</span>
                        </td>
                        
                        <td class="pe-4 py-3 text-muted">{{ $item['satuan']['nama_satuan'] ?? '-' }}</td>
                        
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">Belum ada data barang di sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection