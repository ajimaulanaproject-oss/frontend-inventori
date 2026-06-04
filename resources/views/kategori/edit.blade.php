@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Edit Kategori</h3>
        <p class="text-muted mb-0 fs-6">Perbarui informasi klasifikasi barang</p>
    </div>
    <div>
        <a href="/kategori" class="btn btn-outline-secondary px-4 rounded-pill fw-medium tracking-wide">
            Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card border rounded-3 bg-white mb-5">
            <div class="card-body p-4">
                
                @if(session('error'))
                    <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                @endif

                <form action="/kategori/{{ $kategori['id'] }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">NAMA KATEGORI</label>
                        <input type="text" name="nama_kategori" class="form-control rounded-1" value="{{ $kategori['nama_kategori'] }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">DESKRIPSI</label>
                        <textarea name="deskripsi" class="form-control rounded-1" rows="3">{{ $kategori['deskripsi'] }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success px-4 rounded-1 fw-medium">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection