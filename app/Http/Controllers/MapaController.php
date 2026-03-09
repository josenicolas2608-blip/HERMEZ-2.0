<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Linea;
use App\Models\Reporte;

class MapaController extends Controller
{
    public function index()
    {
        $lineas = Linea::all();

        // Obtener solo los reportes validados
        $reportesValidados = Reporte::where('validado', 1)->get();

        return view('mapa.index', compact('lineas', 'reportesValidados'));
    }
}
