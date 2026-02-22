<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Rating;

class RatingController extends Controller
{
    public function store(Request $request, Game $game){
        $request->validate([
            'puntuaciones' => 'required|integer|min:1|max:5'
        ]);

        Rating::updateOrCreate([
            'user_id' => auth() -> id(),
            'game_id' => $game->id
        ],
        [
            'puntuaciones' => $request->puntuaciones
        ]);

        $game->updateAverageRating();

        return redirect()->route('games.show', $game)->with('succes', 'Validacion guardada');
    }

}
