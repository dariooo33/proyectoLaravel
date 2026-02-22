<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use App\Models\Rating;
use App\Models\Review;

class AdminController extends Controller
{
    public function index()
    {
        $totalJuegos    = Game::count();
        $totalUsuarios  = User::count();
        $totalRatings   = Rating::count();
        $totalReviews   = Review::count();
        $mejorValorado  = Game::orderBy('avg_rating', 'desc')->first();
        $ultimosJuegos  = Game::latest()->take(5)->get();
        $ultimosUsuarios = User::latest()->take(5)->get();

        return view('admin.index', compact(
            'totalJuegos',
            'totalUsuarios',
            'totalRatings',
            'totalReviews',
            'mejorValorado',
            'ultimosJuegos',
            'ultimosUsuarios'
        ));
    }

    public function usuarios()
    {
        $usuarios = User::latest()->paginate(15);
        return view('admin.usuarios', compact('usuarios'));
    }

    public function eliminarUsuario(User $user)
    {
        if($user->id === auth()->id()){
            return back()->with('error', 'No puedes eliminarte a ti mismo.');
        }

        $user->delete();
        return back()->with('success', 'Usuario eliminado correctamente.');
    }

    public function juegos()
    {
        $games = Game::with('user')->latest()->paginate(15);
        return view('admin.juegos', compact('games'));
    }
}