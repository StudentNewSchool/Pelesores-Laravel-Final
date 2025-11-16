<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adopter;

class AdopterSeeder extends Seeder
{
    public function run()
    {
        Adopter::factory()->count(12)->create();
    }
}
