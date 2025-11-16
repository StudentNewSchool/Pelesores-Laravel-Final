<?php

namespace Database\Factories;

use App\Models\Breed;
use Illuminate\Database\Eloquent\Factories\Factory;

class BreedFactory extends Factory
{
    protected $model = Breed::class;

    public function definition()
    {
        $types = ['Dog','Cat','Rabbit','Bird'];
        return [
            'name' => $this->faker->unique()->word().' Breed',
            'type' => $this->faker->randomElement($types),
            'description' => $this->faker->sentence(8),
            'average_size' => $this->faker->numberBetween(1,100),
        ];
    }
}
