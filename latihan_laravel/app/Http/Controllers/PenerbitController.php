<?php

namespace App\Http\Controllers;

use DB;
use App\Models\PenerbitModel;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function penerbittampil() {
        $datapenerbit = PenerbitModel::all();

        return view('penerbit/penerbittampil',['penerbit' =>$datapenerbit]);
    }   

    public function tambah()
    {
        return view('penerbit.penerbittambah');
    }

    public function simpan(Request $request)
    {
        DB::table('tb_penerbit')->insert([
            'nama_penerbit' => $request->nama_penerbit,
            'ISBN' => $request->isbn // ⚠️ pakai huruf kecil
        ]);

        return redirect('/penerbit')
            ->with('success', 'Data penerbit berhasil ditambahkan ✨');
    }
    
    public function update(Request $request)
    {
        DB::table('tb_penerbit')
            ->where('id_penerbit', $request->id_penerbit)
            ->update([
                'nama_penerbit' => $request->nama_penerbit,
                'ISBN' => $request->isbn 
        ]);

    return redirect('/penerbit')->with('success', 'Data berhasil diupdate ✨');
    }

    public function hapus($id)
    {
        DB::table('tb_penerbit')
            ->where('id_penerbit', $id)
            ->delete();

        return redirect('/penerbit')->with('success', 'Data berhasil dihapus 🗑️');
    }

    public function edit($id)
    {
        $penerbit = DB::table('tb_penerbit')
            ->where('id_penerbit', $id)
            ->first();

        return view('penerbit.penerbitedit', compact('penerbit'));
    }
    
}






?>