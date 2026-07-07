<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    //
    protected $table = 'clientes';

    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'telefono',
        'correo',
        'contrasena',
        'direccion',
        'estado',
        'imagen',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
    ];
    // Un cliente tiene muchas citas
    public function citas() {
        return $this->hasMany(Cita::class, 'id_cliente');
    }

    // Un cliente tiene muchos pedidos
    public function pedidos() {
        return $this->hasMany(Pedido::class, 'id_cliente');
    }
}
