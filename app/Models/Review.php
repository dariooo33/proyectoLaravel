<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable =[
        'user_id',
        'game_id',
        'titulo',
        'contenido'
    ];

    protected static function booted(){
        static::addGlobalScope('lastest', function($query){
            $query -> orderBy('created_at', 'desc');
        });
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function game(){
        return $this->belongsTo(Game::class);
    }
}
