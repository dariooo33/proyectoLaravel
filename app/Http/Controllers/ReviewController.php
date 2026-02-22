<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, Game $game){
        $request->validate([
            'contenido' => 'required|min:1|max:100',
            'titulo' => 'nullable|max:100'
        ]);
        
        Review::create([
            'user_id' => auth() -> id(),
            'game_id' => $game->id,
            'titulo' => $request->titulo,
            'contenido' => $request -> contenido
        ]);

        return redirect()->route('games.show', $game) ->with('success', 'Comentario creado correctamente');
    }

    public function destroy(Review $review){
        if(auth() -> id() !== $review->user_id && !auth()->user()->isAdmin()){
            abort(403);
        }

        $game = $review->game;
        $review->delete();

        return redirect()->route('games.show', $game) ->with('succes', 'Comentario eliminado correctamente');
    }
}
