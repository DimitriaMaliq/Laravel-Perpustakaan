<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuModel extends Model
{
    protected $table = 'tb_buku';
    protected $primaryKey = 'id_buku';
    public $timestamps = true;

    protected $fillable = [
        'kode_buku',
        'judul',
        'stok',
        'id_penerbit',
        'id_penulis'
    ];

    // 🔹 Relasi ke penulis
    public function penulis()
    {
        return $this->belongsTo(PenulisModel::class, 'id_penulis', 'id_penulis');
    }

    // 🔹 Relasi ke penerbit
    public function penerbit()
    {
        return $this->belongsTo(PenerbitModel::class, 'id_penerbit', 'id_penerbit');
    }

    // 🔹 Relasi ke pinjam detail
    public function pinjamDetail()
    {
        return $this->hasMany(PinjamDetailModel::class, 'id_buku', 'id_buku');
    }
}
