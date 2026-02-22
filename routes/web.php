<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;




//pagina principal
Route::get('/',[GameController::class, 'index'])-> name('home');

//Ruta publica
//Route::resource('games', GameController::class) -> only(['index', 'show']); //unicamente aplica a estos
Route::resource('games', GameController::class);
//Ruta necesitada de ligin

Route::middleware('auth')->group(function(){
    Route::resource('games', GameController::class)->except(['index', 'show']); //excepto estos porque son publicos


    Route::get('perfil', function(){
        return view('profile.show');
    })->name('profile.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/game/{game}/ratings', [RatingController::class, 'store'])->name('ratings.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/{game}/review', [ReviewController::class, 'store'])->name('reviews.store');
    });

//Rutas de admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function(){
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::delete('/usuarios/{user}', [AdminController::class, 'eliminarUsuario'])->name('usuarios.eliminar');
    Route::get('/juegos', [AdminController::class, 'juegos'])->name('juegos');
});

require __DIR__.'/auth.php';
