{{-- resources/views/games/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Catálogo de Juegos')

@section('content')
<div class="container py-4">

    {{-- Cabecera --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">🎮 Catálogo de Videojuegos</h1>

        @auth
            <a href="{{ route('games.create') }}" class="btn btn-primary">
                + Añadir Juego
            </a>
        @endauth
    </div>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Sin juegos --}}
    @if($games->isEmpty())
        <div class="text-center py-5">
            <p class="text-muted fs-5">No hay juegos registrados todavía.</p>
            @auth
                <a href="{{ route('games.create') }}" class="btn btn-primary">
                    ¡Sé el primero en añadir uno!
                </a>
            @endauth
        </div>

    {{-- Grid de tarjetas --}}
    @else
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($games as $game)
                <div class="col">
                    <div class="card h-100 shadow-sm">

                        {{-- Portada --}}
                        <img
                            src="{{ $game->portada ? asset('storage/' . $game->portada) : asset('images/default-game.png') }}"
                            class="card-img-top"
                            alt="Portada de {{ $game->titulo }}"
                            style="height: 200px; object-fit: cover;"
                        >

                        <div class="card-body d-flex flex-column">
                            {{-- Título --}}
                            <h5 class="card-title">{{ $game->titulo }}</h5>

                            {{-- Info básica --}}
                            <p class="card-text text-muted small mb-1">
                                🏢 {{ $game->desarrollador }}
                            </p>
                            <p class="card-text text-muted small mb-1">
                                🎮 {{ $game->plataforma }} &nbsp;|&nbsp; 🗂️ {{ $game->genero }}
                            </p>
                            <p class="card-text text-muted small mb-2">
                                📅 {{ \Carbon\Carbon::parse($game->lanzamiento)->format('Y') }}
                            </p>

                            {{-- Valoración media --}}
                            <div class="mb-3">
                                @php
                                    $rating = $game->avg_rating;
                                    $fullStars = floor($rating);
                                    $emptyStars = 5 - $fullStars;
                                @endphp

                                <span class="text-warning">
                                    @for($i = 0; $i < $fullStars; $i++) ★ @endfor
                                    @for($i = 0; $i < $emptyStars; $i++) ☆ @endfor
                                </span>
                                <small class="text-muted">
                                    {{ number_format($rating, 1) }}/5
                                    ({{ $game->ratings->count() }} valoraciones)
                                </small>
                            </div>

                            {{-- Botón ver más (empuja hacia abajo con mt-auto) --}}
                            <a href="{{ route('games.show', $game) }}"class="btn btn-outline-primary btn-sm mt-auto">
                                Ver más →
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginación --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $games->links() }}
        </div>
    @endif

</div>
@endsection