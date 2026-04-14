<!DOCTYPE html>
<html>
<head>
    <title>@yield('judul')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/perpustakaan">Perpustakaan</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/siswa">Siswa</a></li>
                <li class="nav-item"><a class="nav-link" href="/petugas">Petugas</a></li>
                <li class="nav-item"><a class="nav-link" href="/penulis">Penulis</a></li>
                <li class="nav-item"><a class="nav-link" href="/penerbit">Penerbit</a></li>
                <li class="nav-item"><a class="nav-link" href="/buku">Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/pinjam">Peminjaman</a></li>
            </ul>
        </div>
    </div>
</nav>

{{-- KONTEN --}}
<div class="container mt-4">
    @yield('konten')
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
