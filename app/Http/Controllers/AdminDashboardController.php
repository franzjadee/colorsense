<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Game;
use App\Models\GameScore;
use App\Models\Module;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Stats cards
        $totalUsers = User::count();
        $totalModules = Module::count();
        $totalGames = Game::where('type', 'game')->count();
        $totalTests = Game::where('type', 'test')->count();

        // Latest test
        $latestTest = GameScore::with(['user', 'game'])
            ->whereHas('game', fn($q) => $q->where('type','test'))
            ->latest()
            ->first();

        return view('admin.admin-dashboard', compact(
            'totalUsers',
            'totalModules',
            'totalGames',
            'totalTests',
            'latestTest'
        ));
    }
}