<h2>Tambah Detail Pinjam</h2>

<form action="/pinjamdetail/store" method="post">
@csrf

<label>Pinjam</label>
<select name="id_pinjam">
@foreach($pinjam as $p)
<option value="{{ $p->id_pinjam }}">
    {{ $p->id_pinjam }} - {{ $p->waktu_pinjam }}
</option>
@endforeach
</select><br>

<label>Buku</label>
<select name="id_buku">
@foreach($buku as $b)
<option value="{{ $b->id_buku }}">{{ $b->judul }}</option>
@endforeach
</select><br>

<button type="submit">Simpan</button>
</form>
