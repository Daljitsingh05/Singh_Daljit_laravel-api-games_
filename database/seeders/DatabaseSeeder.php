<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Player;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Game::factory(5)->create()->each(function ($game) {
            Player::factory(3)->create([
                'game_id' => $game->id
            ]);
        });
    }
}