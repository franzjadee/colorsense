<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use App\Models\GameScore;

class AdminController extends Controller
{
    public function users(Request $request)
    {
        $query = User::query();

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Paginate (10 per page)
        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users', compact('users', 'search'));
    }

    public function history($userId)
    {
        $tests = GameScore::with('game')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($score){
                return [
                    'id' => $score->id,
                    'game_title' => $score->game->title,
                    'score' => $score->score,
                    'data' => $score->data, 
                    'notes' => $score->notes,
                    'created_at' => $score->created_at->format('M d, Y H:i'),
                ];
            });

        return response()->json($tests);
    }

    public function saveNotes(Request $request, GameScore $test)
    {
        $test->notes = $request->notes;
        $test->save();

        return response()->json(['success' => true]);
    }
}