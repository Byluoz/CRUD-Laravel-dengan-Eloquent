<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PinjamDetailController extends Controller
{
    public function index()
    {
        $detail = DB::table('tbl_pinjamdetail')
            ->join('tbl_pinjam', 'tbl_pinjamdetail.id_pinjam', '=', 'tbl_pinjam.id_pinjam')
            ->join('tbl_buku', 'tbl_pinjamdetail.id_buku', '=', 'tbl_buku.id_buku')
            ->select(
                'tbl_pinjamdetail.*',
                'tbl_pinjam.waktu_pinjam',
                'tbl_buku.judul'
            )
            ->get();

        return view('pinjamdetail.index', compact('detail'));
    }

    public function tambah()
    {
        $pinjam = DB::table('tbl_pinjam')->get();
        $buku   = DB::table('tbl_buku')->get();

        return view('pinjamdetail.tambah', compact('pinjam', 'buku'));
    }

    public function store(Request $request)
    {
        DB::table('tbl_pinjamdetail')->insert([
            'id_pinjam' => $request->id_pinjam,
            'id_buku'   => $request->id_buku,
            'created_at'=> now()
        ]);

        return redirect('/pinjamdetail');
    }

    public function hapus($id)
    {
        DB::table('tbl_pinjamdetail')
            ->where('id_pinjamdetail', $id)
            ->delete();

        return redirect('/pinjamdetail');
    }
}
