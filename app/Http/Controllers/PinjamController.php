<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PinjamController extends Controller
{
    public function index() {
        $pinjam = DB::table('tbl_pinjam')
            ->join('tbl_siswa', 'tbl_pinjam.id_siswa', '=', 'tbl_siswa.idsiswa')
            ->join('tbl_petugas', 'tbl_pinjam.id_petugas', '=', 'tbl_petugas.id_petugas')
            ->select('tbl_pinjam.*', 'tbl_siswa.nama as nama_siswa', 'tbl_petugas.nama_petugas')
            ->get();
        return view('pinjam.index', compact('pinjam'));
    }

    public function tambah() {
        $siswa   = DB::table('tbl_siswa')->get();
        $petugas = DB::table('tbl_petugas')->get();
        return view('pinjam.tambah', compact('siswa', 'petugas'));
    }

    public function store(Request $r) {
        DB::table('tbl_pinjam')->insert([
            'id_siswa'    => $r->id_siswa,
            'id_petugas'  => $r->id_petugas,
            'waktu_pinjam' => $r->waktu_pinjam,
        ]);
        return redirect('/pinjam');
    }

    public function hapus($id) {
        DB::table('tbl_pinjam')->where('id_pinjam', $id)->delete();
        return redirect('/pinjam');
    }
}
