<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penulis</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            min-height: 100vh;
            padding: 40px 0;
        }
        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-container p-4">
                <h3 class="text-center fw-bold mb-4">Tambah Penulis</h3>

                <a href="/penulis" class="btn btn-secondary mb-3">Kembali</a>

                <form action="/penulis/store" method="post">
                    {{ csrf_field() }}

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Penulis</label>
                        <input type="text" name="namapenulis" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">HP Penulis</label>
                        <input type="text" name="hppenulis" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Simpan Data
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
