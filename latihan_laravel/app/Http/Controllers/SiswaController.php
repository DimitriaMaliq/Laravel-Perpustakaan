<?php

namespace App\Http\Controllers;

use DB;
use App\Models\SiswaModel;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function siswatampil() {
        $datasiswa = SiswaModel::all();

        return view('siswa/siswatampil',['siswa' =>$datasiswa]);
    }   
        public function tambah()
    {
        return view('siswa.siswatambah');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:tb_siswa,nis',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'alamat' =>'required',
            'hp' => 'required'
        ]);

        DB::table('tb_siswa')->insert([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/siswa')->with('success', 'Data siswa berhasil ditambahkan ✨');
    }

    public function edit($id)
    {
        $siswa = DB::table('tb_siswa')
            ->where('id_siswa', $id)
            ->first();

        return view('siswa.siswaedit', compact('siswa'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'alamat' =>'required',
            'hp' => 'required'
        ]);

        DB::table('tb_siswa')
            ->where('id_siswa', $request->id_siswa)
            ->update([
                'nis' => $request->nis,
                'nama_siswa' => $request->nama_siswa,
                'kelas' => $request->kelas,
                'alamat' => $request->alamat,
                'hp' => $request->hp,
                'updated_at' => now()
            ]);

        return redirect('/siswa')->with('success', 'Data siswa berhasil diupdate ✨');
    }

    public function hapus($id)
    {
        DB::table('tb_siswa')
            ->where('id_siswa', $id)
            ->delete();

        return redirect('/siswa')->with('success', 'Data siswa berhasil dihapus 🗑️');
    }
}
