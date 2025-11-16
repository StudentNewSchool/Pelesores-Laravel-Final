<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adoption;

class AdoptionSeeder extends Seeder
{
    public function run()
    {
        Adoption::factory()->count(10)->create();
    }
}
