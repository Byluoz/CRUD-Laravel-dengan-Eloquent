@extends('layouts.perpustakaan')

@section('judul','Tambah Siswa')

@section('konten')
<h4>Tambah Siswa</h4>

<form action="/siswa/store" method="post">
    @csrf
    <input type="text" name="nis" class="form-control mb-2" placeholder="NIS">
    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama">
    <input type="text" name="kelas" class="form-control mb-2" placeholder="Kelas">
    <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat">
    <input type="text" name="hp" class="form-control mb-2" placeholder="HP">
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
