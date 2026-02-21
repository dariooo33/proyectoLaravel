@extends('layouts.app')

@section('title', 'Añadir Videojuego')

@section('content')
<div class="container">

    <div class="inicio">
        <h2>Añadir Nuevo Videojuego</h2>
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
        <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Titulo --}}
            <label for="titulo">Título</label>
            <input type="text" name="titulo" value="{{ old('titulo') }}" required>

            {{-- Slug --}}
            <label for="slug">Slug</label>
            <input type="text" name="slug" value="{{ old('slug') }}" required>

            {{-- Desarrollador --}}
            <label for="desarrollador">Desarrollador</label>
            <input type="text" name="desarrollador" value="{{ old('desarrollador') }}" required>

            {{-- Fecha Lanzamiento --}}
            <label for="lanzamiento">Fecha de Lanzamiento</label>
            <input type="date" name="lanzamiento" value="{{ old('lanzamiento') }}" required>

            {{-- Plataforma --}}
            <label for="plataforma">Plataforma</label>
            <input type="text" name="plataforma" value="{{ old('plataforma') }}" required>

            {{-- Genero --}}
            <label for="genero">Género</label>
            <input type="text" name="genero" value="{{ old('genero') }}" required>

            {{-- Autor --}}
            <label for="autor">Autor</label>
            <input type="text" name="autor" value="{{ old('autor') }}" required>

            {{-- Descripcion --}}
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" rows="4" required>{{ old('descripcion') }}</textarea>

            {{-- Portada --}}
            <label for="portada">Portada</label>
            <input type="file" name="portada">

            <button type="submit" class="btn">Guardar Videojuego</button>
        </form>
    </div>

</div>
@endsection
