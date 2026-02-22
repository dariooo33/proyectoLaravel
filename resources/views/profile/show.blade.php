{{-- resources/views/profile/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<div class="container py-4">
    <div class="row">

        {{-- Info del usuario --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center p-4">
                <div class="display-1 mb-3">👤</div>
                <h4>{{ auth()->user()->name }}</h4>
                <p class="text-muted">{{ auth()->user()->email }}</p>
                <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">
                    {{ auth()->user()->isAdmin() ? 'Administrador' : 'Usuario' }}
                </span>
                <div class="mt-3">
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">
                        Editar perfil
                    </a>
                </div>
            </div>
        </div>

        {{-- Juegos del usuario --}}
        <div class="col-md-8">
            <h4 class="mb-3"> Mis juegos añadidos</h4>

            @if(auth()->user()->games->isEmpty())
                <p class="text-muted">Todavía no has añadido ningún juego.</p>
                <a href="{{ route('games.create') }}" class="btn btn-primary btn-sm">
                    + Añadir juego
                </a>
            @else
                <div class="list-group">
                    @foreach(auth()->user()->games as $game)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('games.show', $game) }}" class="fw-bold text-decoration-none">
                                    {{ $game->titulo }}
                                </a>
                                <small class="text-muted d-block">
                                    {{ $game->plataforma }} — {{ $game->genero }}
                                </small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('games.edit', $game) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                                <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('¿Eliminar este juego?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection