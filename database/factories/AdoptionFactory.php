<?php

namespace Database\Factories;

use App\Models\Adoption;
use App\Models\Pet;
use App\Models\Adopter;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdoptionFactory extends Factory
{
    protected $model = Adoption::class;

    public function definition()
    {
        $pet = Pet::inRandomOrder()->first();
        $adopter = Adopter::inRandomOrder()->first();

        return [
            'pet_id' => $pet?->id,
            'adopter_id' => $adopter?->id,
            'adopted_at' => $this->faker->optional(0.5)->dateTimeThisYear(),
            'status' => $this->faker->randomElement(['pending','approved','rejected']),
            'note' => $this->faker->optional()->sentence(),
        ];
    }
}
