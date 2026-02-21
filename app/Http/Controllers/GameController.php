<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index() {			// Crea la función de forma pública
        $games = Game::latest()->paginate(15);
        return view('games.index', compact ('games'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGameRequest $request)
    {
        Game::create($request ->validate());
        return redirect()->route('deportes.index')
        ->with('success', 'Juego creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    /**
    *   public function show($slug){
    *       $game = Game::where('slug',$slug)->firstOrFail();
    *       return view('games.show', compact('game'));
    *    }
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGameRequest $request, Game $game)
    {
        Game::create($request->validate());
        return redirect()->route('deportes.index')
        ->with('success', 'Juego creado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('games.index')
        ->with('success', 'Juego eliminado exitosamente');
    }
}
