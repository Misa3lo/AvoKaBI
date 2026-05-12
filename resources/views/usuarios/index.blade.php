@extends('layouts.app')

@section('title', 'Directorio de Productores')

@section('content')
    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted m-0" style="color: var(--color-text) !important;">
            Administra el padrón de productores y dueños de unidades de producción de aguacate.
        </p>
        <a href="{{ route('usuarios.create') }}" class="btn-pricing btn-solid" style="width: auto; padding: 10px 25px;">
            <i class="fas fa-user-plus"></i> Agregar Nuevo Dueño
        </a>
    </div>

    @if ($usuarios->isEmpty())
        <div class="empty-state">
            <i class="fas fa-users-slash fa-3x mb-3 text-muted"></i>
            <h3>Sin registros</h3>
            <p>No se han registrado usuarios (dueños de parcelas) aún.</p>
        </div>
    @else
        <div class="pricing-container">
            @foreach ($usuarios as $usuario)
                {{-- Usamos la clase 'enterprise' para mantener el encabezado sólido verde/oscuro --}}
                <div class="card-pricing enterprise">
                    <div class="header-box">
                        {{-- Nombre del Productor --}}
                        <h3>{{ $usuario->Name }}</h3>
                    </div>

                    <div class="price-section">
                        <i class="fas fa-user-circle"></i>
                        <div class="subtitle">Perfil del Productor</div>
                    </div>

                    <ul class="features-list">
                        <li>
                            <i class="fas fa-id-badge"></i>
                            <strong>ID Sistema:</strong> #{{ $usuario->Id }}
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <strong>Teléfono:</strong> {{ $usuario->Phone }}
                        </li>
                        <li>
                            <i class="fas fa-user-tag"></i>
                            <strong>Rol:</strong>
                            <span class="badge {{ $usuario->role == 'admin' ? 'bg-primary' : 'bg-secondary' }}">
                                {{ strtoupper($usuario->role ?? 'cliente') }}
                            </span>
                        </li>
                        <li>
                            <i class="fas fa-calendar-check"></i>
                            <strong>Registro:</strong>
                            {{ $usuario->Created_at ? $usuario->Created_at->format('d/m/Y') : 'S/D' }}
                        </li>
                    </ul>

                    <div class="actions-section">
                        <a href="{{ route('usuarios.edit', $usuario->Id) }}" class="btn-pricing btn-outline">
                            <i class="fas fa-user-edit"></i> Editar Perfil
                        </a>

                        {{-- Formulario de eliminación --}}
                        <form action="{{ route('usuarios.destroy', $usuario->Id) }}" method="POST" class="w-100">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-pricing text-danger border-0 bg-transparent w-100"
                                    style="font-size: 0.85rem; font-weight: 600;"
                                    onclick="return confirm('¿Eliminar a {{ $usuario->Name }}?')">
                                <i class="fas fa-user-minus"></i> Eliminar Usuario
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
