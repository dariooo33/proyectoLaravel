<?php

namespace App\Models;
use App\Models\Rating;
use App\Models\Review;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'titulo',
        'desarrollador',
        'lanzamiento',
        'plataforma',
        'genero',
        'descripcion',
        'portada',
        'user_id'
    ];

    public function user(){
        return $this ->belongsTo(User::class);
    }

    public function ratings(){
        return $this ->hasMany(Rating::class);
    }

    public function reviews(){
        return $this ->hasMany(Review::class);
    }
    
    public function updateAverageRating() {
        $this->avg_rating = round($this->ratings()->avg('puntuaciones') ?? 0, 2);
        $this->save();
    }
}