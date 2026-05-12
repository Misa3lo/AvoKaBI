@extends('layouts.app')

@section('title', 'Registrar Nuevo Dueño de Parcela')

@section('content')

    <div class="card-form">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="Name"><i class="fas fa-id-card"></i> Nombre Completo:</label>
                {{-- name="Name" en lugar de "nombre" --}}
                <input type="text" id="Name" name="Name" value="{{ old('Name') }}" required>
                @error('Name') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="mb-3">
                <label>Teléfono</label>
                <input type="text" name="Phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Rol de Usuario</label>
                <select name="role" class="form-select" required>
                    <option value="cliente">Cliente</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña:</label>
                {{-- name="Password" en lugar de "password" --}}
                <input type="password" id="password" name="password" required>
                @error('password') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">Registrar Dueño</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

@endsection
