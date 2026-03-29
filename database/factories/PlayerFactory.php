<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Game;

class PlayerFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'age' => $this->faker->numberBetween(18, 35),
            'country' => $this->faker->country(),
            'game_id' => Game::inRandomOrder()->first()->id ?? Game::factory(),
        ];
    }
}