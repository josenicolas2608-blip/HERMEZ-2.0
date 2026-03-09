<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación con el modelo Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // ================= FUNCIONES CRUD =================

    // Obtener todos los usuarios con su rol
    public static function getAllUsers()
    {
        return self::with('role')->get();
    }

    // Obtener usuario por ID
    public static function getUserById($id)
    {
        return self::with('role')->find($id);
    }

    // Crear usuario
    public static function createUser($data)
    {
        $data['password'] = Hash::make($data['password']);
        return self::create($data);
    }

    // Actualizar usuario
    public static function updateUser($id, $data)
    {
        $user = self::findOrFail($id);
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // evita sobreescribir con vacío
        }
        $user->update($data);
        return $user;
    }

    // Eliminar usuario
    public static function deleteUser($id)
    {
        $user = self::findOrFail($id);
        return $user->delete();
    }

    // Filtrar usuarios por rol
    public static function filterByRole($roleId)
    {
        return self::where('role_id', $roleId)->with('role')->get();
    }

    public function isAdmin()
{
    return $this->role_id === 1;
}

public function isChofer()
{
    return $this->role_id === 2;
}

public function isUsuario()
{
    return $this->role_id === 3;
}

public function choferVehiculo()
{
    return $this->hasOne(ChoferVehiculo::class, 'user_id');
}
public function vehiculo()
{
    return $this->hasOne(\App\Models\Vehiculo::class);
}

public function vehiculos()
{
    return $this->belongsToMany(
        \App\Models\Vehiculo::class,
        'chofer_vehiculos',
        'user_id',
        'vehiculo_id'
    );
}

}
