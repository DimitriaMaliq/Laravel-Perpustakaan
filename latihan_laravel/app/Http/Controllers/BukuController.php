<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class BukuController extends Controller
{
    // TAMPIL DATA
    public function bukutampil()
    {
        $buku = DB::table('tb_buku')
            ->join('tb_penulis', 'tb_penulis.id_penulis', '=', 'tb_buku.id_penulis')
            ->join('tb_penerbit', 'tb_penerbit.id_penerbit', '=', 'tb_buku.id_penerbit')
            ->select(
                'tb_buku.*',
                'tb_penulis.nama_penulis',
                'tb_penerbit.nama_penerbit'
            )
            ->get();

        return view('buku.bukutampil', compact('buku'));
    }

    // FORM TAMBAH
    public function tambah()
    {
        $penulis  = DB::table('tb_penulis')->get();
        $penerbit = DB::table('tb_penerbit')->get();

        return view('buku.bukutambah', compact('penulis', 'penerbit'));
    }

    // SIMPAN
    public function simpan(Request $request)
    {
        $request->validate([
            'kode_buku'   => 'required',
            'judul'       => 'required',
            'stok'        => 'required|numeric',
            'id_penulis'  => 'required',
            'id_penerbit' => 'required',
        ]);

        DB::table('tb_buku')->insert([
            'kode_buku'   => $request->kode_buku,
            'judul'       => $request->judul,
            'stok'        => $request->stok,
            'id_penulis'  => $request->id_penulis,
            'id_penerbit' => $request->id_penerbit,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);

        return redirect('/buku')->with('success', 'Buku berhasil ditambahkan 📚');
    }

    // FORM EDIT
    public function edit($id)
    {
        $buku     = DB::table('tb_buku')->where('id_buku', $id)->first();
        $penulis  = DB::table('tb_penulis')->get();
        $penerbit = DB::table('tb_penerbit')->get();

        return view('buku.bukuedit', compact('buku', 'penulis', 'penerbit'));
    }

    // UPDATE
    public function update(Request $request)
    {
        DB::table('tb_buku')
            ->where('id_buku', $request->id_buku)
            ->update([
                'kode_buku'   => $request->kode_buku,
                'judul'       => $request->judul,
                'stok'        => $request->stok,
                'id_penulis'  => $request->id_penulis,
                'id_penerbit' => $request->id_penerbit,
                'updated_at'  => now()
            ]);

        return redirect('/buku')->with('success', 'Buku berhasil diupdate ✨');
    }

    // HAPUS
    public function hapus($id)
    {
        DB::table('tb_buku')->where('id_buku', $id)->delete();
        return redirect('/buku')->with('success', 'Buku berhasil dihapus 🗑️');
    }
}
