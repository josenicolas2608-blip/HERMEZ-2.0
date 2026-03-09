@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2>Registrar Estado del Vehículo</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <p class="mt-3"><strong>Vehículo asignado:</strong> {{ $vehiculos->first()->placa ?? 'Sin vehículo asignado' }}</p>

    <div class="d-flex gap-3 mt-4 justify-content-center flex-wrap">

        <!-- BOTÓN VERDE -->
        <form action="{{ route('vehiculo_estados.store') }}" method="POST">
            @csrf
            <input type="hidden" name="vehiculo_id" value="{{ $vehiculos->first()->id ?? '' }}">
            <input type="hidden" name="estado" value="vacio">
            <button class="btn btn-lg" 
                style="background:#28a745;color:white;padding:40px 60px;font-size:20px;border-radius:8px;">
                vacio
            </button>
        </form>

        <!-- BOTÓN AMARILLO -->
        <form action="{{ route('vehiculo_estados.store') }}" method="POST">
            @csrf
            <input type="hidden" name="vehiculo_id" value="{{ $vehiculos->first()->id ?? '' }}">
            <input type="hidden" name="estado" value="medio">
            <button class="btn btn-lg" 
                style="background:#ffc107;color:black;padding:40px 60px;font-size:20px;border-radius:8px;">
                Medio
            </button>
        </form>

        <!-- BOTÓN ROJO -->
        <form action="{{ route('vehiculo_estados.store') }}" method="POST">
            @csrf
            <input type="hidden" name="vehiculo_id" value="{{ $vehiculos->first()->id ?? '' }}">
            <input type="hidden" name="estado" value="lleno">
            <button class="btn btn-lg" 
                style="background:#dc3545;color:white;padding:40px 60px;font-size:20px;border-radius:8px;">
                Saturado
            </button>
        </form>

    </div>
</div>
@endsection
