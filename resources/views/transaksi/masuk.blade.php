@extends('layouts.app')

@section('content')
<style>
    body { background-color: #f8f9fa !important; }
    .text-slate { color: #334155; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Form Barang Masuk</h3>
        <p class="text-muted mb-0 fs-6">Catat penambahan stok dan pengeluaran dana ke sistem</p>
    </div>
    <a href="/barang" class="btn btn-outline-secondary px-4 rounded-1 fw-medium">
        Batal / Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border rounded-3 bg-white h-100">
            <div class="card-header bg-transparent border-bottom py-3 px-4">
                <h6 class="fw-bold text-slate mb-0">Detail Transaksi Logistik</h6>
            </div>
            <div class="card-body p-4 pb-5">
                
                @if(session('error'))
                    <div class="alert alert-danger rounded-3 mb-4">{{ session('error') }}</div>
                @endif

                <form action="/barang-masuk" method="POST">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">PILIH BARANG <span class="text-danger">*</span></label>
                            <select name="barang_id" class="form-select rounded-1" required>
                                <option value="">-- Silakan Pilih Barang --</option>
                                @foreach($barang as $item)
                                    <option value="{{ $item['id'] }}">{{ $item['nama_barang'] }} (Sisa: {{ $item['stok'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">SUPPLIER / PEMASOK <span class="text-danger">*</span></label>
                            <select name="supplier_id" class="form-select rounded-1" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($supplier as $sup)
                                    <option value="{{ $sup['id'] }}">{{ $sup['nama_supplier'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">JUMLAH MASUK <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" class="form-control rounded-1" placeholder="0" min="1" required>
                        </div>
                        <div class="col-md-4 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">HARGA BELI SATUAN <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-1">Rp</span>
                                <input type="number" name="harga_satuan" class="form-control rounded-end-1" placeholder="0" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">TANGGAL MASUK <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_masuk" class="form-control rounded-1" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">KETERANGAN TAMBAHAN</label>
                        <textarea name="keterangan" class="form-control rounded-1" rows="3" placeholder="Contoh: Barang datang via kurir logistik dalam kondisi baik."></textarea>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4 mt-2">
                        <button type="submit" class="btn btn-success px-5 py-2 rounded-1 fw-bold tracking-wide">Simpan Transaksi</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    
    <div class="col-lg-4 d-none d-lg-block">
        <div class="card border rounded-3 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold text-slate mb-3">Panduan Pengisian</h6>
                <ul class="text-muted small ps-3 mb-0" style="line-height: 1.8;">
                    <li>Pastikan barang dan supplier sudah terdaftar di Master Data.</li>
                    <li>Sistem akan otomatis mengalikan <strong>Jumlah</strong> dengan <strong>Harga Satuan</strong> untuk menghitung Total Keuangan.</li>
                    <li>Stok barang utama akan otomatis bertambah setelah disimpan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection