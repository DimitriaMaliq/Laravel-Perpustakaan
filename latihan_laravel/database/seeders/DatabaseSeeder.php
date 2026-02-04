<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            PenerbitSeeder::class,
            PenulisSeeder::class,
            PenerbitSeeder::class,
            PetugasSeeder::class,
            SiswaSeeder::class,
            BukuSeeder::class

        ]);
    }
}
