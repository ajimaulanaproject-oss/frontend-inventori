@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Data Barang</h3>
        <p class="text-muted mb-0 fs-6">Kelola master data inventaris dan ketersediaan stok</p>
    </div>
    <div>
        <a href="/barang/create" class="btn btn-success px-4 rounded-pill fw-medium tracking-wide">
            + Tambah Barang
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-success border-opacity-25 bg-success bg-opacity-10 text-success rounded-3 mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger rounded-3 mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="card border rounded-3 bg-white mb-5">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0">
                <thead class="border-bottom bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 5%;">No</th>
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 20%;">Kategori</th>
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 30%;">Nama Barang</th>
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 10%;">Stok</th>
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 15%;">Satuan</th>
                        <th class="pe-4 py-3 text-muted text-uppercase fw-bold tracking-wider text-end" style="font-size: 0.75rem; width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $index => $item)
                    <tr class="border-bottom">
                        <td class="ps-4 py-3 text-muted">{{ $index + 1 }}</td>
                        <td class="py-3 fw-medium text-slate">{{ $item['kategori']['nama_kategori'] ?? 'Tidak ada' }}</td>
                        <td class="py-3 fw-bold text-dark">{{ $item['nama_barang'] }}</td>
                        <td class="py-3">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fs-6">{{ $item['stok'] }}</span>
                        </td>
                        
                        <td class="py-3 text-muted">{{ $item['satuan']['nama_satuan'] ?? '-' }}</td>
                        
                        <td class="pe-4 py-3 text-end">
                            <div class="d-flex justify-content-end gap-2" style="width: fit-content; float: right;">
                                
                                <a href="/barang/{{ $item['id'] }}/edit" class="btn btn-sm btn-outline-secondary px-3 fw-medium rounded-2">Edit</a>
                                
                                <form action="/barang/{{ $item['id'] }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 fw-medium rounded-2">Hapus</button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data barang di sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection