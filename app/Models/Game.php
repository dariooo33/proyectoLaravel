<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'desarrollador',
        'lanzamiento',
        'plataforma',
        'genero',
        'descripcion',
        'portada',
        'autor',
        'user_id'
    ];

    public function user(){
        return $this ->belongsTo(User::class);
    }

    public function ratings(){
        return $this ->hasMany(ratings::class);
    }

    public function reviews(){
        return $this ->hasMany(reviews::class);
    }
    
    public function updateAverageRatings(){
    /*    $this -> puntuaciones = $this ratings() -> avg('putuaciones'); */
    }
}