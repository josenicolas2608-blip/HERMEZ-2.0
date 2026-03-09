@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
@section('content')
<div class="container mt-4">
    <h2>Editar Asignación Chofer-Vehículo</h2>

    <form action="{{ route('chofervehiculo.update', $choferVehiculo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Chofer</label>
            <select name="user_id" class="form-control" required>
                @foreach($choferes as $chofer)
                    <option value="{{ $chofer->id }}" {{ $chofer->id == $choferVehiculo->user_id ? 'selected' : '' }}>
                        {{ $chofer->name }}
                    </option>
                @endforeach
            </select>
            @error('user_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Vehículo</label>
            <select name="vehiculo_id" class="form-control" required>
                @foreach($vehiculos as $vehiculo)
                    <option value="{{ $vehiculo->id }}" {{ $vehiculo->id == $choferVehiculo->vehiculo_id ? 'selected' : '' }}>
                        {{ $vehiculo->placa }}
                    </option>
                @endforeach
            </select>
            @error('vehiculo_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('chofervehiculo.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
