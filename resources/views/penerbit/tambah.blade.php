<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penerbit</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="p-4">

<div class="container">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Tambah Penerbit</h3>

            <a href="/penerbit" class="btn btn-secondary mb-3">Kembali</a>

            <form action="/penerbit/store" method="post">
                {{ csrf_field() }}

                <div class="mb-3">
                    <label>Nama Penerbit</label>
                    <input type="text" name="namapenerbit" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kota</label>
                    <input type="text" name="kota" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>ISBN</label>
                    <input type="text" name="isbn" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Simpan</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
