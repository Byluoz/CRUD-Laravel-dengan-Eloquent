@extends('layouts.perpustakaan')

@section('judul', 'Data Penulis')

@section('konten')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Data Penulis</h4>
            <a href="/penulis/tambah" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nama Penulis</th>
                    <th>HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($penulis as $p)
                <tr>
                    <td>{{ $p->namapenulis }}</td>
                    <td>{{ $p->hppenulis }}</td>
                    <td>
                        <a href="/penulis/edit/{{ $p->id_penulis }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/penulis/hapus/{{ $p->id_penulis }}"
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
