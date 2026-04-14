<h2>Detail Peminjaman Buku</h2>
<a href="/pinjamdetail/tambah">Tambah</a>

<table border="1">
<tr>
    <th>No</th>
    <th>ID Pinjam</th>
    <th>Judul Buku</th>
    <th>Waktu Pinjam</th>
    <th>Aksi</th>
</tr>

@foreach($detail as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->id_pinjam }}</td>
    <td>{{ $d->judul }}</td>
    <td>{{ $d->waktu_pinjam }}</td>
    <td>
        <a href="/pinjamdetail/hapus/{{ $d->id_pinjamdetail }}">Hapus</a>
    </td>
</tr>
@endforeach
</table>
