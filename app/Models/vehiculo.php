<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si sigue convención)
    protected $table = 'vehiculos';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'placa',
        'tipo',
        'linea_id',
        'fotografia', // Nueva columna
        'color',      // Nueva columna
    ];

    /**
     * Relación con Linea
     * Un vehículo pertenece a una línea
     */
    public function linea()
    {
        return $this->belongsTo(Linea::class, 'linea_id');
    }

    // Relación con chofer asignado (uno a uno)
    public function choferAsignado()
    {
        return $this->hasOne(ChoferVehiculo::class, 'vehiculo_id');
    }

    // Relación muchos a muchos con usuarios (choferes)
    public function choferes()
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'chofer_vehiculos',
            'vehiculo_id',
            'user_id'
        );
    }
}
