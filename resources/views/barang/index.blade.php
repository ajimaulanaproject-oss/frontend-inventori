@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-success mb-0">Data Barang</h4>
            <button class="btn btn-success">+ Tambah Barang</button>
        </div>

        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barang as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kategori']['nama_kategori'] ?? 'Tidak ada' }}</td>
                    <td>{{ $item['nama_barang'] }}</td>
                    <td>
                        <span class="badge bg-primary fs-6">{{ $item['stok'] }}</span>
                    </td>
                    <td>{{ $item['satuan'] }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-warning">✏️ Edit</button>
                        <button class="btn btn-sm btn-outline-danger">🗑️ Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection