@extends('layouts.perpustakaan')

@section('judul','Tambah Petugas')

@section('konten')
<h4>Tambah Petugas</h4>

<form action="/petugas/store" method="post">
    @csrf

    <input type="text" name="nip" class="form-control mb-2" placeholder="NIP" required>

    <input type="text" name="namapetugas" class="form-control mb-2" placeholder="Nama Petugas" required>

    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

    <button class="btn btn-success">Simpan</button>
    <a href="/petugas" class="btn btn-secondary">Kembali</a>
</form>
@endsection
