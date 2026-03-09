@extends('layouts.dashboard')

@section('main-class', 'full-map')

@section('title', 'Mapa Principal')

@section('content')
<!-- Botón para mostrar/ocultar filtro -->
<button id="btn-filtrar-lineas" style="position: absolute; top: 10px; right: 10px; z-index: 1000; padding: 8px 12px; border-radius: 6px; background: #007bff; color: white; border: none; cursor: pointer;">
    Filtrar Líneas
</button>

<!-- Incluimos el layout parcial -->
@include('layouts.filtrarLinea', ['lineas' => $lineas])

<!-- Contenedor del mapa -->
<div id="map" style="width: 100%; height: 100vh;"></div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([-16.5, -68.15], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var lineas = @json($lineas);
    var reportes = @json($reportesValidados); // Reportes validados desde el controlador
    var capasLineas = {}; // Para almacenar polilíneas de cada línea
    var marcadoresLineas = {}; // Para los marcadores

    function getRandomColor() {
        var letters = '0123456789ABCDEF';
        var color = '#';
        for (var i = 0; i < 6; i++) color += letters[Math.floor(Math.random() * 16)];
        return color;
    }

    // ================================
    // Crear polilíneas y marcadores de líneas
    // ================================
    lineas.forEach(function(linea) {
        if (linea.ruta) {
            var coords = JSON.parse(linea.ruta);
            capasLineas[linea.id] = L.polyline(coords, { color: getRandomColor(), weight: 5 });
            marcadoresLineas[linea.id] = coords.map((c,i) => 
                L.marker(c).bindPopup(linea.nombre_linea + ' - Parada ' + (i+1))
            );
        }
    });

    // Mostrar/ocultar líneas con checkboxes
    document.querySelectorAll('.linea-checkbox').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var id = parseInt(this.value);
            if (this.checked) {
                capasLineas[id].addTo(map);
                marcadoresLineas[id].forEach(m => m.addTo(map));
            } else {
                map.removeLayer(capasLineas[id]);
                marcadoresLineas[id].forEach(m => map.removeLayer(m));
            }
        });
    });

    // Mostrar/ocultar panel de filtrado
    var btnFiltro = document.getElementById('btn-filtrar-lineas');
    var panelFiltro = document.getElementById('lineas-selector');

    btnFiltro.addEventListener('click', function() {
        if (panelFiltro.style.display === 'none' || panelFiltro.style.display === '') {
            panelFiltro.style.display = 'block';
        } else {
            panelFiltro.style.display = 'none';
        }
    });

    // ================================
    // Marcadores de reportes validados
    // ================================
    var layerReportes = L.layerGroup().addTo(map);

    reportes.forEach(function(reporte) {
        if (!reporte.coordenadas) return;

        var partes = reporte.coordenadas.split(',');
        var lat = parseFloat(partes[0]);
        var lng = parseFloat(partes[1]);

        var marker = L.marker([lat, lng])
            .bindPopup("<strong>Reporte:</strong><br>" + (reporte.descripcion || 'Sin descripción'));

        layerReportes.addLayer(marker);
    });

    // Función para mostrar/ocultar reportes según zoom
    function actualizarReportes() {
        var zoom = map.getZoom();
        if (zoom >= 14) {
            if (!map.hasLayer(layerReportes)) map.addLayer(layerReportes);
        } else {
            if (map.hasLayer(layerReportes)) map.removeLayer(layerReportes);
        }
    }

    map.on('zoomend', actualizarReportes);
    actualizarReportes(); // Inicialmente según zoom actual
</script>
@endsection
