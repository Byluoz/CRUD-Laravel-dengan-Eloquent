@extends('layouts.perpustakaan')

@section('judul', 'Data Petugas')

@section('konten')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Data Petugas</h4>
            <a href="/petugas/tambah" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>NIP</th>
                    <th>Nama Petugas</th>
                    <th>HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($petugas as $p)
                <tr>
                    <td>{{ $p->nip }}</td>
                    <td>{{ $p->nama_petugas }}</td>
                    <td>{{ $p->hp_petugas }}</td>
                    <td>
                        <a href="/petugas/edit/{{ $p->id_petugas }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/petugas/hapus/{{ $p->id_petugas }}"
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
