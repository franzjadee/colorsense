<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GamesTableSeeder extends Seeder
{
    public function run()
    {
        $games = config('games');

        foreach ($games as $key => $game) {
            Game::updateOrCreate(
                ['key' => $key], 
                [
                    'title'       => $game['title'],
                    'type'        => $game['type'],      
                    'description' => $game['description'] ?? null,
                    'image'       => $game['image'] ?? null,
                    'view'        => $game['view'] ?? null,
                ]
            );
        }
    }
}