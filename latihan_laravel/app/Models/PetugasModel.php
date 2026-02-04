<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetugasModel extends Model
{
    protected $table ='tb_petugas';
    protected $primaryKey ='id_petugas';
    protected $fillable = [
                            'id_petugas',
                            'nip',
                            'nama_petugas',
                            'hp_petugas'
                            
    ];
}
