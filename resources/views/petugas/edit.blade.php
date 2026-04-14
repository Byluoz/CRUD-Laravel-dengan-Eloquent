<!DOCTYPE html>
<html>
<head>
    <title>Edit Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 40px 0;
        }
        .form-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="form-container p-4 p-md-5">
                <h3 class="text-center mb-4 fw-bold">Edit Petugas</h3>

                <a href="/petugas" class="btn btn-secondary mb-4">Kembali</a>

                @foreach($petugas as $p)
                <form action="/petugas/update" method="post">
                    {{ csrf_field() }}
                    <input type="hidden" name="id_petugas" value="{{ $p->id_petugas }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIP</label>
                        <input type="text" name="nip" class="form-control form-control-lg"
                               value="{{ $p->nip }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Petugas</label>
                        <input type="text" name="nama_petugas" class="form-control form-control-lg"
                               value="{{ $p->nama_petugas }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">HP</label>
                        <input type="text" name="hp_petugas" class="form-control form-control-lg"
                               value="{{ $p->hp_petugas }}" required>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
                @endforeach

            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
