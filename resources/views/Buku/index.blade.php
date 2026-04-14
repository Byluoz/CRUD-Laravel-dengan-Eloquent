@extends('layouts.perpustakaan')

@section('judul', 'Data Buku')

@section('konten')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Data Buku</h4>
            <a href="/buku/tambah" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($buku as $b)
                <tr>
                    <td>{{ $b->kode_buku }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->namapenulis }}</td>
                    <td>{{ $b->namapenerbit }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>
                        <a href="/buku/edit/{{ $b->id_buku }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/buku/hapus/{{ $b->id_buku }}"
                           onclick="return confirm('Yakin hapus?')"
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
