@extends('layouts.perpustakaan')

@section('judul', 'Data Penerbit')

@section('konten')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Data Penerbit</h4>
            <a href="/penerbit/tambah" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>ISBN</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($penerbit as $p)
                <tr>
                    <td>{{ $p->namapenerbit }}</td>
                    <td>{{ $p->kota }}</td>
                    <td>{{ $p->isbn }}</td>
                    <td>
                        <a href="/penerbit/edit/{{ $p->id_penerbit }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/penerbit/hapus/{{ $p->id_penerbit }}"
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
