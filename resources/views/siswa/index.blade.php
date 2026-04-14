@extends('layouts.perpustakaan')

@section('judul','Data Siswa')

@section('konten')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Data Siswa</h4>
            <a href="/siswa/tambah" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($siswa as $s)
    <tr>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas }}</td>
        <td>{{ $s->alamat }}</td>
        <td>{{ $s->hp }}</td>
        <td>
            <a href="/siswa/edit/{{ $s->idsiswa }}" class="btn btn-warning btn-sm">Edit</a>
            <a href="/siswa/hapus/{{ $s->idsiswa }}"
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
