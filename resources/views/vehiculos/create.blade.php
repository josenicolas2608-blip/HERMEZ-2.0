@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Registrar Nuevo Vehículo</h2>

    <!-- Mostrar errores -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vehiculos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Placa -->
        <div class="mb-3">
            <label for="placa" class="form-label">Placa</label>
            <input type="text" class="form-control" id="placa" name="placa" required>
        </div>

        <!-- Tipo -->
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select class="form-select" id="tipo" name="tipo" required>
                <option value="">Seleccione un tipo</option>
                <option value="minibus">Minibus</option>
                <option value="bus">Bus</option>
                <option value="taxi">Taxi</option>
                <option value="trufi">Trufi</option>
            </select>
        </div>

        <!-- Color -->
        <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="text" class="form-control" id="color" name="color" placeholder="Ej: blanco, rojo, azul">
        </div>

        <!-- Línea -->
        <div class="mb-3">
            <label for="linea_id" class="form-label">Línea</label>
            <select class="form-select" id="linea_id" name="linea_id" required>
                <option value="">Seleccione una línea</option>
                @foreach($lineas as $linea)
                    <option value="{{ $linea->id }}">{{ $linea->nombre_linea }}</option>
                @endforeach
            </select>
        </div>

        <!-- Fotografía -->
        <div class="mb-3">
            <label for="fotografia" class="form-label">Fotografía del Vehículo</label>
            <input type="file" class="form-control" id="fotografia" name="fotografia" accept="image/*">
            <small class="text-muted">Opcional — formatos permitidos: JPG, PNG. Máx 4MB.</small>
        </div>

        <!-- Botones -->
        <button type="submit" class="btn btn-success mt-3">Guardar Vehículo</button>
        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
