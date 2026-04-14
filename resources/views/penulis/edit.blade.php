<!DOCTYPE html>
<html>
<head>
    <title>Edit Penulis</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            background-color: #f8f9fa;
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
                <h3 class="text-center fw-bold mb-4">Edit Penulis</h3>

                <a href="/penulis" class="btn btn-secondary mb-3">Kembali</a>

                {{-- ✅ Hapus foreach, langsung pakai $penulis --}}
                <form action="/penulis/update/{{ $penulis->id_penulis }}" method="post">
    {{ csrf_field() }}

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Penulis</label>
        <input type="text" name="namapenulis" class="form-control"
               value="{{ $penulis->namapenulis }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">HP Penulis</label>
        <input type="text" name="hppenulis" class="form-control"
               value="{{ $penulis->hppenulis }}" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
</form>

            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
