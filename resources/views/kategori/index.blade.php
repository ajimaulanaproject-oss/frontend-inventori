@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-success mb-0">Data Kategori</h4>
            <button class="btn btn-success">+ Tambah Kategori</button>
        </div>

        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['nama_kategori'] }}</td>
                    <td>{{ $item['deskripsi'] }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-warning">✏️</button>
                        <button class="btn btn-sm btn-outline-danger">🗑️</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection