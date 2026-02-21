<?php

use App\Http\Controllers\GameController;
use App\Models\Game;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index']) -> name('home');

Route::resource('games', GameController::class);