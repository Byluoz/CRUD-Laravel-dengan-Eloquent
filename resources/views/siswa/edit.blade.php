<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>

<div class="container mt-4">
    <h4>Edit Siswa</h4>

    <form action="/siswa/update" method="post">
        @csrf
        <input type="hidden" name="idsiswa" value="{{ $siswa->idsiswa }}">

        <input type="text" name="nis" value="{{ $siswa->nis }}" class="form-control mb-2">
        <input type="text" name="nama" value="{{ $siswa->nama }}" class="form-control mb-2">
        <input type="text" name="kelas" value="{{ $siswa->kelas }}" class="form-control mb-2">
        <input type="text" name="alamat" value="{{ $siswa->alamat }}" class="form-control mb-2">
        <input type="text" name="hp" value="{{ $siswa->hp }}" class="form-control mb-2">

        <button class="btn btn-primary">Update</button>
        <a href="/siswa" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
