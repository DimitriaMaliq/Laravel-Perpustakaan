<?php

namespace App\Http\Controllers;

use DB;
use App\Models\PenulisModel;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function penulistampil() {
        $datapenulis = PenulisModel::all();

        return view('penulis/penulistampil',['penulis' =>$datapenulis]);
    } 
    
    
    public function tambah()
    {
        return view('penulis.penulistambah');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_penulis' => 'required',
            'hp_penulis' => 'required'
        ]);

        DB::table('tb_penulis')->insert([
            'nama_penulis' => $request->nama_penulis,
            'hp_penulis' => $request->hp_penulis,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/penulis')->with('success', 'Data penulis berhasil ditambahkan ✨');
    }

    public function edit($id)
    {
        $penulis = DB::table('tb_penulis')
            ->where('id_penulis', $id)
            ->first();

        return view('penulis.penulisedit', compact('penulis'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_penulis' => 'required',
            'hp_penulis' => 'required'
        ]);

        DB::table('tb_penulis')
            ->where('id_penulis', $request->id_penulis)
            ->update([
                'nama_penulis' => $request->nama_penulis,
                'hp_penulis' => $request->hp_penulis,
                'updated_at' => now()
            ]);

        return redirect('/penulis')->with('success', 'Data penulis berhasil diupdate ✨');
    }

    public function hapus($id)
    {
        DB::table('tb_penulis')
            ->where('id_penulis', $id)
            ->delete();

        return redirect('/penulis')->with('success', 'Data penulis berhasil dihapus 🗑️');
    }
}
