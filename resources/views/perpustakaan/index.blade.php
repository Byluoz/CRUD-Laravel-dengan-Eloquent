@extends('layouts.perpustakaan')

@section('judul_halaman', 'Dashboard Perpustakaan')

@section('konten')
<h3 class="mb-4">Menu Perpustakaan</h3>

<div class="list-group">
    <a href="{{ url('perpustakaan/siswa') }}" class="list-group-item list-group-item-action">Data Siswa</a>
    <a href="{{ url('perpustakaan/petugas') }}" class="list-group-item list-group-item-action">Data Petugas</a>
    <a href="{{ url('perpustakaan/penulis') }}" class="list-group-item list-group-item-action">Data Penulis</a>
    <a href="{{ url('perpustakaan/penerbit') }}" class="list-group-item list-group-item-action">Data Penerbit</a>
    <a href="{{ url('perpustakaan/buku') }}" class="list-group-item list-group-item-action">Data Buku</a>
    <a href="{{ url('perpustakaan/pinjam') }}" class="list-group-item list-group-item-action">Peminjaman</a>
    <a href="{{ url('perpustakaan/pinjamdetail') }}" class="list-group-item list-group-item-action">Detail Peminjaman</a>
</div>
@endsection
