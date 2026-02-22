<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'user_id',
        'game_id',
        'puntuaciones'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function game(){
        return $this->bleongsTo(Game::class);
    }
}
