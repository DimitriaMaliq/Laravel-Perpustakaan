<?php

namespace App\Http\Controllers;

class DimitController extends Controller
{
    public function dimittampil()   {
        $nama = "Dimitria Maliqhira";
        $buku =["novel","cerpen","dongeng"];

        return view('biodatadimit',["var_nama" => $nama,"var_buku" => $buku]);

    }
}
