<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerbitModel extends Model
{
    protected $table ='tb_penerbit';
    protected $primaryKey ='id_penerbit';
    protected $fillable = [
                            'id_penerbit',
                            'nama_penerbit',
                            'kota',
                            'isbn'
    ];
}
