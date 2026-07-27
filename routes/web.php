<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ColorIdentifierController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;


    Route::get('/', function () {
        return auth()->check() 
            ? redirect()->route('dashboard') 
            : redirect()->route('games');
    });

    Route::get('/games', [GameController::class, 'index'])->name('games');
    Route::get('/games/{slug}', [GameController::class, 'show'])->name('games.show');

    Route::get('/color-identifier', [ColorIdentifierController::class, 'index'])        
        ->name('color.identifier');

    Route::get('/learning-modules', [ModuleController::class, 'index'])
        ->name('learning-modules');
        
    Route::get('/modules/view/{module}', [ModuleController::class, 'view'])
    ->name('modules.view');

// Authenticated users
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/games/{slug}/save-score', [GameController::class, 'saveScore']);
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/toggle-admin-view', function () {

        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $current_view = !session('admin_view', false);
        session(['admin_view' => $current_view]);

        if ($current_view) {
            return redirect()->route('admin.dashboard'); 
        } else {
            return redirect()->route('dashboard'); 
        }

    })->name('toggle.admin.view');

    Route::get('/admin/admin-dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/users', [AdminController::class, 'users'])
        ->name('admin.users');
    
    Route::get('/admin/users/{userId}/history', [AdminController::class,'history']);
    Route::post('/admin/tests/{test}/notes', [AdminController::class,'saveNotes']);

    Route::get('/learning-modules/create', [ModuleController::class, 'create'])
        ->name('modules.create');
    Route::post('/learning-modules', [ModuleController::class, 'store'])
        ->name('modules.store');
    Route::put('/learning-modules/{module}', [ModuleController::class, 'update'])
        ->name('modules.update');
    Route::delete('/learning-modules/{module}', [ModuleController::class, 'destroy'])
        ->name('modules.destroy');
});

require __DIR__.'/auth.php';