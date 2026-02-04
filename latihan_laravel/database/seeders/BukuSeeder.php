<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $faker = Faker::create('id_ID');

        // ambil semua id penulis & penerbit
        $penulis = DB::table('tb_penulis')->pluck('id_penulis')->toArray();
        $penerbit = DB::table('tb_penerbit')->pluck('id_penerbit')->toArray();

        for ($i = 1; $i <= 50; $i++) {
            DB::table('tb_buku')->insert([
                'judul' => $faker->sentence(3),
                'id_penulis' => $faker->randomElement($penulis),
                'id_penerbit' => $faker->randomElement($penerbit),
                'kode_buku' => $faker->numberBetween(20, 100),
                'stok' => $faker->numberBetween(1, 50),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
