@extends('layouts.dashboard')
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Registrar Nueva Línea</h2>

    <form action="{{ route('lineas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre_linea" class="form-label">Nombre de Línea</label>
            <input type="text" class="form-control" id="nombre_linea" name="nombre_linea" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <input type="text" class="form-control" id="descripcion" name="descripcion">
        </div>

        <div class="mb-3">
            <label class="form-label">Selecciona la Ruta en el Mapa</label>
            <div id="map" style="height: 450px; border: 1px solid #ccc; border-radius: 8px;"></div>
            <small class="text-muted">Haz clic para agregar puntos. Haz clic en un marcador para eliminarlo.</small>
        </div>

        <!-- Campo oculto para ruta -->
        <input type="hidden" id="ruta" name="ruta">

        <button type="submit" class="btn btn-success mt-3">Guardar Línea</button>
        <a href="{{ route('lineas.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>

{{-- Leaflet y plugins --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
    // Inicializa el mapa centrado en La Paz
    var map = L.map('map').setView([-16.5, -68.15], 13);

    // Capa base OSM
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Variables de control
    var waypoints = [];
    var markers = [];
    var routingControl = null;

    // Función para actualizar la ruta y campo oculto
    function actualizarRuta() {
        if (routingControl) {
            map.removeControl(routingControl);
        }

        if (waypoints.length >= 2) {
            routingControl = L.Routing.control({
                waypoints: waypoints,
                routeWhileDragging: false,
                draggableWaypoints: false,
                addWaypoints: false,
                show: false,
                lineOptions: { styles: [{ color: 'blue', weight: 5 }] },
                createMarker: function() { return null; }
            }).addTo(map);
        }

        document.getElementById('ruta').value = JSON.stringify(waypoints.map(p => [p.lat, p.lng]));
    }

    // Función para agregar marcador y permitir eliminarlo
    function agregarMarcador(latlng) {
        var marker = L.marker(latlng, { draggable: false }).addTo(map);
        markers.push(marker);
        waypoints.push(L.latLng(latlng.lat, latlng.lng));

        marker.on('click', function() {
            var i = markers.indexOf(marker);
            if (i !== -1) {
                map.removeLayer(marker);
                markers.splice(i, 1);
                waypoints.splice(i, 1);
                actualizarRuta();
            }
        });

        actualizarRuta();
    }

    // Evento: clic en el mapa agrega marcador
    map.on('click', function(e) {
        agregarMarcador(e.latlng);
    });
</script>
@endsection
