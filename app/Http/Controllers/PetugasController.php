<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = DB::table('tbl_petugas')->get();
        return view('petugas.index', compact('petugas'));

    }

    public function tambah()
    {
        return view('petugas.tambah');
    }

    public function store(Request $request)
    {
        DB::table('tbl_petugas')->insert([
            'nip'         => $request->nip,
            'namapetugas' => $request->nama_petugas,
            'username'    => $request->username,
            'password'    => bcrypt($request->password) // aman
        ]);

        return redirect('/petugas');
    }

    public function hapus($id)
    {
        DB::table('tbl_petugas')
            ->where('idpetugas', $id)
            ->delete();

        return redirect('/petugas');
    }
}
