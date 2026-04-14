<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="p-4">

<div class="container">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Tambah Buku</h3>

            <a href="/buku" class="btn btn-secondary mb-3">Kembali</a>

            <form action="/buku/store" method="post">
                {{ csrf_field() }}

                <div class="mb-3">
                    <label>Kode Buku</label>
                    <input type="text" name="kode_buku" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Penulis</label>
                    <select name="id_penulis" class="form-control" required>
                        @foreach($penulis as $p)
                        <option value="{{ $p->id_penulis }}">{{ $p->namapenulis }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Penerbit</label>
                    <select name="id_penerbit" class="form-control" required>
                        @foreach($penerbit as $pn)
                        <option value="{{ $pn->id_penerbit }}">{{ $pn->namapenerbit }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Simpan</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
