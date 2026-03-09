<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Linea;
use Illuminate\Support\Facades\Storage;

class VehiculoController extends Controller
{
    // Mostrar todos los vehículos
    public function index(Request $request)
{
    // Obtener todas las líneas para los filtros
    $lineas = Linea::all();

    // Consulta de vehículos con filtros
    $vehiculos = Vehiculo::with('linea')
        ->when($request->linea_id, function($query) use ($request) {
            return $query->where('linea_id', $request->linea_id);
        })
        ->when($request->tipo, function($query) use ($request) {
            return $query->where('tipo', $request->tipo);
        })
        ->when($request->color, function($query) use ($request) {
            return $query->where('color', 'LIKE', '%'.$request->color.'%');
        })
        ->paginate(12);

    return view('vehiculos.index', compact('vehiculos', 'lineas'));
}


    // Mostrar formulario de creación
    public function create()
    {
        $lineas = Linea::all();
        return view('vehiculos.create', compact('lineas'));
    }

    // Guardar vehículo
    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|unique:vehiculos,placa',
            'tipo' => 'required',
            'linea_id' => 'required|exists:lineas,id',
            'color' => 'nullable|string|max:50',
            'fotografia' => 'nullable|image|max:4096', // 4 MB
        ]);

        // Guardar foto si existe
        $rutaFoto = null;
        if ($request->hasFile('fotografia')) {
            $rutaFoto = $request->file('fotografia')->store('vehiculos', 'public');
        }

        Vehiculo::create([
            'placa' => $request->placa,
            'tipo' => $request->tipo,
            'linea_id' => $request->linea_id,
            'color' => $request->color,
            'fotografia' => $rutaFoto,
        ]);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo creado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Vehiculo $vehiculo)
    {
        $lineas = Linea::all();
        return view('vehiculos.edit', compact('vehiculo', 'lineas'));
    }

    // Actualizar vehículo
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'placa' => 'required|unique:vehiculos,placa,' . $vehiculo->id,
            'tipo' => 'required',
            'linea_id' => 'required|exists:lineas,id',
            'color' => 'nullable|string|max:50',
            'fotografia' => 'nullable|image|max:4096',
        ]);

        // Si sube nueva foto, borrar la anterior
        if ($request->hasFile('fotografia')) {
            if ($vehiculo->fotografia && Storage::disk('public')->exists($vehiculo->fotografia)) {
                Storage::disk('public')->delete($vehiculo->fotografia);
            }

            $nuevaFoto = $request->file('fotografia')->store('vehiculos', 'public');
            $vehiculo->fotografia = $nuevaFoto;
        }

        // Actualizar campos normales
        $vehiculo->update([
            'placa' => $request->placa,
            'tipo' => $request->tipo,
            'linea_id' => $request->linea_id,
            'color' => $request->color,
            'fotografia' => $vehiculo->fotografia,
        ]);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
    }

    // Eliminar vehículo
    public function destroy(Vehiculo $vehiculo)
    {
        // Borrar foto
        if ($vehiculo->fotografia && Storage::disk('public')->exists($vehiculo->fotografia)) {
            Storage::disk('public')->delete($vehiculo->fotografia);
        }

        $vehiculo->delete();

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
    }
}
