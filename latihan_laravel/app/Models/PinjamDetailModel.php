<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamDetailModel extends Model
{
    protected $table = 'tb_pinjam_detail';
    protected $primaryKey = 'id_pinjam_detail';

    protected $fillable = [
        'id_pinjam',
        'id_buku'
    ];

    // 🔗 RELASI KE BUKU (INI YANG ERROR KEMARIN)
    public function relasi_buku()
    {
        return $this->belongsTo(
            BukuModel::class,
            'id_buku',
            'id_buku'
        );
    }
}
