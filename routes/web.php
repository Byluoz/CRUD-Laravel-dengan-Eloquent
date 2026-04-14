<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\PinjamDetailController;



Route::get('/', function () {
    return view('welcome');
});
Route::get('/halo', function () {
    return view('halo');
});
Route::get('/siswa/rpl/', function () {
    echo '<h2 style="text-align: center"><u>Welcome user</u></h2>';
});

Route::get('/guru/{nama}',[GuruController::class,'gurutampil']);
Route::get('/formulir',[GuruController::class,'formulir']);
Route::post('/formulir/proses',[GuruController::class,'proses']);
//route blog
Route::get('/blog', [BlogController::class, 'home']);
Route::get('/blog/tentang', [BlogController::class, 'tentang']);
Route::get('/blog/kontak', [BlogController::class, 'kontak']);

//Route CRUD Siswa
    Route::get('/siswa', [SiswaController::class, 'index']);
    Route::get('/siswa/tambah', [SiswaController::class, 'tambah']);
    Route::post('/siswa/store', [SiswaController::class, 'store']);
    Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit']);
    Route::post('/siswa/update', [SiswaController::class, 'update']);
    Route::get('/siswa/hapus/{id}', [SiswaController::class, 'hapus']);


//Route CRUD Petugas
Route::get('/petugas', [PetugasController::class, 'index']);
Route::get('/petugas/tambah', [PetugasController::class, 'tambah']);
Route::post('/petugas/store', [PetugasController::class, 'store']);
Route::get('/petugas/edit/{id}', [PetugasController::class, 'edit']);
Route::post('/petugas/update', [PetugasController::class, 'update']);
Route::get('/petugas/hapus/{id}', [PetugasController::class, 'hapus']);

//Route CRUD Penulis
Route::get('/penulis', [PenulisController::class, 'index']);
Route::get('/penulis/tambah', [PenulisController::class, 'tambah']);
Route::post('/penulis/store', [PenulisController::class, 'store']);
Route::get('/penulis/edit/{id}', [PenulisController::class, 'edit']);
Route::post('/penulis/update/{id}', [PenulisController::class, 'update']);
Route::get('/penulis/hapus/{id}', [PenulisController::class, 'hapus']);

//Route CRUD Penerbit
Route::get('/penerbit', [PenerbitController::class, 'index']);
Route::get('/penerbit/tambah', [PenerbitController::class, 'tambah']);
Route::post('/penerbit/store', [PenerbitController::class, 'store']);
Route::get('/penerbit/edit/{id}', [PenerbitController::class, 'edit']);
Route::post('/penerbit/update', [PenerbitController::class, 'update']);
Route::get('/penerbit/hapus/{id}', [PenerbitController::class, 'hapus']);

//Route CRUD Buku
Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/tambah', [BukuController::class, 'tambah']);
Route::post('/buku/store', [BukuController::class, 'store']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::post('/buku/update', [BukuController::class, 'update']);
Route::get('/buku/hapus/{id}', [BukuController::class, 'hapus']);

//Route CRUD Pinjam
Route::get('/pinjam', [PinjamController::class, 'index']);
Route::get('/pinjam/tambah', [PinjamController::class, 'tambah']);
Route::post('/pinjam/store', [PinjamController::class, 'store']);
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit']);
Route::post('/pinjam/update', [PinjamController::class, 'update']);
Route::get('/pinjam/hapus/{id}', [PinjamController::class, 'hapus']);

// Route CRUD Pinjam Detail
Route::get('/pinjamdetail', [PinjamDetailController::class, 'index']);
Route::get('/pinjamdetail/tambah', [PinjamDetailController::class, 'tambah']);
Route::post('/pinjamdetail/store', [PinjamDetailController::class, 'store']);
Route::get('/pinjamdetail/hapus/{id}', [PinjamDetailController::class, 'hapus']);

Route::get('/perpustakaan', function () {
    return view('perpustakaan.dashboard');
});

