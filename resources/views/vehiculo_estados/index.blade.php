@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2>Estados de Vehículos</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Vehículo</th>
                <th>Estado</th>
                <th>Fecha y Hora</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estados as $estado)
                <tr>
                    <td>{{ $estado->vehiculo->placa ?? 'Sin placa' }}</td>
                    <td>{{ ucfirst($estado->estado) }}</td>
                    <td>{{ $estado->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
