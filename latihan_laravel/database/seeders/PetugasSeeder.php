<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 50; $i++)
        {  
            DB::table('tb_petugas')->insert([ 
                'nip' => $datafaker->numberBetween(1,100),
                'nama_petugas' => $datafaker->name,  
                'hp_petugas' => $datafaker->numberBetween(8000,9000) ]
            ); 
        }
    }
}
