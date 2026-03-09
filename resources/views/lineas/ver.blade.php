@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Ruta de la Línea: {{ $linea->nombre_linea }}</h2>
    <p><strong>Descripción:</strong> {{ $linea->descripcion }}</p>

    <div id="map" style="height: 500px; border:1px solid #ccc; border-radius:8px;"></div>

    <a href="{{ route('lineas.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>

{{-- Leaflet y plugins --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
    // Inicializar mapa
    var map = L.map('map').setView([-16.5, -68.15], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var coords = @json($linea->ruta ? json_decode($linea->ruta) : []);

    if (coords.length >= 2) {
        var waypoints = coords.map(c => L.latLng(c[0], c[1]));
        L.Routing.control({
            waypoints: waypoints,
            routeWhileDragging: false,
            draggableWaypoints: false,
            addWaypoints: false,
            show: false,
            lineOptions: { styles: [{color: 'blue', weight: 5}] },
            createMarker: function(i, wp) {
                return L.marker(wp.latLng).bindPopup('Parada ' + (i+1));
            }
        }).addTo(map);

        var group = new L.featureGroup(waypoints.map(wp => L.marker(wp)));
        map.fitBounds(group.getBounds().pad(0.5));
    }
</script>
@endsection
