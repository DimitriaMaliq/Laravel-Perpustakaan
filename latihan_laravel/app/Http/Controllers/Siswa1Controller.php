<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function siswatampil()
    {
       $siswa=DB::table('tb_siswa')->get();

       return view('index',['datasiswa'=>$siswa]);
    }

    // method untuk menampilkan view form tambah siswa
    public function tambah()
    {
        // memanggil view tambah
        return view('tambah');
    }

    // method untuk insert data ke table tbl_siswa
    public function store(Request $request)
    {
        // insert data ke table tbl_siswa
        DB::table('tb_siswa')->insert([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp]
        );

        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk edit data siswa
    public function edit($id)
    { 
        // mengambil data siswa berdasarkan id yang dipilih
        $siswa = DB::table('tb_siswa')->where('id',$id)->get(); 
        
        // passing data siswa yang didapat ke view edit.blade.php 
        return view('edit',['datasiswa' => $siswa]);
    }

    // update data siswa
    public function update(Request $request)
    {
        // update data siswa
        DB::table('tb_siswa')->where('id',$request->id)->update([

            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp
        ]);

        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk hapus data siswa
    public function hapus($id)
    {
        // menghapus data siswa berdasarkan id yang dipilih
        DB::table('tb_siswa')->where('id',$id)->delete();
        
        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }
}