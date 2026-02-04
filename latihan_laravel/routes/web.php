<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DimitController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/coba', function () {
    return view('halaman_baru');
});

Route::get('/coba1', function () {
    return view('halaman_baru');
});

Route::get('/coba2', function () {
    return view('halaman_baru');
});

Route::get('/coba3',[DimitController::class,'dimittampil'] );

Route::get('/guru/{nama}',[GuruController::class,'gurutampil']);
Route::get('/formulir',[GuruController::class,'formulir']);
Route::post('/formulir/proses',[GuruController::class,'proses']);

Route::get('/blog',[BlogController::class,'home']);
Route::get('/blog/tentang',[BlogController::class,'tentang']);
Route::get('/blog/kontak',[BlogController::class,'kontak']);

Route::get('/siswa',[SiswaController::class,'siswatampil']);
Route::get('siswa/tambah',[SiswaController::class,'tambah']);
Route::post('/siswa/simpan',[SiswaController::class,'simpan']);
Route::get('/siswa/ubah/{id}',[SiswaController::class,'edit']);
Route::post('/siswa/update',[SiswaController::class,'update']);
Route::get('/siswa/hapus/{id}',[SiswaController::class,'hapus']);

Route::get('/penerbit',[PenerbitController::class,'penerbittampil']);
Route::get('/penerbit/edit/{id}',[PenerbitController::class, 'edit']);
Route::post('/penerbit/update', [PenerbitController::class, 'update']);
Route::get('/penerbit/hapus/{id}', [PenerbitController::class, 'hapus']);
Route::get('/penerbit/tambah', [PenerbitController::class, 'tambah']);
Route::post('/penerbit/simpan', [PenerbitController::class, 'simpan']);

Route::get('/penulis',[PenulisController::class,'penulistampil']);
Route::get('/penulis/tambah', [PenulisController::class, 'tambah']);
Route::post('/penulis/simpan', [PenulisController::class, 'simpan']);
Route::get('/penulis/ubah/{id}', [PenulisController::class, 'edit']);
Route::post('/penulis/update', [PenulisController::class, 'update']);
Route::get('/penulis/hapus/{id}', [PenulisController::class, 'hapus']);
;

Route::get('/buku',[BukuController::class,'bukutampil']);
Route::get('/buku/tambah', [BukuController::class, 'tambah']);
Route::post('/buku/simpan', [BukuController::class, 'simpan']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::post('/buku/update', [BukuController::class, 'update']);
Route::get('/buku/hapus/{id}', [BukuController::class, 'hapus']);

Route::get('/petugas',[PetugasController::class,'petugastampil']);
Route::get('/petugas/tambah', [PetugasController::class, 'tambah']);
Route::post('/petugas/simpan', [PetugasController::class, 'simpan']);
Route::get('/petugas/ubah/{id}', [PetugasController::class, 'edit']);
Route::post('/petugas/update', [PetugasController::class, 'update']);
Route::get('/petugas/hapus/{id}', [PetugasController::class, 'hapus']);

Route::get('/pinjam', [PinjamController::class, 'pinjamtampil']);
Route::get('/pinjam/tambah', [PinjamController::class, 'tambah']);
Route::post('/pinjam/simpan', [PinjamController::class, 'simpan']);
Route::get('/pinjam/hapus/{id}', [PinjamController::class, 'hapus']);
