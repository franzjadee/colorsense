<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GameScore;
use App\Models\Module;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user ? $user->id : $request->cookie('guest_user_id');

        // Filter by user
        $playerFilter = ['user_id' => $userId];

        // Latest game score with leaderboard
        $lastGame = GameScore::with('game')
            ->whereHas('game', fn($q) => $q->where('type', 'game')) 
            ->where($playerFilter)
            ->latest('updated_at')
            ->first();

        // Latest test score
        $lastTest = GameScore::with('game')
            ->whereHas('game', fn($q) => $q->where('type', 'test')) 
            ->where($playerFilter)
            ->latest('updated_at')
            ->first();

        // Recent activity (last 3 scores)
        $recentActivity = GameScore::with('game')
            ->where($playerFilter)
            ->latest('updated_at')
            ->take(3)
            ->get();

        // Newest learning module
        $newestModule = Module::latest()->first();

        // Random tip
        $tips = [
            "Take short breaks when studying to improve retention.",
            "Color contrast helps improve accessibility.",
            "Practice consistently to master new skills.",
            "Testing yourself improves long-term memory.",
            "Mixing colors can help understand color theory better.",
            "Lighting affects color perception.",
            "It is estimated that there are over 300 million color blind people in the world.",
            "1 in 12 men are colorblind.",
        ];
        $randomTip = $tips[array_rand($tips)];

        return view('dashboard', compact(
            'lastGame', 'lastTest', 'recentActivity', 'randomTip', 'newestModule'
        ));
    }
}