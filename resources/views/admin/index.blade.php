@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<div class="container py-4">

    <h1 class="h3 mb-4">Panel de Administración</h1>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Estadísticas --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm border-primary">
                <div class="card-body">
                    <div class="display-4 text-primary">{{ $totalJuegos }}</div>
                    <div class="text-muted">Juegos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm border-success">
                <div class="card-body">
                    <div class="display-4 text-success">{{ $totalUsuarios }}</div>
                    <div class="text-muted">Usuarios</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm border-warning">
                <div class="card-body">
                    <div class="display-4 text-warning">{{ $totalRatings }}</div>
                    <div class="text-muted">Valoraciones</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm border-info">
                <div class="card-body">
                    <div class="display-4 text-info">{{ $totalReviews }}</div>
                    <div class="text-muted">Comentarios</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        {{-- Mejor valorado --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Mejor valorado</div>
                <div class="card-body">
                    @if($mejorValorado)
                        <h5>{{ $mejorValorado->titulo }}</h5>
                        <p class="text-warning fs-4">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= round($mejorValorado->avg_rating) ? '★' : '☆' }}
                            @endfor
                        </p>
                        <p class="text-muted">{{ number_format($mejorValorado->avg_rating, 1) }}/5</p>
                        <a href="{{ route('games.show', $mejorValorado) }}" class="btn btn-sm btn-outline-primary">
                            Ver juego
                        </a>
                    @else
                        <p class="text-muted">Sin datos todavía.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Últimos juegos --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header"> Últimos juegos añadidos</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($ultimosJuegos as $game)
                            <li class="list-group-item d-flex justify-content-between">
                                <a href="{{ route('games.show', $game) }}" class="text-decoration-none">
                                    {{ $game->titulo }}
                                </a>
                                <small class="text-muted">{{ $game->created_at->diffForHumans() }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.juegos') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
                </div>
            </div>
        </div>

        {{-- Últimos usuarios --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header"> Últimos usuarios registrados</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($ultimosUsuarios as $usuario)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $usuario->name }}</span>
                                <span class="badge {{ $usuario->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">
                                    {{ $usuario->isAdmin() ? 'Admin' : 'User' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.usuarios') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection