@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('title', 'Lista de Reportes')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Reportes Recibidos</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Filtro por tipo de usuario -->
    <form method="GET" action="{{ route('reportes.index') }}" class="mb-3 d-flex align-items-center gap-2">
        <label for="tipo" class="mb-0"><strong>Filtrar por tipo de usuario:</strong></label>
        <select name="tipo" id="tipo" class="form-select w-auto">
            <option value="">Todos</option>
            <option value="usuario" {{ request('tipo') == 'usuario' ? 'selected' : '' }}>Usuario</option>
            <option value="chofer" {{ request('tipo') == 'chofer' ? 'selected' : '' }}>Chofer</option>
        </select>
        <button class="btn btn-primary btn-sm">Filtrar</button>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Descripción</th>
                <th>Coordenadas</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportes as $reporte)
                <tr>
                    <td>{{ $reporte->id }}</td>
                    <td>{{ $reporte->usuario->name }}</td>
                    <td>{{ $reporte->usuario->role->nombre }}</td>
                    <td>{{ $reporte->descripcion }}</td>

                    <td>
                        <a href="{{ route('reportes.ver', $reporte->id) }}" 
                            class="btn btn-success btn-sm">
                            Ver ubicación
                        </a>
                    </td>

                    <td>{{ $reporte->created_at->format('d/m/Y H:i') }}</td>

                    <td class="d-flex gap-1">

                        {{-- Botón de validar --}}
                        @if(!$reporte->validado)
                            <form action="{{ route('reportes.validar', $reporte->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">
                                    Validar reporte
                                </button>
                            </form>
                        @else
                            <span class="badge bg-success">Validado</span>
                        @endif

                        {{-- Botón de eliminar --}}
                        <form action="{{ route('reportes.destroy', $reporte->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este reporte?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay reportes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
