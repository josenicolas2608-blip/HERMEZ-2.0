<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoPasajero extends Model
{
    use HasFactory;

    protected $table = 'estado_pasajeros';

    protected $fillable = [
        'linea_id',
        'estado',
        'registrado_en'
    ];

    public $timestamps = false; // usamos registrado_en manualmente

    // Relación con la línea
    public function linea()
    {
        return $this->belongsTo(Linea::class, 'linea_id');
    }
}
