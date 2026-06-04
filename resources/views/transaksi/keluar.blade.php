@extends('layouts.app')

@section('content')
<style>
    body { background-color: #f8f9fa !important; }
    .text-slate { color: #334155; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Form Barang Keluar</h3>
        <p class="text-muted mb-0 fs-6">Catat pengeluaran, pemakaian, atau peminjaman barang</p>
    </div>
    <a href="/barang" class="btn btn-outline-secondary px-4 rounded-1 fw-medium">
        Batal / Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border rounded-3 bg-white h-100">
            <div class="card-header bg-transparent border-bottom py-3 px-4">
                <h6 class="fw-bold text-slate mb-0">Detail Transaksi Keluar</h6>
            </div>
            <div class="card-body p-4 pb-5">
                
                @if(session('error'))
                    <div class="alert alert-danger rounded-3 mb-4 d-flex align-items-center">
                        <span class="me-2">⚠️</span> {{ session('error') }}
                    </div>
                @endif

                <form action="/barang-keluar" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">PILIH BARANG <span class="text-danger">*</span></label>
                        <select name="barang_id" class="form-select form-select-lg rounded-1 fs-6" required>
                            <option value="">-- Silakan Pilih Barang --</option>
                            @foreach($barang as $item)
                                <option value="{{ $item['id'] }}">{{ $item['nama_barang'] }} (Sisa Stok: {{ $item['stok'] }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">JUMLAH KELUAR <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" class="form-control form-control-lg rounded-1 fs-6" placeholder="0" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">TANGGAL KELUAR <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control form-control-lg rounded-1 fs-6" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">TUJUAN / LOKASI <span class="text-danger">*</span></label>
                        <input type="text" name="tujuan" class="form-control rounded-1" placeholder="Contoh: Ruang Guru, Kelas, atau Perpustakaan..." required>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">KETERANGAN TAMBAHAN</label>
                        <textarea name="keterangan" class="form-control rounded-1" rows="3" placeholder="Contoh: Dipinjam untuk alat peraga pengajaran, atau barang rusak..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4 mt-2">
                        <button type="submit" class="btn btn-danger px-5 py-2 rounded-1 fw-bold tracking-wide">Simpan & Kurangi Stok</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    
    <div class="col-lg-4 d-none d-lg-block">
        <div class="card border rounded-3 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold text-slate mb-3">Panduan Pengeluaran</h6>
                <ul class="text-muted small ps-3 mb-4" style="line-height: 1.8;">
                    <li>Pilih barang yang tersedia di dalam sistem inventaris.</li>
                    <li>Pastikan mengisi <strong>Tujuan/Lokasi</strong> agar pelacakan barang lebih mudah.</li>
                    <li>Stok barang akan <strong>otomatis berkurang</strong> setelah transaksi ini disimpan.</li>
                </ul>
                
                <div class="alert alert-warning border-warning border-opacity-25 bg-warning bg-opacity-10 py-2 px-3 rounded-2">
                    <small class="text-dark fw-medium d-block mb-1">🛡️ Smart Validation Aktif</small>
                    <small class="text-muted">Sistem akan otomatis menolak transaksi jika Anda memasukkan jumlah keluar yang <strong>melebihi sisa stok</strong> yang ada.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection