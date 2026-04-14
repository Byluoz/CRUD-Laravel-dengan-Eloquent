<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Peminjaman</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow">
                <div class="card-body">

                    <h4 class="fw-bold mb-4 text-center">Edit Peminjaman</h4>

                    <a href="/pinjam" class="btn btn-secondary mb-3">
                        Kembali
                    </a>

                    <form action="/pinjam/update" method="post">
                        @csrf

                        <input type="hidden" name="id_pinjam" value="{{ $pinjam->id_pinjam }}">

                        <!-- Siswa -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Siswa</label>
                            <select name="id_siswa" class="form-select" required>
                                @foreach($siswa as $s)
                                    <option value="{{ $s->idsiswa }}"
                                        {{ $s->idsiswa == $pinjam->id_siswa ? 'selected' : '' }}>
                                        {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Petugas -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Petugas</label>
                            <select name="id_petugas" class="form-select" required>
                                @foreach($petugas as $p)
                                    <option value="{{ $p->id_petugas }}"
                                        {{ $p->id_petugas == $pinjam->id_petugas ? 'selected' : '' }}>
                                        {{ $p->nama_petugas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
