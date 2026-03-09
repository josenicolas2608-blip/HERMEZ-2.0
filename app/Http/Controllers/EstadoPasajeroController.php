<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Linea;
use App\Models\EstadoPasajero;

class EstadoPasajeroController extends Controller
{
    public function reporte()
    {
        $lineas = Linea::with('estados')->get();
        $reporte = [];

        foreach ($lineas as $linea) {
            $transiciones = $this->calcularMatrizTransicion($linea);
            $ultimo_estado = $linea->estados()->latest('registrado_en')->first()->estado ?? null;

            if (!$ultimo_estado) {
                $reporte[$linea->id] = 'Sin datos';
                continue;
            }

            // Probabilidad de estar lleno en el siguiente registro
            $prob_lleno = $transiciones[$ultimo_estado]['L'] ?? 0;

            if ($prob_lleno > 0.5) {
                $estado_texto = 'Saturada';
            } elseif ($prob_lleno > 0.3) {
                $estado_texto = 'Posiblemente saturada';
            } else {
                $estado_texto = 'Vacía o poco saturada';
            }

            $reporte[$linea->id] = $estado_texto;
        }

        return view('reporte_lineas', compact('reporte'));
    }

    private function calcularMatrizTransicion($linea)
    {
        $estados = $linea->estados()->orderBy('registrado_en')->get()->pluck('estado')->toArray();

        // Inicializar conteo de transiciones
        $matriz = [
            'V'=>['V'=>0,'M'=>0,'L'=>0],
            'M'=>['V'=>0,'M'=>0,'L'=>0],
            'L'=>['V'=>0,'M'=>0,'L'=>0],
        ];

        $conteo_total = ['V'=>0,'M'=>0,'L'=>0];

        // Contar transiciones
        for ($i=0; $i < count($estados)-1; $i++) {
            $actual = $estados[$i];
            $siguiente = $estados[$i+1];
            $matriz[$actual][$siguiente]++;
            $conteo_total[$actual]++;
        }

        // Convertir a probabilidades
        foreach ($matriz as $actual => $siguientes) {
            foreach ($siguientes as $siguiente => $count) {
                $matriz[$actual][$siguiente] = $conteo_total[$actual] ? $count / $conteo_total[$actual] : 0;
            }
        }

        return $matriz;
    }
}
