<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerbitController extends Controller
{
    public function index() {
        $penerbit = DB::table('tbl_penerbit')->get();
        return view('penerbit.index', compact('penerbit'));
    }

    public function tambah() {
        return view('penerbit.tambah');
    }

    public function store(Request $r) {
        DB::table('tbl_penerbit')->insert([
            'nama_penerbit' => $r->nama_penerbit
        ]);
        return redirect('/penerbit');
    }

    public function hapus($id) {
        DB::table('tbl_penerbit')->where('idpenerbit',$id)->delete();
        return redirect('/penerbit');
    }
}

