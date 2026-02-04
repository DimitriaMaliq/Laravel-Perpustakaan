<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('tb_siswa')->insert([ 
        //     'nis' => 2021001,
        //     'nama' => 'Ahmad', 
        //     'kelas' => 'X RPL A', 
        //     'alamat' => 'Jl. Maharmartanegara', 
        //     'hp' => '0813952233' 
        // ])

        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 50; $i++)
        {  
            DB::table('tb_siswa')->insert([ 
                'nis' => $datafaker->randomDigit, 
                'nama_siswa' => $datafaker->name, 
                'kelas' => $datafaker->company, 
                'alamat' => $datafaker->address, 
                'hp' => $datafaker->numberBetween(8000,9000) ]
            ); 
        }
    }
}
