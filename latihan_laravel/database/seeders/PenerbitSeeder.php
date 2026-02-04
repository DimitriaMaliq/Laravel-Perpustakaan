<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PenerbitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 50; $i++)
        {  
            DB::table('tb_penerbit')->insert([ 
                'nama_penerbit' => $datafaker->company(), 
                'kota' => $datafaker->city(),
                'ISBN' => $datafaker->numberBetween(8000,9000) ]
            ); 
        }
    }
}
