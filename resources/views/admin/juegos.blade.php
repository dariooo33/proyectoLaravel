@extends('layouts.app')

@section('title', 'Gestión de Juegos')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Gestión de Juegos</h1>
        <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">← Volver al panel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Plataforma</th>
                        <th>Género</th>
                        <th>Añadido por</th>
                        <th>Rating</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($games as $game)
                        <tr>
                            <td>{{ $game->id }}</td>
                            <td>{{ $game->titulo }}</td>
                            <td>{{ $game->plataforma }}</td>
                            <td>{{ $game->genero }}</td>
                            <td>{{ $game->user->name ?? 'Desconocido' }}</td>
                            <td>
                                <span class="text-warning">★</span>
                                {{ number_format($game->avg_rating, 1) }}
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('games.edit', $game) }}" class="btn btn-sm btn-warning">Editar</a>
                                    <form action="{{ route('games.destroy', $game) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar juego?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $games->links() }}</div>
</div>
@endsection