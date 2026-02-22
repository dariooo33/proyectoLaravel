{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Editar perfil')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h1 class="h3 mb-4">✏️ Editar perfil</h1>

            {{-- Mensaje de éxito --}}
            @if(session('status') === 'profile-updated')
                <div class="alert alert-success">Perfil actualizado correctamente.</div>
            @endif

            {{-- Datos personales --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">Información personal</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary"><a class="btn btn-primary" href="{{ route('profile.show') }}"> Guardar cambios</a></button>
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary ms-2">Cancelar</a>
                    </form>
                </div>
            </div>

            {{-- Cambiar contraseña --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">Cambiar contraseña</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Contraseña actual</label>
                            <input type="password" name="current_password" id="current_password"
                                class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control">
                        </div>

                        <button type="submit" class="btn btn-warning">Cambiar contraseña</button>
                    </form>
                </div>
            </div>

            {{-- Eliminar cuenta --}}
            <div class="card shadow-sm border-danger">
                <div class="card-header text-danger">Zona de peligro</div>
                <div class="card-body">
                    <p class="text-muted">Una vez eliminada la cuenta no hay vuelta atrás.</p>
                    <form method="POST" action="{{ route('profile.destroy') }}"
                          onsubmit="return confirm('¿Seguro que quieres eliminar tu cuenta?')">
                        @csrf
                        @method('DELETE')
                        <input type="password" name="password" class="form-control mb-3"
                               placeholder="Introduce tu contraseña para confirmar">
                        <button type="submit" class="btn btn-danger">Eliminar cuenta</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection