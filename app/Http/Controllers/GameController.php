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
        $juego = $request ->validated();
        $juego['user_id'] = auth()->id();

        if($request->hasFile('portada')){
            $juego['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        Game::create($juego);
        return redirect()->route('home')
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
        $juego = $request->validated();

        if($request->hasFile('portada')) {
            if($game->portada){
                \Storage::disk('public')->delete($game->portada);
            }
            $juego['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $game->update($juego);
        return redirect()->route('games.show', $game)
        ->with('success', 'Juego actualizado exitosamente');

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
