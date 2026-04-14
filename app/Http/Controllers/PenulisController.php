<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenulisController extends Controller
{
    public function index() {
        $penulis = DB::table('tbl_penulis')->get();
        return view('penulis.index', compact('penulis'));
    }

    public function tambah() {
        return view('penulis.tambah');
    }

    public function store(Request $r) {
        DB::table('tbl_penulis')->insert([
            'nama_penulis' => $r->nama_penulis
        ]);
        return redirect('/penulis');
    }

    public function edit($id) {
    $penulis = DB::table('tbl_penulis')->where('id_penulis', $id)->first();
    return view('penulis.edit', compact('penulis'));
}

public function update(Request $r, $id) {
    DB::table('tbl_penulis')->where('id_penulis', $id)->update([
        'namapenulis' => $r->namapenulis,
        'hppenulis'   => $r->hppenulis,
    ]);
    return redirect('/penulis');
}

public function hapus($id) {
    DB::table('tbl_penulis')->where('id_penulis', $id)->delete();
    return redirect('/penulis');
}
}
