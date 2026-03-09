@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Vehículos Registrados</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Botón nuevo vehículo -->
    <div class="mb-3">
        <a href="{{ route('vehiculos.create') }}" class="btn btn-primary">Nuevo Vehículo</a>
    </div>

    <!-- FILTROS -->
    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('vehiculos.index') }}" class="row g-3">

            <!-- Filtro por línea -->
            <div class="col-md-4">
                <label class="form-label">Línea</label>
                <select name="linea_id" class="form-select">
                    <option value="">Todas</option>
                    @foreach($lineas as $linea)
                        <option value="{{ $linea->id }}" {{ request('linea_id') == $linea->id ? 'selected' : '' }}>
                            {{ $linea->nombre_linea }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filtro por tipo -->
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="">Todos</option>
                    <option value="minibus" {{ request('tipo') == 'minibus' ? 'selected' : '' }}>Minibus</option>
                    <option value="bus" {{ request('tipo') == 'bus' ? 'selected' : '' }}>Bus</option>
                    <option value="taxi" {{ request('tipo') == 'taxi' ? 'selected' : '' }}>Taxi</option>
                </select>
            </div>

            <!-- Filtro por color -->
            <div class="col-md-4">
                <label class="form-label">Color</label>
                <input type="text" name="color" class="form-control" placeholder="Ej: rojo, blanco" value="{{ request('color') }}">
            </div>

            <div class="col-md-12 text-end">
                <button class="btn btn-success">Filtrar</button>
                <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- LISTA EN TARJETAS (3 columnas) -->
    <div class="row g-4">
    @forelse($vehiculos as $vehiculo)
        <div class="col-sm-6 col-md-3">
            <div class="card h-100 shadow-sm p-2">
                <!-- Imagen -->
                @if($vehiculo->fotografia)
                    <img src="{{ asset('storage/' . $vehiculo->fotografia) }}"
                         class="card-img-top rounded"
                         style="height:200px; object-fit:cover;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                         style="height:200px;">
                        Sin fotografía
                    </div>
                @endif

                <div class="card-body">
                    <h5 class="card-title">Placa: {{ $vehiculo->placa }}</h5>
                    <p class="card-text mb-1"><strong>Tipo:</strong> {{ ucfirst($vehiculo->tipo) }}</p>
                    <p class="card-text mb-1"><strong>Color:</strong> {{ $vehiculo->color ?? 'No especificado' }}</p>
                    <p class="card-text mb-1"><strong>Línea:</strong> {{ $vehiculo->linea->nombre_linea ?? 'Sin línea' }}</p>
                </div>

                <div class="card-footer text-center d-grid gap-1" style="width: max-content; margin: 0 auto;">
                    <a href="{{ route('vehiculos.edit', $vehiculo->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('vehiculos.destroy', $vehiculo->id) }}" method="POST" onsubmit="return confirm('Eliminar?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">No hay vehículos registrados.</p>
    @endforelse
</div>


    <!-- PAGINACIÓN -->
    <div class="mt-3">
        {{ $vehiculos->withQueryString()->links() }}
    </div>

</div>
@endsection
