@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2>Asignación Chofer – Vehículo</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <a href="{{ route('chofervehiculo.create') }}" class="btn btn-primary mb-3">
        Asignar Nuevo Chofer
    </a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Chofer</th>
                <th>Vehículo</th>
                <th>Opciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($asignaciones as $a)
                <tr>
                    <td>{{ $a->chofer->name }}</td>
                    <td>{{ $a->vehiculo->placa ?? 'Sin placa' }}</td>

                    <td>
                        <a href="{{ route('chofervehiculo.edit', $a->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('chofervehiculo.destroy', $a->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar asignación?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
