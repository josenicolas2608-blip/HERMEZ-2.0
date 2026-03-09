<?php

namespace App\Http\Controllers;

use App\Models\ChoferVehiculo;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class ChoferVehiculoController extends Controller
{
    // Mostrar asignaciones
    public function index()
    {
        $asignaciones = ChoferVehiculo::with(['chofer', 'vehiculo'])->get();

        return view('chofer_vehiculo.index', compact('asignaciones'));
    }

    // Formulario de asignación
   public function create()
{
    // Suponiendo que tienes un modelo Role y el rol "chofer" existe en la tabla roles
    $choferes = User::whereHas('role', function($query) {
        $query->where('nombre', 'chofer'); // el nombre del rol
    })->get();

    $vehiculos = Vehiculo::with('linea')->get();

    return view('chofer_vehiculo.create', compact('choferes', 'vehiculos'));
}

    // Guardar asignación
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
        ]);

        // Verificar si el vehículo ya tiene chofer asignado
        $existe = ChoferVehiculo::where('vehiculo_id', $request->vehiculo_id)->first();
        if ($existe) {
            return redirect()->back()->with('error', 'Este vehículo ya tiene un chofer asignado.');
        }

        // Crear asignación
        ChoferVehiculo::create([
            'user_id' => $request->user_id,
            'vehiculo_id' => $request->vehiculo_id,
        ]);

        return redirect()->route('chofervehiculo.index')
                         ->with('success', 'Chofer asignado correctamente.');
    }

    // Eliminar asignación
    public function destroy($id)
    {
        $asignacion = ChoferVehiculo::findOrFail($id);
        $asignacion->delete();

        return redirect()->route('chofervehiculo.index')
                         ->with('success', 'Asignación eliminada.');
    }
    public function edit($id)
{
    $choferVehiculo = ChoferVehiculo::findOrFail($id);

    // Solo traer choferes con rol "chofer"
    $choferes = User::whereHas('role', function($query){
        $query->where('nombre', 'chofer');
    })->get();

    $vehiculos = Vehiculo::all();

    return view('chofer_vehiculo.edit', compact('choferVehiculo', 'choferes', 'vehiculos'));
}
public function update(Request $request, $id)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'vehiculo_id' => 'required|exists:vehiculos,id',
    ]);

    $asignacion = ChoferVehiculo::findOrFail($id);
    $asignacion->user_id = $request->user_id;
    $asignacion->vehiculo_id = $request->vehiculo_id;
    $asignacion->save();

    return redirect()->route('chofervehiculo.index')
                     ->with('success', 'Asignación actualizada correctamente.');
}


}
