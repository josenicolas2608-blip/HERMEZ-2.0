@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
@section('content')
<div class="container mt-4">
    <h2>Asignar Vehículo a Chofer</h2>

    <form action="{{ route('chofervehiculo.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Chofer</label>
            <select name="user_id" class="form-control" required>
                <option value="">Seleccionar chofer</option>
                @foreach($choferes as $chofer)
                    <option value="{{ $chofer->id }}">{{ $chofer->name }}</option>
                @endforeach
            </select>
            @error('user_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Vehículo</label>
            <select name="vehiculo_id" class="form-control" required>
                <option value="">Seleccionar vehículo</option>
                @foreach($vehiculos as $vehiculo)
                    <option value="{{ $vehiculo->id }}">{{ $vehiculo->placa }}</option>
                @endforeach
            </select>
            @error('vehiculo_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('chofervehiculo.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
