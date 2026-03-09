<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChoferVehiculo extends Model
{
    use HasFactory;

    protected $table = 'chofer_vehiculo';

    protected $fillable = [
        'user_id',
        'vehiculo_id',
    ];

    // Relación: este registro pertenece a un chofer (user)
    public function chofer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: este registro pertenece a un vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }
}
