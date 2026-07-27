<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\GameScore;  


class Game extends Model
{
    protected $primaryKey = 'game_id';

    public function scores()
    {
        return $this->hasMany(GameScore::class, 'game_id', 'game_id');
    }
}