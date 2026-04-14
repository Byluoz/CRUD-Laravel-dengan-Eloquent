<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    // tampil data
    public function index()
    {
        $siswa = DB::table('tbl_siswa')->get();
        return view('siswa.index', compact('siswa'));
    }

    // form tambah
    public function tambah()
    {
        return view('siswa.tambah');
    }

    // simpan data
    public function store(Request $request)
    {
        DB::table('tbl_siswa')->insert([
            'nis'    => $request->nis,
            'nama'   => $request->namasiswa,
            'kelas'  => $request->kelas,
            'alamat' => $request->alamat,
            'hp'     => $request->hp,
        ]);

        return redirect('/siswa');
    }

    // form edit
    public function edit($idsiswa)
    {
        $siswa = DB::table('tbl_siswa')
            ->where('idsiswa', $idsiswa)
            ->first();

        return view('siswa.edit', compact('siswa'));
    }

    // update data
    public function update(Request $request)
    {
        DB::table('tbl_siswa')
            ->where('idsiswa', $request->idsiswa)
            ->update([
                'nis'    => $request->nis,
                'nama'   => $request->nama,
                'kelas'  => $request->kelas,
                'alamat' => $request->alamat,
                'hp'     => $request->hp,
            ]);

        return redirect('/siswa');
    }

    // hapus data
    public function hapus($idsiswa)
    {
        DB::table('tbl_siswa')
            ->where('idsiswa', $idsiswa)
            ->delete();

        return redirect('/siswa');
    }
}
