<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="p-4 bg-light">

<div class="container">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Edit Buku</h3>

            <a href="/buku" class="btn btn-secondary mb-3">Kembali</a>

            @foreach($buku as $b)
            <form action="/buku/update" method="post">
                {{ csrf_field() }}
                <input type="hidden" name="id_buku" value="{{ $b->id_buku }}">

                <div class="mb-3">
                    <label>Kode Buku</label>
                    <input type="text" name="kode_buku" value="{{ $b->kode_buku }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" value="{{ $b->judul }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Penulis</label>
                    <select name="id_penulis" class="form-control">
                        @foreach($penulis as $p)
                        <option value="{{ $p->id_penulis }}"
                            {{ $p->id_penulis == $b->id_penulis ? 'selected' : '' }}>
                            {{ $p->namapenulis }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Penerbit</label>
                    <select name="id_penerbit" class="form-control">
                        @foreach($penerbit as $pn)
                        <option value="{{ $pn->id_penerbit }}"
                            {{ $pn->id_penerbit == $b->id_penerbit ? 'selected' : '' }}>
                            {{ $pn->namapenerbit }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ $b->stok }}" class="form-control">
                </div>

                <button class="btn btn-primary w-100">Simpan Perubahan</button>
            </form>
            @endforeach
        </div>
    </div>
</div>

</body>
</html>
