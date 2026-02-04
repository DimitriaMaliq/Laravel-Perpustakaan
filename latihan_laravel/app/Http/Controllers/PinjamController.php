<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\PinjamModel;

class PinjamController extends Controller
{
    public function pinjamtampil()
    {
        $datapinjam = PinjamModel::with([
            'relasi_siswa',
            'relasi_petugas',
            'relasi_pinjamdetail.relasi_buku'
        ])->get();

        return view('pinjam.pinjamtampil', [
            'pinjam' => $datapinjam
        ]);
    }

    public function tambah()
    {
        $siswa = DB::table('tb_siswa')->get();
        $petugas = DB::table('tb_petugas')->get();
        $buku = DB::table('tb_buku')->get();

        return view('pinjam.pinjamtambah', compact(
            'siswa',
            'petugas',
            'buku'
        ));
    }

    public function simpan(Request $request)
{
    // VALIDASI (WAJIB)
    $request->validate([
        'id_siswa'   => 'required',
        'id_petugas' => 'required',
        'id_buku'    => 'required|array|min:1'
    ]);

    // simpan ke tb_pinjam
    $pinjam = PinjamModel::create([
        'id_siswa'     => $request->id_siswa,
        'id_petugas'   => $request->id_petugas,
        'waktu_pinjam' => now()
    ]);

    // AMANKAN id_buku (BIAR NGGAK NULL)
    $idBuku = $request->input('id_buku', []);

    foreach ($idBuku as $id_buku) {
        DB::table('tb_pinjam_detail')->insert([
            'id_pinjam' => $pinjam->id_pinjam,
            'id_buku'   => $id_buku,
            'created_at'=> now(),
            'updated_at'=> now()
        ]);

        // kurangi stok buku
        DB::table('tb_buku')
            ->where('id_buku', $id_buku)
            ->decrement('stok', 1);
    }

    return redirect('/pinjam')
        ->with('success', 'Peminjaman berhasil disimpan 📚');
}

    public function hapus($id)
    {
        DB::table('tb_pinjam')->where('id_pinjam', $id)->delete();
        DB::table('tb_pinjam_detail')->where('id_pinjam', $id)->delete();

        return redirect('/pinjam')
            ->with('success', 'Data peminjaman dihapus');
    }
}
