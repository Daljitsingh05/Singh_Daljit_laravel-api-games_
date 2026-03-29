<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GameFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'genre' => $this->faker->word(),
            'release_year' => $this->faker->numberBetween(2000, 2024),
        ];
    }
}