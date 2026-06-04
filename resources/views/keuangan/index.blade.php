@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Laporan Keuangan Logistik</h3>
        <p class="text-muted mb-0 fs-6">Riwayat pengeluaran dana untuk barang masuk SITARIS</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 rounded-3 bg-success text-white shadow-sm" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2 text-white-50 tracking-wider" style="font-size: 0.8rem;">TOTAL PENGELUARAN KESELURUHAN</h6>
                <h2 class="fw-bolder mb-0">Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card border rounded-3 bg-white mb-5">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="text-muted fw-bold tracking-wider py-3 ps-4" style="font-size: 0.75rem; width: 5%;">NO</th>
                        <th class="text-muted fw-bold tracking-wider py-3" style="font-size: 0.75rem;">TANGGAL</th>
                        <th class="text-muted fw-bold tracking-wider py-3" style="font-size: 0.75rem;">NAMA BARANG</th>
                        <th class="text-muted fw-bold tracking-wider py-3" style="font-size: 0.75rem;">SUPPLIER</th>
                        <th class="text-muted fw-bold tracking-wider py-3 text-center" style="font-size: 0.75rem;">JUMLAH</th>
                        <th class="text-muted fw-bold tracking-wider py-3 text-end" style="font-size: 0.75rem;">HARGA SATUAN</th>
                        <th class="text-muted fw-bold tracking-wider py-3 pe-4 text-end" style="font-size: 0.75rem;">TOTAL BIAYA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $index => $t)
                    <tr>
                        <td class="ps-4 text-secondary">{{ $index + 1 }}</td>
                        <td class="text-secondary">{{ date('d M Y', strtotime($t['tanggal_masuk'] ?? $t['created_at'])) }}</td>
                        
                        {{-- Mengambil nama barang dari relasi API --}}
                        <td class="fw-medium text-slate">{{ $t['barang']['nama_barang'] ?? 'Barang Dihapus' }}</td>
                        
                        {{-- Mengambil nama supplier dari relasi API --}}
                        <td class="text-secondary">{{ $t['supplier']['nama_supplier'] ?? 'Supplier Dihapus' }}</td>
                        
                        <td class="text-secondary text-center">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1">{{ $t['jumlah'] }}</span>
                        </td>
                        <td class="text-secondary text-end">Rp {{ number_format($t['harga_satuan'] ?? 0, 0, ',', '.') }}</td>
                        <td class="fw-bold text-success pe-4 text-end">Rp {{ number_format($t['total_harga'] ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Belum ada riwayat transaksi barang masuk yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection