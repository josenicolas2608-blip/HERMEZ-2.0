<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reporte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReporteController extends Controller
{
    
    public function index(Request $request)
    {
        $user = Auth::user();

        // Si es admin, mostrar lista de reportes
        if ($user->isAdmin()) {
            // Filtrar por tipo de usuario si se pasa en la request
            $tipo = $request->input('tipo');
            $query = Reporte::with('usuario.role');

            if ($tipo === 'chofer') {
                $query->whereHas('usuario', fn($q) => $q->where('role_id', 2));
            } elseif ($tipo === 'usuario') {
                $query->whereHas('usuario', fn($q) => $q->where('role_id', 3));
            }

            $reportes = $query->latest()->get();

            return view('reportes.index', compact('reportes'));
        }

        // Si es chofer o usuario normal, mostrar formulario para enviar reporte
        return view('reportes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'coordenadas' => 'required|string|max:255',
        ]);

        Reporte::create([
            'user_id' => Auth::id(),
            'descripcion' => $request->descripcion,
            'coordenadas' => $request->coordenadas,
        ]);

        return back()->with('success', 'El reporte se envió con éxito.');
    }

 
    public function show($id)
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'No autorizado');
        }

        $reporte = Reporte::with('usuario.role')->findOrFail($id);

        return view('reportes.show', compact('reporte'));
    }

    
    public function destroy($id)
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'No autorizado');
        }

        $reporte = Reporte::findOrFail($id);
        $reporte->delete();

        return back()->with('success', 'Reporte eliminado.');
    }
    public function ver($id)
{
    $reporte = Reporte::findOrFail($id);

    // Convierte "lat,lng" en array
    $coords = explode(',', $reporte->coordenadas);

    return view('reportes.ver', compact('reporte', 'coords'));
}

public function validar($id)
{
    $reporte = Reporte::findOrFail($id);
    $reporte->validado = 1; // Marcar como validado
    $reporte->save();

    return redirect()->route('reportes.index')
        ->with('success', 'Reporte validado exitosamente.');
}

}
