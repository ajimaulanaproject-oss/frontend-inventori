@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Master Data Supplier</h3>
        <p class="text-muted mb-0 fs-6">Kelola daftar pemasok barang untuk inventaris SLB</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border rounded-3 bg-white">
            <div class="card-header bg-transparent border-bottom py-3 px-4">
                <h6 class="fw-bold text-slate mb-0">Tambah Supplier Baru</h6>
            </div>
            <div class="card-body p-4">
                
                @if(session('success'))
                    <div class="alert alert-success rounded-2 py-2 mb-3">{{ session('success') }}</div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger rounded-2 py-2 mb-3">{{ session('error') }}</div>
                @endif

                <form action="/supplier" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">NAMA SUPPLIER <span class="text-danger">*</span></label>
                        <input type="text" name="nama_supplier" class="form-control rounded-1" placeholder="Contoh: CV. Logistik Makmur" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">KONTAK / NO. HP</label>
                        <input type="text" name="kontak" class="form-control rounded-1" placeholder="0812-XXXX-XXXX">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">ALAMAT LENGKAP</label>
                        <textarea name="alamat" class="form-control rounded-1" rows="3" placeholder="Alamat toko atau perusahaan..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 rounded-1 fw-bold tracking-wide">Simpan Supplier</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border rounded-3 bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-muted fw-bold tracking-wider py-3 ps-4" style="font-size: 0.75rem; width: 5%;">NO</th>
                                <th class="text-muted fw-bold tracking-wider py-3" style="font-size: 0.75rem;">NAMA SUPPLIER</th>
                                <th class="text-muted fw-bold tracking-wider py-3" style="font-size: 0.75rem;">KONTAK</th>
                                <th class="text-muted fw-bold tracking-wider py-3 pe-4" style="font-size: 0.75rem;">ALAMAT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier as $index => $sup)
                            <tr>
                                <td class="ps-4 text-secondary">{{ $index + 1 }}</td>
                                <td class="fw-medium text-slate">{{ $sup['nama_supplier'] }}</td>
                                <td class="text-secondary">{{ $sup['kontak'] ?? '-' }}</td>
                                <td class="text-secondary pe-4">{{ $sup['alamat'] ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    Belum ada data supplier di sistem.<br>Silakan tambahkan melalui form di samping.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection