<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function index() {
        $buku = DB::table('tbl_buku')
            ->join('tbl_penulis', 'tbl_buku.id_penulis', '=', 'tbl_penulis.id_penulis')
            ->join('tbl_penerbit', 'tbl_buku.id_penerbit', '=', 'tbl_penerbit.id_penerbit')
            ->select('tbl_buku.*', 'tbl_penulis.namapenulis', 'tbl_penerbit.namapenerbit')
            ->get();
        return view('buku.index', compact('buku'));
    }

    public function tambah() {
        $penulis  = DB::table('tbl_penulis')->get();
        $penerbit = DB::table('tbl_penerbit')->get();
        return view('buku.tambah', compact('penulis', 'penerbit'));
    }

    public function store(Request $r) {
        DB::table('tbl_buku')->insert([
            'kode_buku'   => $r->kode_buku,
            'judul'       => $r->judul,
            'id_penulis'  => $r->id_penulis,
            'id_penerbit' => $r->id_penerbit,
            'stok'        => $r->stok,
        ]);
        return redirect('/buku');
    }

    public function hapus($id) {
        DB::table('tbl_buku')->where('id_buku', $id)->delete();
        return redirect('/buku');
    }
}
