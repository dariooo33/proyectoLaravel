{{-- resources/views/games/show.blade.php --}}
@extends('layouts.app')

@section('title', $game->titulo)

@section('content')
<div class="container py-4">

    <div class="row">
        {{-- Columna izquierda: portada --}}
        <div class="col-md-3 mb-4">
            <img
                src="{{ $game->portada ? asset('storage/' . $game->portada) : asset('images/default-game.png') }}"
                alt="Portada de {{ $game->titulo }}"
                class="img-fluid rounded shadow"
            >
        </div>

        {{-- Columna derecha: info --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-start">
                <h1 class="h2">{{ $game->titulo }}</h1>

                {{-- Botones editar/eliminar solo para creador o admin --}}
                @if(auth()->check() && (auth()->id() === $game->user_id || auth()->user()->role === 'admin'))
                    <div class="d-flex gap-2">
                        <a href="{{ route('games.edit', $game) }}" class="btn btn-sm btn-warning">
                            ✏️ Editar
                        </a>
                        <form action="{{ route('games.destroy', $game) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este juego?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️ Eliminar</button>
                        </form>
                    </div>
                @endif
            </div>

            <table class="table table-borderless mt-3">
                <tr>
                    <th class="text-muted" style="width:160px">Desarrollador</th>
                    <td>{{ $game->desarrollador }}</td>
                </tr>
                <tr>
                    <th class="text-muted">Plataforma</th>
                    <td>{{ $game->plataforma }}</td>
                </tr>
                <tr>
                    <th class="text-muted">Género</th>
                    <td>{{ $game->genero }}</td>
                </tr>
                <tr>
                    <th class="text-muted">Lanzamiento</th>
                    <td>{{ \Carbon\Carbon::parse($game->lanzamiento)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th class="text-muted">Añadido por</th>
                    <td>{{ $game->user->name ?? 'Desconocido' }}</td>
                </tr>
            </table>

            {{-- Valoración media --}}
            <div class="mt-2">
                <span class="text-warning fs-4">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= round($game->avg_rating) ? '★' : '☆' }}
                    @endfor
                </span>
                <span class="ms-2 text-muted">
                    {{ number_format($game->avg_rating, 1) }}/5
                    ({{ $game->ratings->count() }} valoraciones)
                </span>
            </div>

            {{-- Descripción --}}
            @if($game->descripcion)
                <div class="mt-4">
                    <h5>Descripción</h5>
                    <p class="text-muted">{{ $game->descripcion }}</p>
                </div>
            @endif
        </div>
    </div>

    <hr class="my-4">

    {{-- SISTEMA DE VALORACIONES --}}
    <div class="mb-4">
        <h4>⭐ Valoraciones</h4>

        <div class="mb-3">
            <span class="text-warning fs-3">
                @for($i = 1; $i <= 5; $i++)
                    {{ $i <= round($game->avg_rating) ? '★' : '☆' }}
                @endfor
            </span>
            <span class="ms-2 fs-5">
                {{ number_format($game->avg_rating, 1) }}/5
            </span>
            <small class="text-muted">({{ $game->ratings->count() }} valoraciones)</small>
        </div>

        @auth
            @php
                $miValoracion = $game->ratings->where('user_id', auth()->id())->first();
            @endphp

            <form action="{{ route('ratings.store', $game) }}" method="POST" class="d-flex align-items-center gap-3">
                @csrf
                <select name="puntuaciones" class="form-select w-auto">
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ $miValoracion && $miValoracion->puntuaciones == $i ? 'selected' : '' }}>
                            {{ $i }} ★
                        </option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-warning btn-sm">
                    {{ $miValoracion ? 'Actualizar valoración' : 'Valorar' }}
                </button>
            </form>

            @if($miValoracion)
                <small class="text-muted mt-1 d-block">Tu valoración actual: {{ $miValoracion->puntuaciones }} ★</small>
            @endif
        @else
            <p class="text-muted">
                <a href="{{ route('login') }}">Inicia sesión</a> para valorar este juego.
            </p>
        @endauth
    </div>

    <hr class="my-4">

    {{-- SISTEMA DE COMENTARIOS --}}
    <div>
        <h4>💬 Comentarios ({{ $game->reviews->count() }})</h4>

        @auth
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('reviews.store', $game) }}" method="POST">
                        @csrf

                        <div class="mb-2">
                            <input type="text" name="titulo" placeholder="Título (opcional)"
                                class="form-control @error('titulo') is-invalid @enderror"
                                value="{{ old('titulo') }}">
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <textarea name="contenido" rows="3"
                                placeholder="Escribe tu comentario (mínimo 10 caracteres)"
                                class="form-control @error('contenido') is-invalid @enderror">{{ old('contenido') }}</textarea>
                            @error('contenido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">Publicar comentario</button>
                    </form>
                </div>
            </div>
        @else
            <p class="text-muted mb-4">
                <a href="{{ route('login') }}">Inicia sesión</a> para comentar.
            </p>
        @endauth

        {{-- Lista de comentarios --}}
        @if($game->reviews->isEmpty())
            <p class="text-muted">No hay comentarios todavía. ¡Sé el primero!</p>
        @else
            @foreach($game->reviews as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                @if($review->titulo)
                                    <h6 class="card-title mb-1">{{ $review->titulo }}</h6>
                                @endif
                                <small class="text-muted">
                                    👤 {{ $review->user->name }} —
                                    {{ $review->created_at->diffForHumans() }}
                                </small>
                            </div>

                            {{-- Botón eliminar --}}
                            @if(auth()->check() && (auth()->id() === $review->user_id || auth()->user()->isAdmin()))
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('¿Eliminar comentario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">🗑️</button>
                                </form>
                            @endif
                        </div>

                        <p class="card-text mt-2 mb-0">{{ $review->contenido }}</p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

</div>
@endsection