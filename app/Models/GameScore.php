<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',  
        'game_id',
        'score',
        'data'
    ];

    protected $casts = [
        'data' => 'array', 
    ];

    public function user()   
    {
        return $this->belongsTo(User::class); 
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id', 'id');
    }

    public function isTest(): bool
    {
        return $this->game && $this->game->type === 'test';
    }

    public function isGame(): bool
    {
        return $this->game && $this->game->type === 'game';
    }
}