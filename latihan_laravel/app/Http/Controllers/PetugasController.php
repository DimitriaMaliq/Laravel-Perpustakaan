<?php

namespace App\Http\Controllers;

use DB;
use App\Models\PetugasModel;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function petugastampil() {
        $datapetugas = PetugasModel::all();

        return view('petugas/petugastampil',['petugas' =>$datapetugas]);
    }   

    public function tambah()
    {
        return view('petugas.petugastambah');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_petugas' => 'required',
            'hp_petugas' => 'required'
        ]);

        DB::table('tb_petugas')->insert([
            'nip' => $request->nip,
            'nama_petugas' => $request->nama_petugas,
            'hp_petugas' => $request->hp_petugas,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/petugas')->with('success', 'Data petugas berhasil ditambahkan ✨');
    }

    public function edit($id)
    {
        $petugas = DB::table('tb_petugas')
            ->where('id_petugas', $id)
            ->first();

        return view('petugas.petugasedit', compact('petugas'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_petugas' => 'required',
            'hp_petugas' => 'required'
        ]);

        DB::table('tb_petugas')
            ->where('id_petugas', $request->id_petugas)
            ->update([
                'nip' => $request->nip,
                'nama_petugas' => $request->nama_petugas,
                'hp_petugas' => $request->hp_petugas,
                'updated_at' => now()
            ]);

        return redirect('/petugas')->with('success', 'Data petugas berhasil diupdate ✨');
    }

    public function hapus($id)
    {
        DB::table('tb_petugas')
            ->where('id_petugas', $id)
            ->update([
                'deleted_at' => now()
            ]);

        return redirect('/petugas')->with('success', 'Data petugas berhasil dihapus 🗑️');
    }
}
