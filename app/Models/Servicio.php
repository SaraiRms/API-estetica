<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    //
    protected $table = 'servicios';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion',
        'imagen',
        'estado'
    ];

    // Un servicio puede estar en muchas citas
    public function citas() {
        return $this->hasMany(Cita::class, 'id_servicio');
    }

    // (Opcional) Un servicio puede tener productos asociados
    public function productos() {
        return $this->hasMany(Producto::class);
    }
}
