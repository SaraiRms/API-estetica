<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    //
    protected $table = 'citas';

    public $timestamps = false;

    protected $fillable = [
        'fecha',
        'hora',
        'id_cliente',
        'id_administrador',
        'id_servicio',
        'estado'
    ];

    // Relación con Cliente
    public function cliente() {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    // Relación con Administrador
    public function administrador() {
        return $this->belongsTo(Administrador::class, 'id_administrador');
    }

    // Relación con Servicio
    public function servicio() {
        return $this->belongsTo(Servicio::class, 'id_servicio');
    }
}
