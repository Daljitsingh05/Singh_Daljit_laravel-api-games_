<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class GameController extends Controller
{
    // GET ALL GAMES (sorted)
    public function index()
    {
        $games = Game::with('players')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($games);
    }

    // GET SINGLE GAME
    public function show($id)
    {
        $game = Game::with('players')->find($id);

        if (!$game) {
            return response()->json([
                'message' => 'Game not found'
            ], 404);
        }

        return response()->json($game);
    }
}