@extends('layouts.perpustakaan')

@section('judul', 'Data Peminjaman')

@section('konten')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Data Peminjaman</h4>
            <a href="/pinjam/tambah" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Petugas</th>
                    <th>Waktu Pinjam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($pinjam as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_siswa }}</td>
                    <td>{{ $p->nama_petugas }}</td>
                    <td>{{ $p->waktu_pinjam }}</td>
                    <td>
                        <a href="/pinjam/edit/{{ $p->id_pinjam }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/pinjam/hapus/{{ $p->id_pinjam }}"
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
