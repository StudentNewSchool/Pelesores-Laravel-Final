<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            BreedSeeder::class,
            AdopterSeeder::class,
            PetSeeder::class,
            AdoptionSeeder::class,
        ]);
    }
}
