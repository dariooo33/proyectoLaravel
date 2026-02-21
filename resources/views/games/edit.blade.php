@extends('layouts.app')

@section('title', 'Editar - '.$game->titulo)

@section('content')
<div class="container">

    <div class="inicio">
        <h2>Editar Videojuego</h2>
    </div>

    {{-- Mostrar errores --}}
    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-container">
        <form action="{{ route('games.update', $game->slug) }}" 
            method="POST" 
            enctype="multipart/form-data">
            
            @csrf
            @method('PUT')

            {{-- Titulo --}}
            <label for="titulo">Título</label>
            <input type="text" name="titulo" 
                value="{{ old('titulo', $game->titulo) }}" required>

            {{-- Slug --}}
            <label for="slug">Slug</label>
            <input type="text" name="slug" 
                value="{{ old('slug', $game->slug) }}" required>

            {{-- Desarrollador --}}
            <label for="desarrollador">Desarrollador</label>
            <input type="text" name="desarrollador" 
                value="{{ old('desarrollador', $game->desarrollador) }}" required>

            {{-- Fecha Lanzamiento --}}
            <label for="lanzamiento">Fecha de Lanzamiento</label>
            <input type="date" name="lanzamiento" 
                value="{{ old('lanzamiento', $game->lanzamiento) }}" required>

            {{-- Plataforma --}}
            <label for="plataforma">Plataforma</label>
            <input type="text" name="plataforma" 
                value="{{ old('plataforma', $game->plataforma) }}" required>

            {{-- Genero --}}
            <label for="genero">Género</label>
            <input type="text" name="genero" 
                value="{{ old('genero', $game->genero) }}" required>

            {{-- Autor --}}
            <label for="autor">Autor</label>
            <input type="text" name="autor" 
                value="{{ old('autor', $game->autor) }}" required>

            {{-- Descripcion --}}
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" rows="4" required>{{ old('descripcion', $game->descripcion) }}</textarea>

            {{-- Portada actual --}}
            @if($game->portada)
                <label>Portada Actual</label>
                <img src="{{ asset('storage/'.$game->portada) }}" 
                    style="width:150px; margin-bottom:10px; border-radius:8px;">
            @endif

            {{-- Nueva portada --}}
            <label for="portada">Cambiar Portada</label>
            <input type="file" name="portada">

            <button type="submit" class="btn">
                Actualizar Videojuego
            </button>

        </form>
    </div>

</div>
@endsection
