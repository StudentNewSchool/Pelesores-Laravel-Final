<?php

namespace Database\Factories;

use App\Models\Pet;
use App\Models\Breed;
use Illuminate\Database\Eloquent\Factories\Factory;

class PetFactory extends Factory
{
    protected $model = Pet::class;

    public function definition()
    {
        return [
            'name' => $this->faker->firstName(),
            'age' => $this->faker->numberBetween(1,12),
            'gender' => $this->faker->randomElement(['Male','Female']),
            'description' => $this->faker->paragraph(2),
            'breed_id' => Breed::inRandomOrder()->first()?->id ?? null,
            'image_url' => 'https://placekitten.com/' . $this->faker->numberBetween(300,600) . '/' . $this->faker->numberBetween(300,600),
            'is_available' => $this->faker->boolean(80),
        ];
    }
}
