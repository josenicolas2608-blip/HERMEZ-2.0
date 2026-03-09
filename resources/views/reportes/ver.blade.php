@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Ubicación del Reporte #{{ $reporte->id }}</h2>

    <p><strong>Usuario:</strong> {{ $reporte->usuario->name }}</p>
    <p><strong>Descripción:</strong> {{ $reporte->descripcion }}</p>

    <div id="map" style="height: 500px; border:1px solid #ccc; border-radius:8px;"></div>

    <a href="{{ route('reportes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>

{{-- Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Coordenadas del reporte
    var lat = {{ $coords[0] }};
    var lng = {{ $coords[1] }};

    // Mapa centrado en la ubicación del reporte
    var map = L.map('map').setView([lat, lng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Marcador
    L.marker([lat, lng])
        .addTo(map)
        .bindPopup("Reporte #{{ $reporte->id }}")
        .openPopup();
</script>
@endsection
