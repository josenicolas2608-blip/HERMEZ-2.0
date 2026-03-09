<?php

namespace App\Http\Controllers;

use App\Models\Linea;
use App\Models\VehiculoEstado;
use Illuminate\Http\Request;

class LineaController extends Controller
{
   
   public function index()
    {
        // Traer todas las líneas con sus vehículos
        $lineas = Linea::with('vehiculos')->get();

        $alertas = [];

        foreach ($lineas as $linea) {
            $vehiculosIds = $linea->vehiculos->pluck('id');

            // Tomar el último estado de cada vehículo
            $ultimosEstados = VehiculoEstado::whereIn('vehiculo_id', $vehiculosIds)
                                ->latest('created_at')
                                ->get()
                                ->groupBy('vehiculo_id')
                                ->map(fn($estados) => $estados->first()->estado);

            $total = count($vehiculosIds);
            if ($total == 0) {
                $alertas[$linea->id] = 'Sin vehículos';
                continue;
            }

            $llenos = $ultimosEstados->filter(fn($e) => $e == 'lleno')->count();
            $medios = $ultimosEstados->filter(fn($e) => $e == 'medio')->count();

            // Lógica de saturación
            if ($llenos / $total >= 0.5) {
                $alertas[$linea->id] = "Saturada";
            } elseif (($llenos + $medios)/$total >= 0.5) {
                $alertas[$linea->id] = "Posiblemente saturada";
            } else {
                $alertas[$linea->id] = "Vacía";
            }
        }

        // Pasar líneas y alertas a la vista
        return view('lineas.index', compact('lineas', 'alertas'));
    }

    /**
     * Mostrar formulario para crear nueva línea.
     */
    public function create()
    {
        return view('lineas.create');
    }

    /**
     * Guardar una nueva línea.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_linea' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'ruta' => 'nullable|string',
        ]);

        Linea::create($request->only('nombre_linea', 'descripcion', 'ruta'));

        return redirect()->route('lineas.index')->with('success', 'Línea creada correctamente.');
    }

    /**
     * Mostrar formulario para editar una línea.
     */
    public function edit($id)
    {
        $linea = Linea::findOrFail($id);
        return view('lineas.edit', compact('linea'));
    }

    /**
     * Actualizar línea existente.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_linea' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'ruta' => 'nullable|string',
        ]);

        $linea = Linea::findOrFail($id);
        $linea->update($request->only('nombre_linea', 'descripcion', 'ruta'));

        return redirect()->route('lineas.index')->with('success', 'Línea actualizada correctamente.');
    }

    /**
     * Eliminar una línea.
     */
    public function destroy($id)
    {
        $linea = Linea::findOrFail($id);
        $linea->delete();

        return redirect()->route('lineas.index')->with('success', 'Línea eliminada correctamente.');
    }

    /**
     * Ver una línea específica.
     */
    public function ver($id)
    {
        $linea = Linea::findOrFail($id);
        return view('lineas.ver', compact('linea'));
    }

    public function calcularSaturacion()
{
    $lineas = Linea::with('vehiculos')->get();
    $alertas = [];

    foreach ($lineas as $linea) {
        $vehiculosIds = $linea->vehiculos->pluck('id');

        // Tomar el último estado de cada vehículo
        $ultimosEstados = VehiculoEstado::whereIn('vehiculo_id', $vehiculosIds)
                            ->latest('created_at')
                            ->get()
                            ->groupBy('vehiculo_id')
                            ->map(fn($estados) => $estados->first()->estado);

        $total = count($vehiculosIds);
        $llenos = $ultimosEstados->filter(fn($e) => $e == 'lleno')->count();
        $medios = $ultimosEstados->filter(fn($e) => $e == 'medio')->count();

        // Lógica simple de saturación
        if($llenos / $total >= 0.5){
            $alertas[$linea->id] = "Línea {$linea->nombre} saturada";
        } elseif (($llenos + $medios)/$total >= 0.5) {
            $alertas[$linea->id] = "Línea {$linea->nombre} posiblemente saturada después";
        } else {
            $alertas[$linea->id] = "Línea {$linea->nombre} vacía";
        }
    }

    return view('lineas.saturacion', compact('alertas'));
}

}
