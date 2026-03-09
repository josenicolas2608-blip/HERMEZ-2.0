<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // IMPORTANTE

class Role extends Model
{
    use HasFactory;

    // Campos que se pueden llenar masivamente
    protected $fillable = ['name'];

    // Relación con los usuarios
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
