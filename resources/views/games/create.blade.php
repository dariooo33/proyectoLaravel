{{-- resources/views/games/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Añadir Juego')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h1 class="h3 mb-4">➕ Añadir nuevo juego</h1>

            <div class="card shadow-sm">
                <div class="card-body">

                    <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Título --}}
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título *</label>
                            <input
                                type="text"
                                name="titulo"
                                id="titulo"
                                class="form-control @error('titulo') is-invalid @enderror"
                                value="{{ old('titulo') }}"
                                required
                            >
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Desarrollador --}}
                        <div class="mb-3">
                            <label for="desarrollador" class="form-label">Desarrollador *</label>
                            <input
                                type="text"
                                name="desarrollador"
                                id="desarrollador"
                                class="form-control @error('desarrollador') is-invalid @enderror"
                                value="{{ old('desarrollador') }}"
                                required
                            >
                            @error('desarrollador')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Plataforma y Género en la misma fila --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="plataforma" class="form-label">Plataforma *</label>
                                <select name="plataforma" id="plataforma"
                                    class="form-select @error('plataforma') is-invalid @enderror">
                                    <option value="">-- Selecciona --</option>
                                    @foreach(['PC', 'PlayStation', 'Xbox', 'Nintendo', 'Mobile'] as $p)
                                        <option value="{{ $p }}" {{ old('plataforma') == $p ? 'selected' : '' }}>
                                            {{ $p }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plataforma')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="genero" class="form-label">Género *</label>
                                <select name="genero" id="genero"
                                    class="form-select @error('genero') is-invalid @enderror">
                                    <option value="">-- Selecciona --</option>
                                    @foreach(['RPG', 'Acción', 'Estrategia', 'Deportes', 'Aventura', 'Terror', 'Simulación'] as $g)
                                        <option value="{{ $g }}" {{ old('genero') == $g ? 'selected' : '' }}>
                                            {{ $g }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('genero')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Fecha de lanzamiento --}}
                        <div class="mb-3">
                            <label for="lanzamiento" class="form-label">Fecha de lanzamiento *</label>
                            <input
                                type="date"
                                name="lanzamiento"
                                id="lanzamiento"
                                class="form-control @error('lanzamiento') is-invalid @enderror"
                                value="{{ old('lanzamiento') }}"
                                required
                            >
                            @error('lanzamiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea
                                name="descripcion"
                                id="descripcion"
                                rows="4"
                                class="form-control @error('descripcion') is-invalid @enderror"
                            >{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Portada --}}
                        <div class="mb-4">
                            <label for="portada" class="form-label">
                                Portada <small class="text-muted">(jpg, png, gif — máx. 2MB)</small>
                            </label>
                            <input
                                type="file"
                                name="portada"
                                id="portada"
                                class="form-control @error('portada') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/gif"
                            >
                            @error('portada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar juego</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection