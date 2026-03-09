@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Lista de Líneas</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('lineas.create') }}" class="btn btn-primary">Nueva Línea</a>
    </div>

    <table class="table table-bordered">
        <thead>
    <tr>
        <th>ID</th>
        <th>Nombre de Línea</th>
        <th>Descripción</th>
        <th>Ruta</th>
        <th>Saturación</th> <!-- nueva columna -->
        <th>Acciones</th>
    </tr>
</thead>
<tbody>
    @forelse($lineas as $linea)
        <tr>
            <td>{{ $linea->id }}</td>
            <td>{{ $linea->nombre_linea }}</td>
            <td>{{ $linea->descripcion }}</td>
            <td>
                <a href="{{ route('lineas.ver', $linea->id) }}" class="btn btn-success btn-sm">Ver Ruta</a>
            </td>
            <td>
                {{ $alertas[$linea->id] ?? 'Sin información' }} <!-- mostrar saturación -->
            </td>
            <td>
                <a href="{{ route('lineas.edit', $linea->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('lineas.destroy', $linea->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Seguro que deseas eliminar esta línea?')">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">No hay líneas registradas.</td>
        </tr>
    @endforelse
</tbody>
    </table>
</div>
@endsection
