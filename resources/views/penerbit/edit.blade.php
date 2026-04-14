<!DOCTYPE html>
<html>
<head>
    <title>Edit Penerbit</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="p-4 bg-light">

<div class="container">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Edit Penerbit</h3>

            <a href="/penerbit" class="btn btn-secondary mb-3">Kembali</a>

            @foreach($penerbit as $p)
            <form action="/penerbit/update" method="post">
                {{ csrf_field() }}
                <input type="hidden" name="id_penerbit" value="{{ $p->id_penerbit }}">

                <div class="mb-3">
                    <label>Nama Penerbit</label>
                    <input type="text" name="namapenerbit" value="{{ $p->namapenerbit }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kota</label>
                    <input type="text" name="kota" value="{{ $p->kota }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="{{ $p->isbn }}" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Simpan Perubahan</button>
            </form>
            @endforeach
        </div>
    </div>
</div>

</body>
</html>
