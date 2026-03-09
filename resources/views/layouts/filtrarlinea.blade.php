<div id="lineas-selector" style="display: none; position: absolute; top: 10px; left: 10px; z-index: 1000; background: white; padding: 10px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3);">
    <label><strong>Filtrar Líneas:</strong></label><br>
    @foreach($lineas as $linea)
        <input type="checkbox" class="linea-checkbox" value="{{ $linea->id }}" id="linea-{{ $linea->id }}">
        <label for="linea-{{ $linea->id }}">{{ $linea->nombre_linea }}</label><br>
    @endforeach
</div>
