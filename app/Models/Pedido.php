<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    //
    protected $table = 'pedidos';

    public $timestamps = false;

    // Relación con Cliente
    public function cliente() {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    // Relación N:M con Productos
    public function productos() {
        return $this->belongsToMany(Producto::class, 'productos_pedido')
                    ->withPivot('cantidad','precio_unitario')
                    ->withTimestamps();
    }
}
