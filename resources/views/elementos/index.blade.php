@extends('layouts.app')

@section('title', 'Catálogo de Nutrientes')

@section('content')
    <div class="action-bar d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted m-0" style="color: var(--color-text) !important;">
            Define los elementos químicos y sus valores de referencia para el cálculo Kenworthy.
        </p>
        <a href="{{ route('elementos.create') }}" class="btn-pricing btn-solid" style="width: auto; padding: 10px 25px;">
            <i class="fas fa-plus-circle"></i> Agregar Nuevo Nutriente
        </a>
    </div>

    <div class="pricing-container">
        @foreach($elementos as $elemento)
            {{-- Mantenemos la clase 'enterprise' para el encabezado sólido --}}
            <div class="card-pricing enterprise">
                <div class="header-box">
                    {{-- Nombre del Elemento --}}
                    <h3>{{ $elemento->Name }}</h3>
                </div>

                <div class="price-section">
                    <i class="fas fa-flask"></i>
                    <div class="subtitle">Parámetros Minerales</div>
                </div>

                <ul class="features-list">
                    <li>
                        <i class="fas fa-vial"></i>
                        {{-- Cambié 'Symbol' por el nombre real de tu columna --}}
                        <strong>Símbolo:</strong> {{ $elemento->Symbol ?? 'S/S' }}
                    </li>
                    <li>
                        <i class="fas fa-tag"></i>
                        <strong>Unidad:</strong> {{ $elemento->Unit }}
                    </li>

                    {{--
                       IMPORTANTE:
                       1. Usamos 'references' (plural) porque así está en el modelo.
                       2. Usamos 'first()' porque la relación es HasMany (muchos),
                          así tomamos el primer valor de referencia disponible.
                    --}}
                    <li>
                        <i class="fas fa-chart-line"></i>
                        <strong>Media (P):</strong> {{ $elemento->references->first()->Reference_value ?? '0.00' }}
                    </li>
                    <li>
                        <i class="fas fa-wave-square"></i>
                        <strong>Desviación (S):</strong> {{ $elemento->references->first()->Variation_coefficient ?? '0.00' }}
                    </li>
                    <li>
                        <i class="fas fa-calendar-alt"></i>
                        <span>Registro: {{ $elemento->Created_at ? $elemento->Created_at->format('d/m/Y') : 'S/D' }}</span>
                    </li>
                </ul>

                <div class="actions-section">
                    <a href="{{ route('elementos.edit', $elemento->Id) }}" class="btn-pricing btn-outline">
                        <i class="fas fa-cog"></i> Configurar Nutriente
                    </a>

                    {{-- Formulario de eliminación integrado en el estilo --}}
                    <form action="{{ route('elementos.destroy', $elemento->Id) }}" method="POST" class="w-100">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-pricing text-danger border-0 bg-transparent w-100"
                                style="font-size: 0.85rem; font-weight: 600;"
                                onclick="return confirm('¿Eliminar {{ $elemento->Name }}?')">
                            <i class="fas fa-trash-alt"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
