<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PinjamModel extends Model
{
    use SoftDeletes;

    protected $table = 'tb_pinjam';
    protected $primaryKey = 'id_pinjam';

    protected $fillable = [
        'id_siswa',
        'id_petugas',
        'waktu_pinjam'
    ];

    // relasi ke siswa
    public function relasi_siswa()
    {
        return $this->belongsTo(SiswaModel::class, 'id_siswa', 'id_siswa');
    }

    // relasi ke petugas
    public function relasi_petugas()
    {
        return $this->belongsTo(PetugasModel::class, 'id_petugas', 'id_petugas');
    }

    // relasi ke pinjam detail
    public function relasi_pinjamdetail()
    {
        return $this->hasMany(
            PinjamDetailModel::class,
            'id_pinjam',
            'id_pinjam');
    }
}
