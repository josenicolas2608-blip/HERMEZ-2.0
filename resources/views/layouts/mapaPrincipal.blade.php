{{-- resources/views/layouts/mapaPrincipal.blade.php --}}

<!-- Botón del filtro -->
<button id="btn-filtrar-lineas" 
    style="position: absolute; top: 10px; right: 10px; z-index: 1000; 
    padding: 8px 12px; border-radius: 6px; background: #007bff; 
    color: white; border: none; cursor: pointer;">
    Filtrar Líneas
</button>

<!-- Panel de filtrado -->
@include('layouts.filtrarLinea', ['lineas' => $lineas])

<!-- Contenedor del mapa -->
<div id="map" style="height: 100vh; width: 100%;"></div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    /* ================================
       LIMITES DE LA PAZ
    =================================*/
    var bounds = L.latLngBounds(
        L.latLng(-16.30, -68.30),  // Noroeste
        L.latLng(-16.70, -67.90)   // Sureste
    );

    var map = L.map('map', {
        center: [-16.5, -68.15],
        zoom: 13,
        minZoom: 12,
        maxZoom: 18,
        maxBounds: bounds,
        maxBoundsViscosity: 1.0
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    /* ================================
       LINEAS Y RUTAS
    =================================*/
    var lineas = @json($lineas);
    var capasLineas = {};
    var marcadoresLineas = {};

    function getRandomColor() {
        var letters = '0123456789ABCDEF';
        var color = '#';
        for (var i = 0; i < 6; i++) color += letters[Math.floor(Math.random() * 16)];
        return color;
    }

    lineas.forEach(function(linea) {
        if (linea.ruta) {
            var coords = JSON.parse(linea.ruta);

            // Guardamos la polilínea
            capasLineas[linea.id] = L.polyline(coords, { 
                color: getRandomColor(), 
                weight: 5 
            });

            // Guardamos marcadores
            marcadoresLineas[linea.id] = coords.map((c, i) =>
                L.marker(c).bindPopup(linea.nombre_linea + ' - Parada ' + (i + 1))
            );
        }
    });

    /* ================================
       MOSTRAR / OCULTAR LÍNEAS
    =================================*/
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

    /* ================================
       PANEL DEL FILTRO
    =================================*/
    var btnFiltro = document.getElementById('btn-filtrar-lineas');
    var panelFiltro = document.getElementById('lineas-selector');

    btnFiltro.addEventListener('click', function() {
        panelFiltro.style.display = 
            (panelFiltro.style.display === 'none' || panelFiltro.style.display === '') 
            ? 'block' 
            : 'none';
    });
</script>
@endpush
