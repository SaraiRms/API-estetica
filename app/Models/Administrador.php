<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Administrador extends Authenticatable 
{
    use HasApiTokens;
    use Notifiable;
    //
    protected $table = 'administradores';

    public $timestamps = false;

    /**
     * Campos asignables en masa
     */
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'rol',
        'direccion',
        'telefono',
        'correo',
        'contrasena',
        'imagen',
        'estado',
    ];

    /**
     * Campos ocultos al serializar
     */
    protected $hidden = [
        'contrasena',
    ];

    // Un administrador gestiona muchas citas
    public function citas() {
        return $this->hasMany(Cita::class, 'id_administrador');
    }

    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}