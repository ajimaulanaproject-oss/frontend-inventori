@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom border-secondary border-opacity-25">
    <div>
        <h3 class="fw-bolder text-slate mb-1">Data Kategori</h3>
        <p class="text-muted mb-0 fs-6">Kelola klasifikasi barang inventaris Anda</p>
    </div>
    <div>
        <a href="/kategori/create" class="btn btn-success px-4 rounded-pill fw-medium tracking-wide">
            + Tambah Kategori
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
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem; width: 25%;">Nama Kategori</th>
                        <th class="py-3 text-muted text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem;">Deskripsi</th>
                        <th class="pe-4 py-3 text-muted text-uppercase fw-bold tracking-wider text-end" style="font-size: 0.75rem; width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori as $index => $kat)
                    <tr class="border-bottom">
                        <td class="ps-4 py-3 text-muted">{{ $index + 1 }}</td>
                        <td class="py-3 fw-semibold text-slate">{{ $kat['nama_kategori'] }}</td>
                        <td class="py-3 text-muted">{{ $kat['deskripsi'] ?? '-' }}</td>
                        <td class="pe-4 py-3 text-end">
                            
<!-- Mengubah gap-0 menjadi gap-2 untuk memberikan jarak antar tombol -->
<div class="d-flex justify-content-end gap-2" style="width: fit-content; float: right;">
    
    <!-- Tombol Edit dengan border radius normal (rounded-2) agar tiap sudutnya melengkung -->
    <a href="/kategori/{{ $kat['id'] }}/edit" class="btn btn-sm btn-outline-secondary px-3 rounded-2">Edit</a>
    
    <!-- Form Hapus -->
    <form action="/kategori/{{ $kat['id'] }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
        @csrf
        @method('DELETE')
        <!-- Tombol Hapus dengan border radius normal (rounded-2) -->
        <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2">Hapus</button>
    </form>

</div>

                        </td>
                    </tr>
                    @endforeach

                    @if(empty($kategori))
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Belum ada data kategori.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection