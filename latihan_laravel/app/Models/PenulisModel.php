<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenulisModel extends Model
{ 
    protected $table ='tb_penulis';
    protected $primaryKey ='id_penulis';
    protected $fillable = [
                            'id_penulis',
                            'nama_penulis',
                            'hp_penulis'
                            
    ];
}
