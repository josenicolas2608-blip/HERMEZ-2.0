<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Linea extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_linea',
        'descripcion',
        'ruta',
    ];

    // Relación: una línea puede tener varios vehículos
    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class);
    }
    public function estados()
{
    return $this->hasMany(EstadoPasajero::class, 'linea_id');
}

}
