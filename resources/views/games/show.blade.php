@extends('layouts.app')

@section('title', $game->titulo)

@section('content')
<div class="container">

    <div class="game-detail">

        {{-- Portada --}}
        @if($game->portada)
            <div class="game-image">
                <img src="{{ asset('storage/'.$game->portada) }}" 
                    alt="{{ $game->titulo }}">
            </div>
        @endif

        {{-- Información --}}
        <div class="game-info">
            <h2>{{ $game->titulo }}</h2>

            <p class="descripcion">
                {{ $game->descripcion }}
            </p>

            <ul>
                <li><strong>Desarrollador:</strong> {{ $game->desarrollador }}</li>
                <li><strong>Fecha de lanzamiento:</strong> {{ $game->lanzamiento }}</li>
                <li><strong>Plataforma:</strong> {{ $game->plataforma }}</li>
                <li><strong>Género:</strong> {{ $game->genero }}</li>
                <li><strong>Autor:</strong> {{ $game->autor }}</li>
                <li><strong>Slug:</strong> {{ $game->slug }}</li>
            </ul>

            <div class="acciones">
                <a href="{{ route('games.index') }}" class="btn">
                    Volver
                </a>

                <a href="{{ route('games.edit', $game->slug) }}" class="btn">
                    Editar
                </a>

                <form action="{{ route('games.destroy', $game->slug) }}" 
                    method="POST" 
                    onsubmit="return confirm('¿Seguro que quieres eliminar este juego?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Eliminar
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
