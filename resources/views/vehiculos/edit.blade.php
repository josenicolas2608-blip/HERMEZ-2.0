@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Editar Vehículo</h2>

    <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Placa -->
        <div class="mb-3">
            <label for="placa" class="form-label">Placa</label>
            <input 
                type="text" 
                class="form-control" 
                id="placa" 
                name="placa" 
                value="{{ old('placa', $vehiculo->placa) }}" 
                required
            >
        </div>

        <!-- Tipo -->
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select class="form-select" id="tipo" name="tipo" required>
                <option value="">Seleccione un tipo</option>
                <option value="minibus" {{ old('tipo', $vehiculo->tipo) == 'minibus' ? 'selected' : '' }}>Minibus</option>
                <option value="bus" {{ old('tipo', $vehiculo->tipo) == 'bus' ? 'selected' : '' }}>Bus</option>
                <option value="taxi" {{ old('tipo', $vehiculo->tipo) == 'taxi' ? 'selected' : '' }}>Taxi</option>
                <option value="trufi" {{ old('tipo', $vehiculo->tipo) == 'trufi' ? 'selected' : '' }}>Trufi</option>
            </select>
        </div>

        <!-- Color -->
        <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input 
                type="text" 
                class="form-control" 
                id="color" 
                name="color" 
                value="{{ old('color', $vehiculo->color) }}" 
                placeholder="Ej: rojo, blanco, azul"
            >
        </div>

        <!-- Línea -->
        <div class="mb-3">
            <label for="linea_id" class="form-label">Línea</label>
            <select class="form-control" id="linea_id" name="linea_id" required>
                <option value="">Seleccione una línea</option>
                @foreach($lineas as $linea)
                    <option 
                        value="{{ $linea->id }}" 
                        {{ old('linea_id', $vehiculo->linea_id) == $linea->id ? 'selected' : '' }}>
                        {{ $linea->nombre_linea }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Foto actual -->
        <div class="mb-3">
            <label class="form-label">Foto actual</label><br>
            @if($vehiculo->fotografia)
                <img src="{{ asset('storage/' . $vehiculo->fotografia) }}" 
                     alt="Foto del vehículo" 
                     class="img-thumbnail" 
                     style="max-width: 200px;">
            @else
                <p>No hay foto registrada.</p>
            @endif
        </div>

        <!-- Subir nueva foto -->
        <div class="mb-3">
            <label for="fotografia" class="form-label">Cambiar foto (opcional)</label>
            <input 
                type="file" 
                class="form-control" 
                id="fotografia" 
                name="fotografia"
                accept="image/*"
            >
        </div>

        <button type="submit" class="btn btn-success mt-3">Actualizar Vehículo</button>
        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
