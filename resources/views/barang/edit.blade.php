@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Edit Data Barang</h3>
        <p class="text-muted mb-0 fs-6">Ubah rincian informasi inventaris</p>
    </div>
    <div>
        <a href="/barang" class="btn btn-outline-secondary px-4 rounded-pill fw-medium tracking-wide">Batal / Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border rounded-3 bg-white mb-5">
            <div class="card-body p-4">
                
                @if(session('error'))
                    <div class="alert alert-danger rounded-3 mb-4">{{ session('error') }}</div>
                @endif

                <!-- Mengarah ke rute update dengan ID barang -->
                <form action="/barang/{{ $barang['id'] }}" method="POST">
                    @csrf
                    @method('PUT') <!-- Wajib untuk metode Edit -->
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">NAMA BARANG <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control rounded-1" value="{{ $barang['nama_barang'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">KATEGORI <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select rounded-1" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <!-- Logika untuk memilih kategori yang sebelumnya sudah tersimpan -->
                                    <option value="{{ $kat['id'] }}" {{ $barang['kategori_id'] == $kat['id'] ? 'selected' : '' }}>
                                        {{ $kat['nama_kategori'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">STOK SAAT INI <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control rounded-1" value="{{ $barang['stok'] }}" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">SATUAN <span class="text-danger">*</span></label>
                            <input type="text" name="satuan" class="form-control rounded-1" value="{{ $barang['satuan'] }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4 mt-2">
                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-1 fw-bold tracking-wide">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection