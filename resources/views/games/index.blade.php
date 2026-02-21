@extends('layouts.app')
@section('title', 'VideoJuegos - Home')
@section('content')
<div class="container">
    
    <div class="inicio mb-4">
        <h2>Los Juegos más recientes</h2>
    </div>

    @if ($games->count() > 0)
        <div class="row">
            @foreach ($games as $game)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        
                        {{-- Portada --}}
                        @if($game->portada)
                            <img src="{{ asset('storage/'.$game->portada) }}" 
                                class="card-img-top" 
                                alt="{{ $game->titulo }}">
                        @endif

                        <div class="card-body">
                            <h5 class="card-title">{{ $game->titulo }}</h5>

                            <p class="card-text">
                                {{ Str::limit($game->descripcion, 100) }}
                            </p>

                            <ul class="list-unstyled">
                                <li><strong>Desarrollador:</strong> {{ $game->desarrollador }}</li>
                                <li><strong>Lanzamiento:</strong> {{ $game->lanzamiento }}</li>
                                <li><strong>Plataforma:</strong> {{ $game->plataforma }}</li>
                                <li><strong>Género:</strong> {{ $game->genero }}</li>
                                <li><strong>Autor:</strong> {{ $game->autor }}</li>
                            </ul>

                            <a href="{{ route('games.show', $game->slug) }}" 
                                class="btn btn-primary btn-sm">
                                Ver más
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            No hay juegos disponibles actualmente.
        </div>
    @endif

</div>
@endsection
