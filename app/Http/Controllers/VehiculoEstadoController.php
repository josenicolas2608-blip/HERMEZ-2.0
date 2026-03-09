<?php

namespace App\Http\Controllers;

use App\Models\VehiculoEstado;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoEstadoController extends Controller
{
    // Mostrar formulario para registrar estado
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $userId = $user->id;

        // Obtener los vehículos asignados al chofer
        $vehiculos = Vehiculo::whereIn('id', function ($query) use ($userId) {
            $query->select('vehiculo_id')
                  ->from('chofer_vehiculo')
                  ->where('user_id', $userId);
        })->get();

        return view('vehiculo_estados.create', compact('vehiculos'));
    }

    // Guardar estado en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'estado' => 'required|in:vacio,medio,lleno',
        ]);

        VehiculoEstado::create([
            'vehiculo_id' => $request->vehiculo_id,
            'estado' => $request->estado,
        ]);

        return redirect()->back()->with('success', 'Estado registrado correctamente.');
    }

    // Mostrar todos los estados (solo admin)
    public function index()
    {
        $estados = VehiculoEstado::with('vehiculo')->latest()->get();
        return view('vehiculo_estados.index', compact('estados'));
    }
}
