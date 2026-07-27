<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\GameScore;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{

    public function index(Request $request)
    {
        $type = $request->get('type', 'games'); 

        if ($type === 'tests') {
            $games = Game::where('type', 'test')->get();  
        } else {
            $games = Game::where('type', 'game')->get();  
        }

        return view('games.index', compact('games', 'type'));
    }
    
    public function show($slug)
    {
    $game = Game::where('key', $slug)->firstOrFail(); 

    $gameData = [
        'slug' => $game->key,
        'title' => $game->title,
        'description' => $game->description,
        'image' => $game->image,
        'view' => $game->view,
    ];

        $extraData = [];

        if ($slug === 'ishihara-test') {
            $extraData['plates'] = collect($this->ishiharaPlates())
                ->shuffle()
                ->toArray();
        }

        return view('games.show', array_merge(
            ['game' => $game],
            $extraData
        ));
    }

    public function saveScore(Request $request, $slug)
    {
        $request->validate([
            'score' => 'required|integer|min:0',
            'data' => 'nullable|array', 
        ]);

        $game = Game::where('key', $slug)->firstOrFail();

        // Only authenticated clients can submit test scores
        if ($game->type === 'test' && !auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be signed in to submit test scores.'
            ], 403);
        }

        $user = auth()->user();

        // Save or update score
        $gameScore = GameScore::create([
            'game_id' => $game->id,
            'user_id' => $user->id,
            'score' => $request->score,
            'data' => $request->data, 
        ]);

        return response()->json([
            'success' => true,
            'score' => $gameScore->score,
        ]);
    }

    public function leaderboard($slug)
    {
        $game = Game::where('key', $slug)->firstOrFail();

        $games = Game::where('has_leaderboard', true)->get();

        $scores = GameScore::with(['user', 'game'])
            ->where('game_id', $game->game_id)
            ->orderByDesc('score')
            ->get();

        return view('games.leaderboard', [
            'game' => $game,
            'scores' => $scores,
            'games' => $games,
        ]);
    }

    private function ishiharaPlates()
    {
        return [
            ['image' => asset('images/ishihara/ishihara_00.jpg'), 'answer' => '12'],
            ['image' => asset('images/ishihara/ishihara_01.jpg'), 'answer' => '74'],
            ['image' => asset('images/ishihara/ishihara_02.jpg'), 'answer' => '6'],
            ['image' => asset('images/ishihara/ishihara_03.jpg'), 'answer' => '16'],
            ['image' => asset('images/ishihara/ishihara_04.jpg'), 'answer' => '2'],
            ['image' => asset('images/ishihara/ishihara_05.jpg'), 'answer' => '29'],
            ['image' => asset('images/ishihara/ishihara_06.jpg'), 'answer' => '7'],
            ['image' => asset('images/ishihara/ishihara_07.jpg'), 'answer' => '45'],
            ['image' => asset('images/ishihara/ishihara_08.jpg'), 'answer' => '5'],
            ['image' => asset('images/ishihara/ishihara_09.jpg'), 'answer' => '97'],
            ['image' => asset('images/ishihara/ishihara_10.jpg'), 'answer' => '8'],
            ['image' => asset('images/ishihara/ishihara_11.jpg'), 'answer' => '42'],
            ['image' => asset('images/ishihara/ishihara_12.jpg'), 'answer' => '3'],
            ['image' => asset('images/ishihara/ishihara_13.jpg'), 'answer' => '15'],
            ['image' => asset('images/ishihara/ishihara_14.jpg'), 'answer' => '57'],
            ['image' => asset('images/ishihara/ishihara_15.jpg'), 'answer' => '26'],
            ['image' => asset('images/ishihara/ishihara_16.jpg'), 'answer' => '96'],
            ['image' => asset('images/ishihara/ishihara_17.jpg'), 'answer' => '35'],
        ];
    }
}