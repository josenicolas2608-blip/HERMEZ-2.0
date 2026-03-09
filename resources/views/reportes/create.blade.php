@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('title', 'Enviar Reporte')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Enviar Nuevo Reporte</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm p-4">
        <form action="{{ route('reportes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="descripcion" class="form-label"><strong>Descripción</strong></label>
                <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Describe el reporte" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Selecciona la ubicación en el mapa</strong></label>
                <div id="map" style="height: 400px; border: 1px solid #ccc; border-radius: 8px;"></div>
                <small class="text-muted">Haz clic en el mapa para marcar la ubicación del problema. Haz clic en el marcador para eliminarlo.</small>
            </div>

            <!-- Campo oculto para guardar coordenadas -->
            <input type="hidden" id="coordenadas" name="coordenadas" required>

            <div class="d-flex justify-content-start mt-3">
                <button type="submit" class="btn btn-success me-2">Enviar Reporte</button>
                <a href="{{ route('mapa.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

{{-- Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Inicializa el mapa centrado en La Paz
    var map = L.map('map').setView([-16.5, -68.15], 13);

    // Capa base
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var marker = null;

    function actualizarCoordenadas(latlng) {
        document.getElementById('coordenadas').value = latlng.lat + ',' + latlng.lng;
    }

    map.on('click', function(e) {
        // Si ya hay un marcador, lo eliminamos
        if(marker) {
            map.removeLayer(marker);
        }

        // Creamos nuevo marcador
        marker = L.marker(e.latlng, { draggable: false }).addTo(map);
        actualizarCoordenadas(e.latlng);

        // Permitir eliminar marcador al hacer clic
        marker.on('click', function() {
            map.removeLayer(marker);
            marker = null;
            document.getElementById('coordenadas').value = '';
        });
    });
</script>
@endsection
